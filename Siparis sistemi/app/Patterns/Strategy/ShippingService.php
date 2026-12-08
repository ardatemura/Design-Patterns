<?php
namespace App\Patterns\Strategy;

use InvalidArgumentException;

/** Context: seçilen kargo stratejisine ücret hesabını devreder. */
class ShippingService
{
    /** @return array<string, ShippingStrategy> */
    public function all(): array
    {
        return [
            'standard' => new StandardShipping(),
            'express'  => new ExpressShipping(),
            'pickup'   => new StorePickupShipping(),
        ];
    }

    public function quote(string $method, float $subtotal): float
    {
        $strategy = $this->all()[$method] ?? throw new InvalidArgumentException('Geçersiz kargo yöntemi.');
        return $strategy->cost($subtotal);
    }
}
