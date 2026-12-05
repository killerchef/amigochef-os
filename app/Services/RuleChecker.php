<?php

namespace App\Services;

use App\Enums\MembershipRole;
use App\Models\Tenant;
use App\Models\User;

class RuleChecker
{
    public function __construct(
        protected TenantManager $tenants
    ) {}

    public function allows(User $user, string $ruleCode, ?Tenant $tenant = null): bool
    {
        if ($user->isBoss()) {
            return true;
        }

        $tenant ??= $this->tenants->active();

        if ($tenant === null) {
            return false;
        }

        $membership = $user->membershipFor($tenant);

        if ($membership === null || ! $membership->is_active) {
            return false;
        }

        if ($membership->role === MembershipRole::Owner) {
            return true;
        }

        $position = $membership->position;

        if ($position === null || ! $position->is_active) {
            return false;
        }

        if ($position->relationLoaded('rules')) {
            return $position->rules->contains(
                fn ($rule) => $rule->code === $ruleCode && $rule->is_active
            );
        }

        return $position->rules()
            ->where('rules.code', $ruleCode)
            ->where('rules.is_active', true)
            ->exists();
    }

    /**
     * @return list<string>
     */
    public function codesFor(User $user, ?Tenant $tenant = null): array
    {
        if ($user->isBoss()) {
            return ['*'];
        }

        $tenant ??= $this->tenants->active();

        if ($tenant === null) {
            return [];
        }

        $membership = $user->membershipFor($tenant);

        if ($membership === null || ! $membership->is_active) {
            return [];
        }

        if ($membership->role === MembershipRole::Owner) {
            return ['*'];
        }

        $position = $membership->position;

        if ($position === null || ! $position->is_active) {
            return [];
        }

        return $position->rules()
            ->where('rules.is_active', true)
            ->pluck('rules.code')
            ->unique()
            ->values()
            ->all();
    }
}
