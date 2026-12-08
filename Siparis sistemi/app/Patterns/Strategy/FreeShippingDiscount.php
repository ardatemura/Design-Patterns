<?php
namespace App\Patterns\Strategy;

class FreeShippingDiscount implements DiscountStrategy
{
    public function label(): string { return 'Ücretsiz kargo'; }
    public function discount(float $subtotal, float $shipping, float $value): float
    {
        return $shipping;
    }
}
