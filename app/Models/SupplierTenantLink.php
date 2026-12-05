<?php

namespace App\Models;

use Database\Factories\SupplierTenantLinkFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierTenantLink extends Model
{
    /** @use HasFactory<SupplierTenantLinkFactory> */
    use HasFactory;

    protected $fillable = [
        'supplier_tenant_id',
        'chef_tenant_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function supplierTenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'supplier_tenant_id');
    }

    public function chefTenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'chef_tenant_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
