<?php

namespace App\Models\Concerns;

use App\Models\InventoryContext;
use App\Services\InventoryContextManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Enforce Inventory Context isolation on Eloquent models.
 *
 * Models using this trait are automatically scoped to the active context
 * and stamped with inventory_context_id on create.
 *
 * @mixin Model
 */
trait BelongsToInventoryContext
{
    public static function bootBelongsToInventoryContext(): void
    {
        static::addGlobalScope('inventory_context', function (Builder $builder): void {
            $contextId = app(InventoryContextManager::class)->activeId();

            if ($contextId === null) {
                $builder->whereRaw('1 = 0');

                return;
            }

            $builder->where(
                $builder->getModel()->getTable().'.inventory_context_id',
                $contextId
            );
        });

        static::creating(function (Model $model): void {
            if ($model->getAttribute('inventory_context_id') !== null) {
                return;
            }

            $contextId = app(InventoryContextManager::class)->activeId();

            if ($contextId === null) {
                throw new \RuntimeException(
                    'Não é possível criar registos sem um contexto de inventário ativo.'
                );
            }

            $model->setAttribute('inventory_context_id', $contextId);
        });
    }

    public function inventoryContext(): BelongsTo
    {
        return $this->belongsTo(InventoryContext::class);
    }

    public function scopeWithoutInventoryContext(Builder $query): Builder
    {
        return $query->withoutGlobalScope('inventory_context');
    }

    public function scopeForInventoryContext(Builder $query, int|InventoryContext $context): Builder
    {
        $id = $context instanceof InventoryContext ? $context->id : $context;

        return $query
            ->withoutGlobalScope('inventory_context')
            ->where($query->getModel()->getTable().'.inventory_context_id', $id);
    }
}
