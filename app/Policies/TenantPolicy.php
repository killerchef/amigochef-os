<?php

namespace App\Policies;

use App\Models\Tenant;
use App\Models\User;

class TenantPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isBoss();
    }

    public function view(User $user, Tenant $tenant): bool
    {
        return $user->isBoss() || $user->isMemberOf($tenant);
    }

    public function create(User $user): bool
    {
        return $user->isBoss();
    }

    public function update(User $user, Tenant $tenant): bool
    {
        return $user->isBoss();
    }

    public function manageTeam(User $user, Tenant $tenant): bool
    {
        return $user->isBoss() || $user->isOwnerOf($tenant);
    }
}
