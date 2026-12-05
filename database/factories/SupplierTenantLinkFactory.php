<?php

namespace Database\Factories;

use App\Models\SupplierTenantLink;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupplierTenantLink>
 */
class SupplierTenantLinkFactory extends Factory
{
    protected $model = SupplierTenantLink::class;

    public function definition(): array
    {
        return [
            'supplier_tenant_id' => Tenant::factory()->supplier(),
            'chef_tenant_id' => Tenant::factory()->chef(),
            'is_active' => true,
        ];
    }
}
