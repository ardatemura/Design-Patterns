<?php
namespace App\Patterns\Strategy;

/** Kargo yöntemlerinin ortak sözleşmesi: ücret hesaplama kuralı her yöntemde farklıdır. */
interface ShippingStrategy
{
    public function label(): string;
    public function eta(): string;
    public function cost(float $subtotal): float;
}
