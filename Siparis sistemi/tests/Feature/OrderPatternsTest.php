<?php
namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Observer, AppServiceProvider içinde kayıtlı olmalıdır (README adım 3). */
class OrderPatternsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs($this->makeUser(true));   // varsayılan: yönetici (ödeme/sipariş işlemleri için)
    }

    private function makeUser(bool $admin = false): User
    {
        $u = User::factory()->create();
        if ($admin) { $u->forceFill(['is_admin' => true])->save(); }
        return $u;
    }

    private function buy(float $price = 1000, int $qty = 1, array $o = []): Order
    {
        $p = Product::create(['name' => 'Test', 'category' => 'Ev', 'price' => $price, 'stock' => 10]);
        $this->post("/cart/add/{$p->id}");
        if ($qty > 1) { $this->post("/cart/update/{$p->id}", ['qty' => $qty]); }
        $this->post('/checkout', $o + [
            'customer_name' => 'Ayşe', 'customer_email' => 'ayse@example.com', 'address' => 'İstanbul',
            'shipping_method' => 'standard', 'payment_method' => 'credit_card',
        ]);
        return Order::latest('id')->firstOrFail();
    }

    public function test_checkout_creates_order_items_and_decrements_stock(): void
    {
        $order = $this->buy(100, 3);
        $this->assertSame(1, $order->items()->count());
        $this->assertSame(7, Product::first()->stock);
        $this->assertSame(['pending', 'paid'], $order->histories()->pluck('to_status')->all());   // Observer
    }

    public function test_strategy_shipping_is_free_over_500_and_paid_below(): void
    {
        $this->assertEquals(0, $this->buy(600)->shipping_cost);
        $this->assertEquals(49.90, $this->buy(100)->shipping_cost);
        $this->assertEquals(99.90, $this->buy(100, 1, ['shipping_method' => 'express'])->shipping_cost);
    }

    public function test_strategy_rejects_credit_card_over_limit_but_not_bank_transfer(): void
    {
        $card = $this->buy(60000);
        $this->post("/orders/{$card->id}/pay")->assertSessionHasErrors();
        $this->assertSame('pending', $card->fresh()->status);

        $eft = $this->buy(60000, 1, ['payment_method' => 'bank_transfer']);
        $this->post("/orders/{$eft->id}/pay");
        $this->assertStringStartsWith('EFT-', $eft->fresh()->payment_reference);
    }

    public function test_state_happy_path_and_history(): void
    {
        $order = $this->buy();
        foreach (['pay', 'ship', 'deliver'] as $a) { $this->post("/orders/{$order->id}/{$a}"); }
        $this->assertSame(['pending', 'paid', 'shipped', 'delivered'], $order->histories()->pluck('to_status')->all());
    }

    public function test_state_blocks_invalid_transition(): void
    {
        $order = $this->buy();
        $this->post("/orders/{$order->id}/deliver")->assertSessionHasErrors();   // ödendi → teslim edilemez
        $this->assertSame('paid', $order->fresh()->status);
    }

    public function test_observer_restocks_on_cancel(): void
    {
        $order = $this->buy(100, 4);
        $this->assertSame(6, Product::first()->stock);
        $this->post("/orders/{$order->id}/cancel");
        $this->assertSame(10, Product::first()->stock);
    }

    public function test_checkout_fails_when_stock_is_insufficient(): void
    {
        $p = Product::create(['name' => 'Az', 'category' => 'Ev', 'price' => 10, 'stock' => 2]);
        $this->post("/cart/add/{$p->id}");
        $p->update(['stock' => 0]);   // sepete eklendikten sonra tükendi
        $this->post('/checkout', [
            'customer_name' => 'A', 'customer_email' => 'a@b.co', 'address' => 'X',
            'shipping_method' => 'pickup', 'payment_method' => 'credit_card',
        ])->assertSessionHasErrors();
        $this->assertSame(0, Order::count());
    }

    public function test_strategy_discounts_percent_fixed_and_free_shipping(): void
    {
        Coupon::create(['code' => 'YUZDE', 'type' => 'percent', 'value' => 10]);
        Coupon::create(['code' => 'SABIT', 'type' => 'fixed', 'value' => 50]);
        Coupon::create(['code' => 'KARGO', 'type' => 'free_shipping']);

        $this->assertEquals(100, $this->buy(1000, 1, ['coupon_code' => 'yuzde'])->discount);
        $this->assertEquals(50, $this->buy(1000, 1, ['coupon_code' => 'SABIT'])->discount);
        $o = $this->buy(100, 1, ['coupon_code' => 'KARGO']);   // 49.90 kargo bedava
        $this->assertEquals(49.90, $o->discount);
        $this->assertEquals(100, $o->amount);
    }

    public function test_invalid_coupon_blocks_order(): void
    {
        $p = Product::create(['name' => 'T', 'category' => 'Ev', 'price' => 100, 'stock' => 5]);
        $this->post("/cart/add/{$p->id}");
        $this->post('/checkout', [
            'customer_name' => 'A', 'customer_email' => 'a@b.co', 'address' => 'X',
            'shipping_method' => 'pickup', 'payment_method' => 'credit_card', 'coupon_code' => 'YOK',
        ])->assertSessionHasErrors();
        $this->assertSame(0, Order::count());
    }

    public function test_admin_can_add_and_delete_product(): void
    {
        $this->post('/admin/products', ['name' => 'Yeni', 'category' => 'Ev', 'price' => 10, 'stock' => 3]);
        $p = Product::firstWhere('name', 'Yeni');
        $this->assertNotNull($p);
        $this->delete("/admin/products/{$p->id}");
        $this->assertNull(Product::find($p->id));
    }

    public function test_payment_is_taken_at_checkout_with_strategy(): void
    {
        $order = $this->buy(1000);
        $this->assertSame('paid', $order->status);
        $this->assertStringStartsWith('CC-', $order->payment_reference);
    }

    public function test_guest_and_customer_cannot_use_admin_pages(): void
    {
        $this->actingAs($this->makeUser())->get('/admin/products')->assertRedirect('/login');
        auth()->logout();
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/checkout')->assertRedirect('/login');
    }

    public function test_customer_can_cancel_own_order_but_not_others(): void
    {
        $order = $this->buy(100, 2);                 // sahibi: setUp'taki kullanıcı
        $this->actingAs($this->makeUser())->post("/account/orders/{$order->id}/cancel")->assertNotFound();
        $this->actingAs(User::find($order->user_id))->post("/account/orders/{$order->id}/cancel");
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(10, Product::first()->stock);   // Observer stoğu iade etti
    }

    public function test_register_creates_user_and_logs_in(): void
    {
        auth()->logout();
        $this->post('/register', ['name' => 'Ali', 'email' => 'ali@example.com', 'password' => 'secret1', 'password_confirmation' => 'secret1']);
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'ali@example.com', 'is_admin' => false]);
    }

    public function test_admin_dashboard_opens(): void
    {
        $this->buy();
        $this->get('/admin')->assertOk();
    }
}
