<?php
namespace App\Patterns\Strategy;

class FixedDiscount implements DiscountStrategy
{
    public function label(): string { return 'Sabit tutar indirimi (TL)'; }
    public function discount(float $subtotal, float $shipping, float $value): float
    {
        return min($value, $subtotal);   // tutar sepeti aşamaz
    }
}
