<?php
namespace App\Patterns\State;

use App\Patterns\Strategy\PaymentService;
use DomainException;

class PendingState extends OrderState
{
    public function label(): string { return 'Ödeme Bekliyor'; }
    public function allowedActions(): array { return ['pay', 'cancel']; }

    public function pay(PaymentService $payments): void
    {
        $result = $payments->pay($this->order);   // STRATEGY burada devreye girer

        if (! $result['success']) {
            throw new DomainException($result['message']);
        }
        $this->order->payment_reference = $result['reference'];
        $this->moveTo('paid');
    }

    public function cancel(): void { $this->moveTo('cancelled'); }
}
