<?php

namespace App\Policies;

use App\Models\InventoryContext;
use App\Models\User;

class InventoryContextPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, InventoryContext $inventoryContext): bool
    {
        return $inventoryContext->is_active;
    }

    public function switch(User $user, InventoryContext $inventoryContext): bool
    {
        return $inventoryContext->is_active;
    }
}
