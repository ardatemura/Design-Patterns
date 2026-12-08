<?php
namespace App\Patterns\Strategy;

use Illuminate\Support\Str;

class CashOnDeliveryPayment implements PaymentStrategy
{
    public function label(): string { return 'Kapıda Ödeme'; }

    public function pay(float $amount): array
    {
        return ['success' => true, 'reference' => 'COD-' . strtoupper(Str::random(8)), 'message' => 'Kapıda ödeme kaydedildi.'];
    }
}
