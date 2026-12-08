<?php
namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Patterns\Strategy\DiscountService;
use App\Patterns\Strategy\PaymentService;
use App\Patterns\Strategy\ShippingService;
use App\Services\CartService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function create(CartService $cart, PaymentService $payments, ShippingService $shipping)
    {
        if ($cart->count() === 0) {
            return redirect('/cart')->withErrors('Sepetin boş.');
        }
        return view('checkout.create', [
            'items' => $cart->items(), 'subtotal' => $cart->subtotal(),
            'payments' => $payments->methods(), 'shipping' => $shipping->all(),
        ]);
    }

    public function store(Request $request, CartService $cart, PaymentService $payments, ShippingService $shipping, DiscountService $discounts)
    {
        $data = $request->validate([
            'customer_name'   => 'required|string|max:100',
            'customer_email'  => 'required|email',
            'address'         => 'required|string|max:500',
            'shipping_method' => 'required|in:' . implode(',', array_keys($shipping->all())),
            'payment_method'  => 'required|in:' . implode(',', array_keys($payments->methods())),
            'coupon_code'     => 'nullable|string|max:30',
        ]);
        $items = $cart->items();
        if ($items->isEmpty()) {
            return redirect('/cart')->withErrors('Sepetin boş.');
        }

        $coupon = null;
        if (filled($data['coupon_code'] ?? null)) {
            $coupon = Coupon::where('code', strtoupper(trim($data['coupon_code'])))->where('active', true)->first();
            if (! $coupon) {
                return back()->withErrors('Geçersiz veya pasif kupon kodu.')->withInput();
            }
        }

        try {
            $order = DB::transaction(function () use ($data, $items, $shipping, $coupon, $discounts) {
                $subtotal = 0;
                foreach ($items as $i) {   // stok kontrolü (kilitli)
                    $p = Product::lockForUpdate()->find($i->product->id);
                    if ($p->stock < $i->qty) {
                        throw new DomainException("\"{$p->name}\" için yeterli stok yok.");
                    }
                    $subtotal += $p->price * $i->qty;
                }
                $ship  = $shipping->quote($data['shipping_method'], $subtotal);
                $discount = 0.0;
                if ($coupon) {
                    if ($subtotal < $coupon->min_total) {
                        throw new DomainException("Bu kupon için sepet tutarı en az {$coupon->min_total} TL olmalı.");
                    }
                    $discount = $discounts->apply($coupon, $subtotal, $ship);   // STRATEGY
                }
                $order = Order::create(array_merge($data, [
                    'user_id' => auth()->id(), 'coupon_code' => $coupon?->code, 'discount' => $discount,
                    'shipping_cost' => $ship, 'amount' => $subtotal + $ship - $discount,
                ]));

                foreach ($items as $i) {
                    $order->items()->create([
                        'product_id' => $i->product->id, 'name' => $i->product->name,
                        'price' => $i->product->price, 'quantity' => $i->qty,
                    ]);
                    $i->product->decrement('stock', $i->qty);
                }
                return $order;
            });
        } catch (DomainException $e) {
            return back()->withErrors($e->getMessage())->withInput();
        }

        $cart->clear();
        try {
            $order->state()->pay($payments);   // STATE + STRATEGY: ödeme hemen denenir
        } catch (DomainException $e) {
            return redirect("/checkout/success/{$order->id}")
                ->withErrors('Ödeme alınamadı: ' . $e->getMessage() . ' Siparişlerim sayfasından tekrar deneyebilirsin.');
        }
        return redirect("/checkout/success/{$order->id}")->with('ok', 'Ödemen alındı.');
    }

    public function success(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 404);
        return view('checkout.success', ['order' => $order->load('items')]);
    }
}
