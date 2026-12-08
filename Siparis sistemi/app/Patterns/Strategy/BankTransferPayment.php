<?php
namespace App\Patterns\Strategy;

use Illuminate\Support\Str;

class BankTransferPayment implements PaymentStrategy
{
    public function label(): string { return 'Havale / EFT'; }

    public function pay(float $amount): array
    {
        return ['success' => true, 'reference' => 'EFT-' . strtoupper(Str::random(8)), 'message' => 'Havale onaylandı.'];
    }
}
