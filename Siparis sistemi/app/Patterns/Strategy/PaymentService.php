<?php
namespace App\Patterns\Strategy;

use App\Models\Order;
use InvalidArgumentException;

/** Context: hangi stratejinin çalışacağını bilmeden, seçilen stratejiye işi devreder. */
class PaymentService
{
    /** @var array<string, PaymentStrategy> */
    private array $strategies;

    public function __construct()
    {
        $this->strategies = [
            'credit_card'      => new CreditCardPayment(),
            'bank_transfer'    => new BankTransferPayment(),
            'cash_on_delivery' => new CashOnDeliveryPayment(),
        ];
    }

    /** Formda göstermek için: anahtar => etiket */
    public function methods(): array
    {
        return array_map(fn (PaymentStrategy $s) => $s->label(), $this->strategies);
    }

    public function pay(Order $order): array
    {
        $strategy = $this->strategies[$order->payment_method]
            ?? throw new InvalidArgumentException('Geçersiz ödeme yöntemi.');

        return $strategy->pay((float) $order->amount);
    }
}
