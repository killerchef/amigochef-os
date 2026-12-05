<?php

namespace App\Services;

use App\Models\InventoryContext;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class InventoryContextManager
{
    public const SESSION_KEY = 'active_inventory_context_id';

    public function __construct(
        protected TenantManager $tenants
    ) {}

    public function active(): ?InventoryContext
    {
        $id = $this->activeId();

        if ($id === null) {
            return null;
        }

        return $this->tenantScopedQuery()->active()->find($id);
    }

    public function activeId(): ?int
    {
        $sessionId = session(self::SESSION_KEY);

        if (is_numeric($sessionId)) {
            $id = (int) $sessionId;

            if ($this->tenantScopedQuery()->active()->whereKey($id)->exists()) {
                return $id;
            }
        }

        $user = Auth::user();

        if ($user?->active_inventory_context_id) {
            $id = (int) $user->active_inventory_context_id;

            if ($this->tenantScopedQuery()->active()->whereKey($id)->exists()) {
                return $id;
            }
        }

        return $this->default()?->id;
    }

    public function default(?Tenant $tenant = null): ?InventoryContext
    {
        $tenant ??= $this->tenants->active();

        if ($tenant === null) {
            return null;
        }

        $slug = config('amigochef.default_inventory_context_slug');
        $query = InventoryContext::query()
            ->withoutTenant()
            ->where('tenant_id', $tenant->id)
            ->active();

        if ($slug) {
            $bySlug = (clone $query)->where('slug', $slug)->first();

            if ($bySlug) {
                return $bySlug;
            }
        }

        return (clone $query)
            ->default()
            ->orderBy('id')
            ->first()
            ?? (clone $query)->orderBy('id')->first();
    }

    public function ensureActiveContext(?User $user = null): ?InventoryContext
    {
        $user ??= Auth::user();
        $tenant = $this->tenants->active();

        if ($tenant === null) {
            return null;
        }

        $current = $this->active();

        if ($current !== null) {
            $this->persist($current, $user);

            return $current;
        }

        $fallback = $this->default($tenant);

        if ($fallback === null) {
            return null;
        }

        $this->persist($fallback, $user);

        return $fallback;
    }

    public function switchTo(InventoryContext|int $context, ?User $user = null): InventoryContext
    {
        $user ??= Auth::user();

        $model = $context instanceof InventoryContext
            ? $context
            : InventoryContext::query()->withoutTenant()->findOrFail($context);

        if (! $model->is_active) {
            throw ValidationException::withMessages([
                'inventory_context' => 'Este contexto de inventário está inativo.',
            ]);
        }

        $tenant = $this->tenants->active();

        if ($tenant === null || (int) $model->tenant_id !== (int) $tenant->id) {
            throw ValidationException::withMessages([
                'inventory_context' => 'Este contexto não pertence ao tenant ativo.',
            ]);
        }

        $this->persist($model, $user);

        return $model;
    }

    public function available(?Tenant $tenant = null): Collection
    {
        $tenant ??= $this->tenants->active();

        if ($tenant === null) {
            return new Collection;
        }

        return InventoryContext::query()
            ->withoutTenant()
            ->where('tenant_id', $tenant->id)
            ->active()
            ->orderBy('name')
            ->get();
    }

    protected function tenantScopedQuery()
    {
        $tenantId = $this->tenants->activeId();

        $query = InventoryContext::query()->withoutTenant();

        if ($tenantId === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where('tenant_id', $tenantId);
    }

    protected function persist(InventoryContext $context, ?User $user): void
    {
        session([self::SESSION_KEY => $context->id]);

        if ($user !== null && (int) $user->active_inventory_context_id !== (int) $context->id) {
            $user->forceFill([
                'active_inventory_context_id' => $context->id,
            ])->save();
        }
    }
}
