<?php

namespace App\Models;

use App\Enums\InventoryContextType;
use App\Models\Concerns\BelongsToTenant;
use Database\Factories\InventoryContextFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryContext extends Model
{
    /** @use HasFactory<InventoryContextFactory> */
    use BelongsToTenant;

    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'slug',
        'type',
        'description',
        'is_active',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'type' => InventoryContextType::class,
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'active_inventory_context_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeDefault(Builder $query): Builder
    {
        return $query->where('is_default', true);
    }
}
