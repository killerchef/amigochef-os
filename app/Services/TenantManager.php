<?php

namespace App\Services;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class TenantManager
{
    public const SESSION_KEY = 'active_tenant_id';

    public function active(): ?Tenant
    {
        $id = $this->activeId();

        if ($id === null) {
            return null;
        }

        return Tenant::query()->active()->find($id);
    }

    public function activeId(): ?int
    {
        $sessionId = session(self::SESSION_KEY);

        if (is_numeric($sessionId)) {
            $id = (int) $sessionId;

            if ($this->isAccessible($id)) {
                return $id;
            }
        }

        $user = Auth::user();

        if ($user?->active_tenant_id && $this->isAccessible((int) $user->active_tenant_id, $user)) {
            return (int) $user->active_tenant_id;
        }

        return $this->defaultFor($user)?->id;
    }

    public function ensureActiveTenant(?User $user = null): ?Tenant
    {
        $user ??= Auth::user();

        if ($user === null) {
            return null;
        }

        if ($user->isBoss()) {
            $current = $this->active();

            if ($current !== null) {
                $this->persist($current, $user);

                return $current;
            }

            $fallback = Tenant::query()->active()->orderBy('id')->first();

            if ($fallback !== null) {
                $this->persist($fallback, $user);
            }

            return $fallback;
        }

        $current = $this->active();

        if ($current !== null && $user->isMemberOf($current)) {
            $this->persist($current, $user);

            return $current;
        }

        $fallback = $this->defaultFor($user);

        if ($fallback === null) {
            session()->forget(self::SESSION_KEY);

            return null;
        }

        $this->persist($fallback, $user);

        return $fallback;
    }

    public function switchTo(Tenant|int $tenant, ?User $user = null): Tenant
    {
        $user ??= Auth::user();

        $model = $tenant instanceof Tenant
            ? $tenant
            : Tenant::query()->findOrFail($tenant);

        if (! $model->is_active) {
            throw ValidationException::withMessages([
                'tenant' => 'Este tenant está inativo.',
            ]);
        }

        if ($user === null || (! $user->isBoss() && ! $user->isMemberOf($model))) {
            throw ValidationException::withMessages([
                'tenant' => 'Não tem acesso a este tenant.',
            ]);
        }

        $this->persist($model, $user);

        return $model;
    }

    public function available(?User $user = null): Collection
    {
        $user ??= Auth::user();

        if ($user === null) {
            return new Collection;
        }

        if ($user->isBoss()) {
            return Tenant::query()->active()->orderBy('name')->get();
        }

        return $user->tenants()
            ->where('tenants.is_active', true)
            ->wherePivot('is_active', true)
            ->orderBy('tenants.name')
            ->get();
    }

    public function defaultFor(?User $user): ?Tenant
    {
        if ($user === null) {
            return null;
        }

        return $this->available($user)->first();
    }

    protected function isAccessible(int $tenantId, ?User $user = null): bool
    {
        $user ??= Auth::user();

        if ($user === null) {
            return false;
        }

        $tenant = Tenant::query()->active()->whereKey($tenantId)->first();

        if ($tenant === null) {
            return false;
        }

        return $user->isBoss() || $user->isMemberOf($tenant);
    }

    protected function persist(Tenant $tenant, ?User $user): void
    {
        session([self::SESSION_KEY => $tenant->id]);

        if ($user !== null && (int) $user->active_tenant_id !== (int) $tenant->id) {
            $user->forceFill([
                'active_tenant_id' => $tenant->id,
            ])->save();
        }
    }
}
