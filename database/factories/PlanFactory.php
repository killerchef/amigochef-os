<?php

namespace Database\Factories;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Plan>
 */
class PlanFactory extends Factory
{
    protected $model = Plan::class;

    public function definition(): array
    {
        $max = fake()->numberBetween(1, 5);

        return [
            'code' => 'plan-'.fake()->unique()->numerify('###'),
            'name' => 'Plano '.$max,
            'max_employees' => $max,
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }
}
