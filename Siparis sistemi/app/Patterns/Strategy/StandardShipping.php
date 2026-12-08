<?php
namespace App\Patterns\Strategy;

class StandardShipping implements ShippingStrategy
{
    public function label(): string { return 'Standart Kargo'; }
    public function eta(): string { return '3-5 iş günü'; }
    public function cost(float $subtotal): float { return $subtotal >= 500 ? 0.0 : 49.90; }  // 500 TL üzeri ücretsiz
}
