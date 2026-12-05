<?php

namespace Database\Seeders;

use App\Enums\InventoryContextType;
use App\Enums\TenantType;
use App\Models\InventoryContext;
use App\Models\Plan;
use App\Models\Position;
use App\Models\SupplierItemPrice;
use App\Models\SupplierTenantLink;
use App\Models\Tenant;
use App\Models\User;
use App\Services\MembershipService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TenancyDemoSeeder extends Seeder
{
    public function run(): void
    {
        /** @var MembershipService $memberships */
        $memberships = app(MembershipService::class);

        $plan = Plan::query()->where('code', 'equipe')->firstOrFail();

        $boss = User::query()->updateOrCreate(
            ['email' => 'boss@amigochef.local'],
            [
                'name' => 'Boss AmigoChef',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_boss' => true,
            ]
        );

        $chefTenant = Tenant::query()->updateOrCreate(
            ['slug' => 'amigochef'],
            [
                'name' => 'AmigoChef Catering',
                'type' => TenantType::Chef,
                'plan_id' => $plan->id,
                'is_active' => true,
            ]
        );

        $otherChef = Tenant::query()->updateOrCreate(
            ['slug' => 'casa-do-mar'],
            [
                'name' => 'Casa do Mar',
                'type' => TenantType::Chef,
                'plan_id' => $plan->id,
                'is_active' => true,
            ]
        );

        $supplier = Tenant::query()->updateOrCreate(
            ['slug' => 'horta-verde'],
            [
                'name' => 'Horta Verde',
                'type' => TenantType::Supplier,
                'plan_id' => null,
                'is_active' => true,
            ]
        );

        $owner = User::query()->updateOrCreate(
            ['email' => 'chef@amigochef.local'],
            [
                'name' => 'Chef Amigo',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_boss' => false,
                'active_tenant_id' => $chefTenant->id,
            ]
        );

        $memberships->addOwner($chefTenant, $owner);

        $otherOwner = User::query()->updateOrCreate(
            ['email' => 'owner@casadomar.local'],
            [
                'name' => 'Ana Mar',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'active_tenant_id' => $otherChef->id,
            ]
        );
        $memberships->addOwner($otherChef, $otherOwner);

        $supplierOwner = User::query()->updateOrCreate(
            ['email' => 'fornecedor@hortaverde.local'],
            [
                'name' => 'João Horta',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'active_tenant_id' => $supplier->id,
            ]
        );
        $memberships->addOwner($supplier, $supplierOwner);

        $position = Position::query()->where('code', 'cozinheiro')->first();

        $employee = User::query()->updateOrCreate(
            ['email' => 'colab@amigochef.local'],
            [
                'name' => 'Colaborador Cozinha',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'active_tenant_id' => $chefTenant->id,
            ]
        );
        $memberships->addEmployee($chefTenant, $employee, $position);

        foreach ([
            [$chefTenant, 'amigochef-geral', 'AmigoChef — Geral'],
            [$otherChef, 'geral', 'Casa do Mar — Geral'],
            [$supplier, 'geral', 'Horta Verde — Geral'],
        ] as [$tenant, $slug, $name]) {
            InventoryContext::query()->withoutTenant()->updateOrCreate(
                [
                    'tenant_id' => $tenant->id,
                    'slug' => $slug,
                ],
                [
                    'name' => $name,
                    'type' => InventoryContextType::Business,
                    'description' => 'Inventário geral de '.$tenant->name,
                    'is_active' => true,
                    'is_default' => true,
                ]
            );
        }

        $owner->forceFill([
            'active_inventory_context_id' => InventoryContext::query()
                ->withoutTenant()
                ->where('tenant_id', $chefTenant->id)
                ->where('slug', 'amigochef-geral')
                ->value('id'),
        ])->save();

        foreach ([$chefTenant, $otherChef] as $chef) {
            SupplierTenantLink::query()->updateOrCreate(
                [
                    'supplier_tenant_id' => $supplier->id,
                    'chef_tenant_id' => $chef->id,
                ],
                ['is_active' => true]
            );
        }

        // Same item_key, different prices per chef — Phase 0.5 critical invariant.
        SupplierItemPrice::query()->updateOrCreate(
            [
                'supplier_tenant_id' => $supplier->id,
                'chef_tenant_id' => $chefTenant->id,
                'item_key' => 'tomate-rama',
            ],
            [
                'item_label' => 'Tomate rama',
                'unit' => 'kg',
                'price' => 1.8500,
                'currency' => 'EUR',
                'is_active' => true,
            ]
        );

        SupplierItemPrice::query()->updateOrCreate(
            [
                'supplier_tenant_id' => $supplier->id,
                'chef_tenant_id' => $otherChef->id,
                'item_key' => 'tomate-rama',
            ],
            [
                'item_label' => 'Tomate rama',
                'unit' => 'kg',
                'price' => 2.2000,
                'currency' => 'EUR',
                'is_active' => true,
            ]
        );

        $boss->forceFill(['active_tenant_id' => $chefTenant->id])->save();
    }
}
