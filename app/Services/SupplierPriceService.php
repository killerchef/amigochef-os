<?php

namespace App\Services;

use App\Enums\TenantType;
use App\Models\SupplierItemPrice;
use App\Models\SupplierTenantLink;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class SupplierPriceService
{
    public function upsert(
        Tenant $supplier,
        Tenant $chef,
        string $itemKey,
        string $itemLabel,
        float|string $price,
        string $unit = 'kg',
        string $currency = 'EUR',
        bool $isActive = true,
    ): SupplierItemPrice {
        $this->assertLinked($supplier, $chef);

        return SupplierItemPrice::query()->updateOrCreate(
            [
                'supplier_tenant_id' => $supplier->id,
                'chef_tenant_id' => $chef->id,
                'item_key' => $itemKey,
            ],
            [
                'item_label' => $itemLabel,
                'unit' => $unit,
                'price' => $price,
                'currency' => $currency,
                'is_active' => $isActive,
            ]
        );
    }

    public function priceFor(Tenant $supplier, Tenant $chef, string $itemKey): ?SupplierItemPrice
    {
        return SupplierItemPrice::query()
            ->active()
            ->forSupplier($supplier)
            ->forChef($chef)
            ->where('item_key', $itemKey)
            ->first();
    }

    /**
     * @return Collection<int, SupplierItemPrice>
     */
    public function pricesForChef(Tenant $chef, ?Tenant $supplier = null): Collection
    {
        $query = SupplierItemPrice::query()
            ->active()
            ->forChef($chef)
            ->orderBy('item_label');

        if ($supplier !== null) {
            $query->forSupplier($supplier);
        }

        return $query->get();
    }

    public function assertLinked(Tenant $supplier, Tenant $chef): void
    {
        if ($supplier->type !== TenantType::Supplier) {
            throw ValidationException::withMessages([
                'supplier_tenant_id' => 'O tenant de origem tem de ser um fornecedor.',
            ]);
        }

        if ($chef->type !== TenantType::Chef) {
            throw ValidationException::withMessages([
                'chef_tenant_id' => 'O tenant de destino tem de ser um chef/catering.',
            ]);
        }

        $linked = SupplierTenantLink::query()
            ->active()
            ->where('supplier_tenant_id', $supplier->id)
            ->where('chef_tenant_id', $chef->id)
            ->exists();

        if (! $linked) {
            throw ValidationException::withMessages([
                'chef_tenant_id' => 'Fornecedor e chef não estão ligados.',
            ]);
        }
    }
}
