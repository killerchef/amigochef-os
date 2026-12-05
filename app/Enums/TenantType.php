<?php

namespace App\Enums;

enum TenantType: string
{
    case Chef = 'chef';
    case Supplier = 'supplier';

    public function label(): string
    {
        return match ($this) {
            self::Chef => 'Chef / Catering',
            self::Supplier => 'Fornecedor',
        };
    }
}
