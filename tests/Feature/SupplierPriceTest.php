<?php

use App\Models\SupplierTenantLink;
use App\Models\Tenant;
use App\Services\SupplierPriceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

it('stores different prices for the same item per chef tenant', function () {
    $supplier = Tenant::factory()->supplier()->create();
    $chefA = Tenant::factory()->chef()->create(['slug' => 'chef-a']);
    $chefB = Tenant::factory()->chef()->create(['slug' => 'chef-b']);

    SupplierTenantLink::factory()->create([
        'supplier_tenant_id' => $supplier->id,
        'chef_tenant_id' => $chefA->id,
    ]);
    SupplierTenantLink::factory()->create([
        'supplier_tenant_id' => $supplier->id,
        'chef_tenant_id' => $chefB->id,
    ]);

    /** @var SupplierPriceService $prices */
    $prices = app(SupplierPriceService::class);

    $prices->upsert($supplier, $chefA, 'tomate-rama', 'Tomate rama', 1.85);
    $prices->upsert($supplier, $chefB, 'tomate-rama', 'Tomate rama', 2.20);

    $priceA = $prices->priceFor($supplier, $chefA, 'tomate-rama');
    $priceB = $prices->priceFor($supplier, $chefB, 'tomate-rama');

    expect($priceA)->not->toBeNull();
    expect($priceB)->not->toBeNull();
    expect((float) $priceA->price)->toBe(1.85);
    expect((float) $priceB->price)->toBe(2.20);
    expect($priceA->id)->not->toBe($priceB->id);
});

it('rejects prices when supplier and chef are not linked', function () {
    $supplier = Tenant::factory()->supplier()->create();
    $chef = Tenant::factory()->chef()->create();

    expect(fn () => app(SupplierPriceService::class)->upsert(
        $supplier,
        $chef,
        'azeite',
        'Azeite',
        8.5
    ))->toThrow(ValidationException::class);
});

it('lists only the active chef tenant prices', function () {
    $supplier = Tenant::factory()->supplier()->create();
    $chefA = Tenant::factory()->chef()->create();
    $chefB = Tenant::factory()->chef()->create();

    foreach ([$chefA, $chefB] as $chef) {
        SupplierTenantLink::factory()->create([
            'supplier_tenant_id' => $supplier->id,
            'chef_tenant_id' => $chef->id,
        ]);
    }

    $service = app(SupplierPriceService::class);
    $service->upsert($supplier, $chefA, 'batata', 'Batata', 0.9);
    $service->upsert($supplier, $chefB, 'batata', 'Batata', 1.1);

    $forA = $service->pricesForChef($chefA);

    expect($forA)->toHaveCount(1);
    expect((float) $forA->first()->price)->toBe(0.9);
    expect($forA->first()->chef_tenant_id)->toBe($chefA->id);
});
