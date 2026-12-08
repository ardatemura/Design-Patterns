<?php
namespace App\Patterns\State;

class CancelledState extends OrderState
{
    public function label(): string { return 'İptal Edildi'; }
    public function allowedActions(): array { return []; }
}
