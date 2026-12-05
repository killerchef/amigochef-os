<?php

use App\Enums\InventoryContextType;
use App\Enums\MembershipRole;
use App\Models\InventoryContext;
use App\Models\Tenant;
use App\Models\TenantMembership;
use App\Models\User;
use App\Services\InventoryContextManager;
use App\Services\TenantManager;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\Support\ContextProbeRecord;

uses(RefreshDatabase::class);

function seedTenantWithDefaultContext(): array
{
    $tenant = Tenant::factory()->chef()->create([
        'slug' => 'amigochef',
        'name' => 'AmigoChef Catering',
    ]);

    $context = InventoryContext::factory()->forTenant($tenant)->defaultContext()->create();

    return [$tenant, $context];
}

function memberUser(Tenant $tenant, ?InventoryContext $context = null): User
{
    $user = User::factory()->create([
        'active_tenant_id' => $tenant->id,
        'active_inventory_context_id' => $context?->id,
    ]);

    TenantMembership::factory()->owner()->create([
        'tenant_id' => $tenant->id,
        'user_id' => $user->id,
        'role' => MembershipRole::Owner,
    ]);

    return $user;
}

function createProbeTable(): void
{
    Schema::create('context_probe_records', function (Blueprint $table) {
        $table->id();
        $table->foreignId('inventory_context_id')->constrained('inventory_contexts');
        $table->string('label');
        $table->timestamps();
    });
}

it('assigns the default inventory context on authenticated requests', function () {
    [$tenant, $context] = seedTenantWithDefaultContext();
    $user = memberUser($tenant);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk();

    expect(session(TenantManager::SESSION_KEY))->toBe($tenant->id);
    expect(session(InventoryContextManager::SESSION_KEY))->toBe($context->id);
    expect($user->fresh()->active_inventory_context_id)->toBe($context->id);
});

it('switches the active inventory context via the selector', function () {
    [$tenant, $default] = seedTenantWithDefaultContext();
    $event = InventoryContext::factory()->forTenant($tenant)->event()->create([
        'name' => 'Casamento Silva',
        'slug' => 'casamento-silva',
    ]);
    $user = memberUser($tenant, $default);

    $this->actingAs($user)
        ->withSession([TenantManager::SESSION_KEY => $tenant->id])
        ->from(route('dashboard'))
        ->post(route('inventory-context.switch', $event))
        ->assertRedirect(route('dashboard'));

    expect(session(InventoryContextManager::SESSION_KEY))->toBe($event->id);
    expect($user->fresh()->active_inventory_context_id)->toBe($event->id);
});

it('rejects switching to an inactive inventory context', function () {
    [$tenant, $default] = seedTenantWithDefaultContext();
    $inactive = InventoryContext::factory()->forTenant($tenant)->inactive()->create([
        'name' => 'Arquivo',
        'slug' => 'arquivo',
    ]);
    $user = memberUser($tenant, $default);

    $this->actingAs($user)
        ->withSession([TenantManager::SESSION_KEY => $tenant->id])
        ->from(route('dashboard'))
        ->post(route('inventory-context.switch', $inactive))
        ->assertForbidden();

    expect($user->fresh()->active_inventory_context_id)->toBe($default->id);
});

it('scopes models using BelongsToInventoryContext to the active context', function () {
    [$tenant, $alpha] = seedTenantWithDefaultContext();
    $beta = InventoryContext::factory()->forTenant($tenant)->create([
        'name' => 'Cliente Beta',
        'slug' => 'cliente-beta',
        'type' => InventoryContextType::Client,
    ]);

    createProbeTable();

    $user = memberUser($tenant);
    $tenants = app(TenantManager::class);
    $manager = app(InventoryContextManager::class);

    $this->actingAs($user);
    $tenants->switchTo($tenant, $user);
    $manager->switchTo($alpha, $user);
    ContextProbeRecord::query()->create(['label' => 'alpha-row']);

    $manager->switchTo($beta, $user);
    ContextProbeRecord::query()->create(['label' => 'beta-row']);

    expect(ContextProbeRecord::query()->pluck('label')->all())->toBe(['beta-row']);

    $manager->switchTo($alpha, $user);
    expect(ContextProbeRecord::query()->pluck('label')->all())->toBe(['alpha-row']);

    expect(ContextProbeRecord::query()->withoutInventoryContext()->count())->toBe(2);
});
