<?php
namespace App\Patterns\Strategy;

use App\Models\Coupon;
use InvalidArgumentException;

/** Context: kuponun türüne uygun stratejiyi seçip hesabı ona yaptırır. */
class DiscountService
{
    /** @return array<string, DiscountStrategy> */
    public function all(): array
    {
        return [
            'percent'       => new PercentDiscount(),
            'fixed'         => new FixedDiscount(),
            'free_shipping' => new FreeShippingDiscount(),
        ];
    }

    public function types(): array
    {
        return array_map(fn (DiscountStrategy $s) => $s->label(), $this->all());
    }

    public function apply(Coupon $coupon, float $subtotal, float $shipping): float
    {
        $strategy = $this->all()[$coupon->type] ?? throw new InvalidArgumentException('Geçersiz kupon türü.');
        return $strategy->discount($subtotal, $shipping, (float) $coupon->value);
    }
}
