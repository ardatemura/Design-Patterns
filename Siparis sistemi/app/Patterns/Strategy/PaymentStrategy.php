<?php
namespace App\Patterns\Strategy;

/** Tüm ödeme yöntemlerinin uyması gereken ortak sözleşme (Strategy arayüzü). */
interface PaymentStrategy
{
    public function label(): string;

    /** @return array{success: bool, reference: ?string, message: string} */
    public function pay(float $amount): array;
}
