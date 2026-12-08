<?php
namespace App\Patterns\Strategy;

/** Kupon türlerinin ortak sözleşmesi: indirim tutarını her tür kendi kuralıyla hesaplar. */
interface DiscountStrategy
{
    public function label(): string;
    public function discount(float $subtotal, float $shipping, float $value): float;
}
