<?php

namespace App\Models;

use App\Enums\MembershipRole;
use App\Enums\TenantType;
use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'plan_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'type' => TenantType::class,
            'is_active' => 'boolean',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(TenantMembership::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'tenant_memberships')
            ->withPivot(['role', 'position_id', 'is_active'])
            ->withTimestamps();
    }

    public function inventoryContexts(): HasMany
    {
        return $this->hasMany(InventoryContext::class);
    }

    public function supplierLinksAsSupplier(): HasMany
    {
        return $this->hasMany(SupplierTenantLink::class, 'supplier_tenant_id');
    }

    public function supplierLinksAsChef(): HasMany
    {
        return $this->hasMany(SupplierTenantLink::class, 'chef_tenant_id');
    }

    public function supplierItemPricesAsSupplier(): HasMany
    {
        return $this->hasMany(SupplierItemPrice::class, 'supplier_tenant_id');
    }

    public function supplierItemPricesAsChef(): HasMany
    {
        return $this->hasMany(SupplierItemPrice::class, 'chef_tenant_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeChef(Builder $query): Builder
    {
        return $query->where('type', TenantType::Chef);
    }

    public function scopeSupplier(Builder $query): Builder
    {
        return $query->where('type', TenantType::Supplier);
    }

    public function isChef(): bool
    {
        return $this->type === TenantType::Chef;
    }

    public function isSupplier(): bool
    {
        return $this->type === TenantType::Supplier;
    }

    public function employeeSeatLimit(): int
    {
        if ($this->isSupplier()) {
            return (int) config('tenancy.supplier_max_employees', 2);
        }

        return (int) ($this->plan?->max_employees ?? 1);
    }

    public function activeEmployeeCount(): int
    {
        return $this->memberships()
            ->where('role', MembershipRole::Employee)
            ->where('is_active', true)
            ->count();
    }

    public function remainingEmployeeSeats(): int
    {
        return max(0, $this->employeeSeatLimit() - $this->activeEmployeeCount());
    }
}
