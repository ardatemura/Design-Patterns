<?php
namespace App\Patterns\Strategy;

class StorePickupShipping implements ShippingStrategy
{
    public function label(): string { return 'Mağazadan Teslim'; }
    public function eta(): string { return 'Aynı gün'; }
    public function cost(float $subtotal): float { return 0.0; }
}
