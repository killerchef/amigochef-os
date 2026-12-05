<?php

namespace Database\Factories;

use App\Enums\InventoryContextType;
use App\Models\InventoryContext;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<InventoryContext>
 */
class InventoryContextFactory extends Factory
{
    protected $model = InventoryContext::class;

    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'tenant_id' => Tenant::factory()->chef(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'type' => InventoryContextType::Business,
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
            'is_default' => false,
        ];
    }

    public function defaultContext(): static
    {
        return $this->state(fn () => [
            'name' => 'AmigoChef — Geral',
            'slug' => 'amigochef-geral',
            'type' => InventoryContextType::Business,
            'description' => 'Inventário geral do negócio AmigoChef.',
            'is_active' => true,
            'is_default' => true,
        ]);
    }

    public function forTenant(Tenant $tenant): static
    {
        return $this->state(fn () => [
            'tenant_id' => $tenant->id,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'is_active' => false,
        ]);
    }

    public function client(): static
    {
        return $this->state(fn () => [
            'type' => InventoryContextType::Client,
        ]);
    }

    public function event(): static
    {
        return $this->state(fn () => [
            'type' => InventoryContextType::Event,
        ]);
    }
}
