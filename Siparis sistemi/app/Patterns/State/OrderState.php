<?php
namespace App\Patterns\State;

use App\Models\Order;
use App\Patterns\Strategy\PaymentService;
use DomainException;

/** Her durum sınıfı yalnızca kendi izin verdiği geçişleri override eder. */
abstract class OrderState
{
    public function __construct(protected Order $order) {}

    abstract public function label(): string;

    /** Arayüzde hangi butonların görüneceği. */
    abstract public function allowedActions(): array;

    public function pay(PaymentService $payments): void { $this->deny('ödeme alınamaz'); }
    public function ship(): void                        { $this->deny('kargoya verilemez'); }
    public function deliver(): void                     { $this->deny('teslim edilemez'); }
    public function cancel(): void                      { $this->deny('iptal edilemez'); }

    protected function moveTo(string $status): void
    {
        $this->order->update(['status' => $status]);
    }

    protected function deny(string $message): never
    {
        throw new DomainException("Sipariş \"{$this->label()}\" durumunda; {$message}.");
    }
}
