<?php
namespace App\Observers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/** Sipariş modelindeki olayları dinler; controller bu işlerden habersizdir. */
class OrderObserver
{
    public function created(Order $order): void
    {
        $order->histories()->create(['from_status' => null, 'to_status' => $order->status]);

        $this->notify($order, 'Siparişiniz alındı',
            "Merhaba {$order->customer_name}, #{$order->id} numaralı siparişiniz alındı. Toplam: {$order->amount} TL");
        Log::info("[Observer] Yeni sipariş #{$order->id} oluşturuldu.");
    }

    public function updated(Order $order): void
    {
        if (! $order->wasChanged('status')) {
            return;
        }
        $from = $order->getOriginal('status');

        $order->histories()->create(['from_status' => $from, 'to_status' => $order->status]);

        if ($order->status === 'cancelled') {   // iptalde stok geri yüklenir
            foreach ($order->items as $item) {
                Product::whereKey($item->product_id)->increment('stock', $item->quantity);
            }
        }
        Log::info("[Observer] Sipariş #{$order->id}: {$from} -> {$order->status}");

        $this->notify($order, 'Sipariş durumunuz güncellendi',
            "Siparişinizin (#{$order->id}) yeni durumu: {$order->state()->label()}");
    }

    private function notify(Order $order, string $subject, string $body): void
    {
        Mail::raw($body, fn ($m) => $m->to($order->customer_email)->subject($subject));
    }
}
