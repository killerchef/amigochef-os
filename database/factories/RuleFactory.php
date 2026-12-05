<?php

namespace Database\Factories;

use App\Models\Rule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rule>
 */
class RuleFactory extends Factory
{
    protected $model = Rule::class;

    public function definition(): array
    {
        $code = 'rule_'.fake()->unique()->numerify('###');

        return [
            'code' => $code,
            'name' => fake()->words(3, true),
            'module' => fake()->randomElement(['stock', 'orders', 'team', 'purchases']),
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }
}
