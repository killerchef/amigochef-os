<?php

namespace App\Enums;

enum MembershipRole: string
{
    case Owner = 'owner';
    case Employee = 'employee';

    public function label(): string
    {
        return match ($this) {
            self::Owner => 'Proprietário',
            self::Employee => 'Colaborador',
        };
    }
}
