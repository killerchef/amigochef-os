<?php

namespace Database\Seeders;

use App\Enums\InventoryContextType;
use App\Models\InventoryContext;
use Illuminate\Database\Seeder;

class InventoryContextSeeder extends Seeder
{
    public function run(): void
    {
        InventoryContext::query()->updateOrCreate(
            ['slug' => 'amigochef-geral'],
            [
                'name' => 'AmigoChef — Geral',
                'type' => InventoryContextType::Business,
                'description' => 'Inventário geral do negócio AmigoChef.',
                'is_active' => true,
                'is_default' => true,
            ]
        );
    }
}
