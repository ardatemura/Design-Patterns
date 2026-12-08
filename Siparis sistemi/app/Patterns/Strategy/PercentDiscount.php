<?php
namespace App\Patterns\Strategy;

class PercentDiscount implements DiscountStrategy
{
    public function label(): string { return 'Yüzde indirim (%)'; }
    public function discount(float $subtotal, float $shipping, float $value): float
    {
        return round($subtotal * $value / 100, 2);
    }
}
