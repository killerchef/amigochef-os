<?php

return [

    /*
    |--------------------------------------------------------------------------
    | AmigoChef OS defaults (Portugal)
    |--------------------------------------------------------------------------
    */

    'currency' => env('AMIGOCHEF_CURRENCY', 'EUR'),

    'currency_symbol' => env('AMIGOCHEF_CURRENCY_SYMBOL', '€'),

    'date_format' => env('AMIGOCHEF_DATE_FORMAT', 'd/m/Y'),

    'datetime_format' => env('AMIGOCHEF_DATETIME_FORMAT', 'd/m/Y H:i'),

    'timezone' => env('AMIGOCHEF_TIMEZONE', 'Europe/Lisbon'),

    'locale' => env('AMIGOCHEF_LOCALE', 'pt_PT'),

    'unit_system' => 'metric',

    'default_inventory_context_slug' => 'amigochef-geral',

    /*
    |--------------------------------------------------------------------------
    | Navigation modules (Phase 0: only dashboard + settings active)
    |--------------------------------------------------------------------------
    */

    'navigation' => [
        [
            'key' => 'dashboard',
            'label' => 'Dashboard',
            'route' => 'dashboard',
            'icon' => 'dashboard',
            'available' => true,
            'audience' => 'all',
        ],
        [
            'key' => 'team',
            'label' => 'Equipa',
            'route' => 'team.index',
            'icon' => 'team',
            'available' => true,
            'audience' => 'owner',
        ],
        [
            'key' => 'supplier_prices',
            'label' => 'Preços fornecedor',
            'route' => 'supplier-prices.index',
            'icon' => 'purchases',
            'available' => true,
            'audience' => 'member',
        ],
        [
            'key' => 'boss_tenants',
            'label' => 'Tenants',
            'route' => 'boss.tenants.index',
            'icon' => 'settings',
            'available' => true,
            'audience' => 'boss',
        ],
        [
            'key' => 'boss_plans',
            'label' => 'Planos',
            'route' => 'boss.plans.index',
            'icon' => 'settings',
            'available' => true,
            'audience' => 'boss',
        ],
        [
            'key' => 'boss_rules',
            'label' => 'Regras',
            'route' => 'boss.rules.index',
            'icon' => 'settings',
            'available' => true,
            'audience' => 'boss',
        ],
        [
            'key' => 'boss_positions',
            'label' => 'Posições',
            'route' => 'boss.positions.index',
            'icon' => 'settings',
            'available' => true,
            'audience' => 'boss',
        ],
        [
            'key' => 'items',
            'label' => 'Items',
            'route' => null,
            'icon' => 'items',
            'available' => false,
            'audience' => 'all',
        ],
        [
            'key' => 'recipes',
            'label' => 'Receitas',
            'route' => null,
            'icon' => 'recipes',
            'available' => false,
            'audience' => 'all',
        ],
        [
            'key' => 'stock',
            'label' => 'Stock',
            'route' => null,
            'icon' => 'stock',
            'available' => false,
            'audience' => 'all',
        ],
        [
            'key' => 'requests',
            'label' => 'Pedidos',
            'route' => null,
            'icon' => 'requests',
            'available' => false,
            'audience' => 'all',
        ],
        [
            'key' => 'production',
            'label' => 'Produção',
            'route' => null,
            'icon' => 'production',
            'available' => false,
            'audience' => 'all',
        ],
        [
            'key' => 'purchases',
            'label' => 'Compras',
            'route' => null,
            'icon' => 'purchases',
            'available' => false,
            'audience' => 'all',
        ],
        [
            'key' => 'suppliers',
            'label' => 'Fornecedores',
            'route' => null,
            'icon' => 'suppliers',
            'available' => false,
            'audience' => 'all',
        ],
        [
            'key' => 'clients',
            'label' => 'Clientes',
            'route' => null,
            'icon' => 'clients',
            'available' => false,
            'audience' => 'all',
        ],
        [
            'key' => 'deliveries',
            'label' => 'Entregas',
            'route' => null,
            'icon' => 'deliveries',
            'available' => false,
            'audience' => 'all',
        ],
        [
            'key' => 'mise',
            'label' => 'Mise-en-place',
            'route' => null,
            'icon' => 'mise',
            'available' => false,
            'audience' => 'all',
        ],
        [
            'key' => 'reports',
            'label' => 'Relatórios',
            'route' => null,
            'icon' => 'reports',
            'available' => false,
            'audience' => 'all',
        ],
        [
            'key' => 'settings',
            'label' => 'Definições',
            'route' => 'profile.edit',
            'icon' => 'settings',
            'available' => true,
            'audience' => 'all',
        ],
    ],

];
