<?php

namespace App\Models;

use Database\Factories\SupplierItemPriceFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Supplier catalog price for a specific chef/tenant.
 *
 * Intentionally not globally scoped: the same item_key can (and should)
 * resolve to different rows per chef_tenant_id. Use SupplierPriceService.
 */
class SupplierItemPrice extends Model
{
    /** @use HasFactory<SupplierItemPriceFactory> */
    use HasFactory;

    protected $fillable = [
        'supplier_tenant_id',
        'chef_tenant_id',
        'item_key',
        'item_label',
        'unit',
        'price',
        'currency',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:4',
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

    public function scopeForChef(Builder $query, int|Tenant $chef): Builder
    {
        $id = $chef instanceof Tenant ? $chef->id : $chef;

        return $query->where('chef_tenant_id', $id);
    }

    public function scopeForSupplier(Builder $query, int|Tenant $supplier): Builder
    {
        $id = $supplier instanceof Tenant ? $supplier->id : $supplier;

        return $query->where('supplier_tenant_id', $id);
    }
}
