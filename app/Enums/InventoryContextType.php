<?php

namespace App\Enums;

enum InventoryContextType: string
{
    case Business = 'business';
    case Client = 'client';
    case Event = 'event';

    public function label(): string
    {
        return match ($this) {
            self::Business => 'Negócio',
            self::Client => 'Cliente',
            self::Event => 'Evento',
        };
    }
}
