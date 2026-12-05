<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'code' => 'solo',
                'name' => 'Solo',
                'max_employees' => 1,
                'description' => '1 colaborador além do proprietário.',
            ],
            [
                'code' => 'equipe',
                'name' => 'Equipe',
                'max_employees' => 3,
                'description' => 'Até 3 colaboradores.',
            ],
            [
                'code' => 'brigada',
                'name' => 'Brigada',
                'max_employees' => 5,
                'description' => 'Até 5 colaboradores (máximo do plano).',
            ],
        ];

        foreach ($plans as $plan) {
            Plan::query()->updateOrCreate(
                ['code' => $plan['code']],
                [...$plan, 'is_active' => true]
            );
        }
    }
}
