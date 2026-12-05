<?php

namespace App\Models\Concerns;

use App\Models\Tenant;
use App\Services\TenantManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Enforce multi-tenant isolation on Eloquent models.
 *
 * Models using this trait are scoped to the active tenant and stamped
 * with the tenant foreign key on create. Override getTenantIdColumn()
 * when the column is not tenant_id (e.g. chef_tenant_id).
 *
 * @mixin Model
 */
trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder): void {
            /** @var Model&self $model */
            $model = $builder->getModel();
            $column = $model->getQualifiedTenantIdColumn();
            $tenantId = app(TenantManager::class)->activeId();

            if ($tenantId === null) {
                $builder->whereRaw('1 = 0');

                return;
            }

            $builder->where($column, $tenantId);
        });

        static::creating(function (Model $model): void {
            /** @var Model&self $model */
            $column = $model->getTenantIdColumn();

            if ($model->getAttribute($column) !== null) {
                return;
            }

            $tenantId = app(TenantManager::class)->activeId();

            if ($tenantId === null) {
                throw new \RuntimeException(
                    'Não é possível criar registos sem um tenant ativo.'
                );
            }

            $model->setAttribute($column, $tenantId);
        });
    }

    public function getTenantIdColumn(): string
    {
        return 'tenant_id';
    }

    public function getQualifiedTenantIdColumn(): string
    {
        return $this->getTable().'.'.$this->getTenantIdColumn();
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, $this->getTenantIdColumn());
    }

    public function scopeWithoutTenant(Builder $query): Builder
    {
        return $query->withoutGlobalScope('tenant');
    }

    public function scopeForTenant(Builder $query, int|Tenant $tenant): Builder
    {
        $id = $tenant instanceof Tenant ? $tenant->id : $tenant;

        /** @var Model&self $model */
        $model = $query->getModel();

        return $query
            ->withoutGlobalScope('tenant')
            ->where($model->getQualifiedTenantIdColumn(), $id);
    }
}
