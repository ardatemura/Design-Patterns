<?php
namespace App\Patterns\State;

class ShippedState extends OrderState
{
    public function label(): string { return 'Kargoda'; }
    public function allowedActions(): array { return ['deliver']; }

    public function deliver(): void { $this->moveTo('delivered'); }
}
