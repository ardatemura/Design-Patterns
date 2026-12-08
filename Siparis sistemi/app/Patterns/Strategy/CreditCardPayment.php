<?php
namespace App\Patterns\Strategy;

use Illuminate\Support\Str;

class CreditCardPayment implements PaymentStrategy
{
    private const LIMIT = 50000;

    public function label(): string { return 'Kredi Kartı'; }

    public function pay(float $amount): array
    {
        if ($amount > self::LIMIT) {
            return ['success' => false, 'reference' => null, 'message' => 'Kart limiti aşıldı (en fazla 50.000 TL).'];
        }
        return ['success' => true, 'reference' => 'CC-' . strtoupper(Str::random(8)), 'message' => 'Kart ile ödeme alındı.'];
    }
}
