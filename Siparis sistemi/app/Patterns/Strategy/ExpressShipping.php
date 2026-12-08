<?php
namespace App\Patterns\Strategy;

class ExpressShipping implements ShippingStrategy
{
    public function label(): string { return 'Hızlı Kargo'; }
    public function eta(): string { return 'Ertesi gün'; }
    public function cost(float $subtotal): float { return 99.90; }
}
