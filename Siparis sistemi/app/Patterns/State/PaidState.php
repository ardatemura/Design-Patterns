<?php
namespace App\Patterns\State;

class PaidState extends OrderState
{
    public function label(): string { return 'Ödendi'; }
    public function allowedActions(): array { return ['ship', 'cancel']; }

    public function ship(): void   { $this->moveTo('shipped'); }
    public function cancel(): void { $this->moveTo('cancelled'); }
}
