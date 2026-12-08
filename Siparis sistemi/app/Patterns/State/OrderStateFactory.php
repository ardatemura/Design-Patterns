<?php
namespace App\Patterns\State;

use App\Models\Order;
use InvalidArgumentException;

class OrderStateFactory
{
    public static function make(Order $order): OrderState
    {
        return match ($order->status) {
            'pending'   => new PendingState($order),
            'paid'      => new PaidState($order),
            'shipped'   => new ShippedState($order),
            'delivered' => new DeliveredState($order),
            'cancelled' => new CancelledState($order),
            default     => throw new InvalidArgumentException("Bilinmeyen durum: {$order->status}"),
        };
    }

    /** Tüm durumların anahtar => etiket listesi (etiketler durum sınıflarından gelir). */
    public static function labels(): array
    {
        $labels = [];
        foreach (['pending', 'paid', 'shipped', 'delivered', 'cancelled'] as $status) {
            $labels[$status] = self::make(new Order(['status' => $status]))->label();
        }
        return $labels;
    }
}
