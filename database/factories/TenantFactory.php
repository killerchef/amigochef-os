<?php

namespace Database\Factories;

use App\Enums\TenantType;
use App\Models\Plan;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Tenant>
 */
class TenantFactory extends Factory
{
    protected $model = Tenant::class;

    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'type' => TenantType::Chef,
            'plan_id' => Plan::factory(),
            'is_active' => true,
        ];
    }

    public function chef(?Plan $plan = null): static
    {
        return $this->state(fn () => [
            'type' => TenantType::Chef,
            'plan_id' => $plan?->id ?? Plan::factory(),
        ]);
    }

    public function supplier(): static
    {
        return $this->state(fn () => [
            'type' => TenantType::Supplier,
            'plan_id' => null,
        ]);
    }
}
