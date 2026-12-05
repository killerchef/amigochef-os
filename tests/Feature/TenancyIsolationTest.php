<?php

use App\Enums\MembershipRole;
use App\Models\InventoryContext;
use App\Models\Tenant;
use App\Models\TenantMembership;
use App\Models\User;
use App\Services\TenantManager;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('keeps inventory contexts isolated between tenants', function () {
    $alpha = Tenant::factory()->chef()->create(['slug' => 'alpha']);
    $beta = Tenant::factory()->chef()->create(['slug' => 'beta']);

    $alphaContext = InventoryContext::factory()->forTenant($alpha)->create([
        'slug' => 'geral',
        'name' => 'Alpha Geral',
        'is_default' => true,
    ]);
    InventoryContext::factory()->forTenant($beta)->create([
        'slug' => 'geral',
        'name' => 'Beta Geral',
        'is_default' => true,
    ]);

    $user = User::factory()->create(['active_tenant_id' => $alpha->id]);
    TenantMembership::factory()->owner()->create([
        'tenant_id' => $alpha->id,
        'user_id' => $user->id,
        'role' => MembershipRole::Owner,
    ]);

    $this->actingAs($user)
        ->withSession([TenantManager::SESSION_KEY => $alpha->id])
        ->get(route('dashboard'))
        ->assertOk();

    $visible = InventoryContext::query()->pluck('id')->all();

    expect($visible)->toBe([$alphaContext->id]);
    expect(InventoryContext::query()->withoutTenant()->count())->toBe(2);
});

it('forbids switching to another tenant without membership', function () {
    $alpha = Tenant::factory()->chef()->create();
    $beta = Tenant::factory()->chef()->create();

    InventoryContext::factory()->forTenant($alpha)->defaultContext()->create([
        'slug' => 'geral-a',
    ]);

    $user = User::factory()->create(['active_tenant_id' => $alpha->id]);
    TenantMembership::factory()->owner()->create([
        'tenant_id' => $alpha->id,
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->from(route('dashboard'))
        ->post(route('tenant.switch', $beta))
        ->assertSessionHasErrors('tenant');

    expect($user->fresh()->active_tenant_id)->toBe($alpha->id);
});

it('allows boss to open tenant admin pages', function () {
    $boss = User::factory()->boss()->create();
    Tenant::factory()->chef()->create();

    $this->actingAs($boss)
        ->get(route('boss.tenants.index'))
        ->assertOk();
});

it('blocks non-boss from boss routes', function () {
    $tenant = Tenant::factory()->chef()->create();
    $user = User::factory()->create(['active_tenant_id' => $tenant->id]);
    TenantMembership::factory()->owner()->create([
        'tenant_id' => $tenant->id,
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->get(route('boss.tenants.index'))
        ->assertForbidden();
});
