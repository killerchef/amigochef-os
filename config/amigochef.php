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
        ],
        [
            'key' => 'items',
            'label' => 'Items',
            'route' => null,
            'icon' => 'items',
            'available' => false,
        ],
        [
            'key' => 'recipes',
            'label' => 'Receitas',
            'route' => null,
            'icon' => 'recipes',
            'available' => false,
        ],
        [
            'key' => 'stock',
            'label' => 'Stock',
            'route' => null,
            'icon' => 'stock',
            'available' => false,
        ],
        [
            'key' => 'requests',
            'label' => 'Pedidos',
            'route' => null,
            'icon' => 'requests',
            'available' => false,
        ],
        [
            'key' => 'production',
            'label' => 'Produção',
            'route' => null,
            'icon' => 'production',
            'available' => false,
        ],
        [
            'key' => 'purchases',
            'label' => 'Compras',
            'route' => null,
            'icon' => 'purchases',
            'available' => false,
        ],
        [
            'key' => 'suppliers',
            'label' => 'Fornecedores',
            'route' => null,
            'icon' => 'suppliers',
            'available' => false,
        ],
        [
            'key' => 'clients',
            'label' => 'Clientes',
            'route' => null,
            'icon' => 'clients',
            'available' => false,
        ],
        [
            'key' => 'deliveries',
            'label' => 'Entregas',
            'route' => null,
            'icon' => 'deliveries',
            'available' => false,
        ],
        [
            'key' => 'mise',
            'label' => 'Mise-en-place',
            'route' => null,
            'icon' => 'mise',
            'available' => false,
        ],
        [
            'key' => 'reports',
            'label' => 'Relatórios',
            'route' => null,
            'icon' => 'reports',
            'available' => false,
        ],
        [
            'key' => 'settings',
            'label' => 'Definições',
            'route' => 'profile.edit',
            'icon' => 'settings',
            'available' => true,
        ],
    ],

];
