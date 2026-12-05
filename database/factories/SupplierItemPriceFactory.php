<?php

namespace Database\Factories;

use App\Models\SupplierItemPrice;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupplierItemPrice>
 */
class SupplierItemPriceFactory extends Factory
{
    protected $model = SupplierItemPrice::class;

    public function definition(): array
    {
        return [
            'supplier_tenant_id' => Tenant::factory()->supplier(),
            'chef_tenant_id' => Tenant::factory()->chef(),
            'item_key' => 'item_'.fake()->unique()->numerify('###'),
            'item_label' => fake()->words(2, true),
            'unit' => 'kg',
            'price' => fake()->randomFloat(4, 0.5, 40),
            'currency' => 'EUR',
            'is_active' => true,
        ];
    }
}
