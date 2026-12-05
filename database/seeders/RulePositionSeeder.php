<?php

namespace Database\Seeders;

use App\Models\Position;
use App\Models\Rule;
use Illuminate\Database\Seeder;

class RulePositionSeeder extends Seeder
{
    public function run(): void
    {
        $rules = [
            ['code' => 'team.view', 'name' => 'Ver equipa', 'module' => 'team'],
            ['code' => 'team.manage', 'name' => 'Gerir equipa', 'module' => 'team'],
            ['code' => 'inventory.view', 'name' => 'Ver contextos de inventário', 'module' => 'inventory'],
            ['code' => 'inventory.switch', 'name' => 'Mudar contexto de inventário', 'module' => 'inventory'],
            ['code' => 'supplier_prices.view', 'name' => 'Ver preços de fornecedor', 'module' => 'purchases'],
            ['code' => 'supplier_prices.manage', 'name' => 'Gerir preços de fornecedor', 'module' => 'purchases'],
            ['code' => 'orders.view', 'name' => 'Ver pedidos (futuro)', 'module' => 'orders'],
            ['code' => 'stock.view', 'name' => 'Ver stock (futuro)', 'module' => 'stock'],
        ];

        foreach ($rules as $rule) {
            Rule::query()->updateOrCreate(
                ['code' => $rule['code']],
                [...$rule, 'description' => null, 'is_active' => true]
            );
        }

        $bundles = [
            'cozinheiro' => [
                'name' => 'Cozinheiro',
                'description' => 'Acesso operacional a inventário e stock (quando existir).',
                'rules' => ['inventory.view', 'inventory.switch', 'stock.view'],
            ],
            'gestor_compras' => [
                'name' => 'Gestor de compras',
                'description' => 'Vê preços por chef e pedidos futuros.',
                'rules' => ['inventory.view', 'supplier_prices.view', 'orders.view'],
            ],
            'assistente' => [
                'name' => 'Assistente',
                'description' => 'Consulta limitada.',
                'rules' => ['inventory.view', 'team.view'],
            ],
        ];

        foreach ($bundles as $code => $bundle) {
            $position = Position::query()->updateOrCreate(
                ['code' => $code],
                [
                    'name' => $bundle['name'],
                    'description' => $bundle['description'],
                    'is_active' => true,
                ]
            );

            $ruleIds = Rule::query()
                ->whereIn('code', $bundle['rules'])
                ->pluck('id');

            $position->rules()->sync($ruleIds);
        }
    }
}
