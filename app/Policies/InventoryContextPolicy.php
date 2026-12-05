<?php

namespace App\Policies;

use App\Models\InventoryContext;
use App\Models\User;
use App\Services\TenantManager;

class InventoryContextPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, InventoryContext $inventoryContext): bool
    {
        return $inventoryContext->is_active && $this->sameTenant($user, $inventoryContext);
    }

    public function switch(User $user, InventoryContext $inventoryContext): bool
    {
        return $inventoryContext->is_active && $this->sameTenant($user, $inventoryContext);
    }

    protected function sameTenant(User $user, InventoryContext $inventoryContext): bool
    {
        if ($user->isBoss()) {
            $activeId = app(TenantManager::class)->activeId();

            return $activeId !== null && (int) $inventoryContext->tenant_id === (int) $activeId;
        }

        return $user->isMemberOf($inventoryContext->tenant);
    }
}
