<?php
namespace App\Patterns\State;

class DeliveredState extends OrderState
{
    public function label(): string { return 'Teslim Edildi'; }
    public function allowedActions(): array { return []; }
}
