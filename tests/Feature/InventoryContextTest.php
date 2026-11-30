<?php

use App\Enums\InventoryContextType;
use App\Models\InventoryContext;
use App\Models\User;
use App\Services\InventoryContextManager;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\Support\ContextProbeRecord;

uses(RefreshDatabase::class);

function seedDefaultContext(): InventoryContext
{
    return InventoryContext::factory()->defaultContext()->create();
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
    $context = seedDefaultContext();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk();

    expect(session(InventoryContextManager::SESSION_KEY))->toBe($context->id);
    expect($user->fresh()->active_inventory_context_id)->toBe($context->id);
});

it('switches the active inventory context via the selector', function () {
    $default = seedDefaultContext();
    $event = InventoryContext::factory()->event()->create([
        'name' => 'Casamento Silva',
        'slug' => 'casamento-silva',
    ]);
    $user = User::factory()->create([
        'active_inventory_context_id' => $default->id,
    ]);

    $this->actingAs($user)
        ->from(route('dashboard'))
        ->post(route('inventory-context.switch', $event))
        ->assertRedirect(route('dashboard'));

    expect(session(InventoryContextManager::SESSION_KEY))->toBe($event->id);
    expect($user->fresh()->active_inventory_context_id)->toBe($event->id);
});

it('rejects switching to an inactive inventory context', function () {
    $default = seedDefaultContext();
    $inactive = InventoryContext::factory()->inactive()->create([
        'name' => 'Arquivo',
        'slug' => 'arquivo',
    ]);
    $user = User::factory()->create([
        'active_inventory_context_id' => $default->id,
    ]);

    $this->actingAs($user)
        ->from(route('dashboard'))
        ->post(route('inventory-context.switch', $inactive))
        ->assertForbidden();

    expect($user->fresh()->active_inventory_context_id)->toBe($default->id);
});

it('scopes models using BelongsToInventoryContext to the active context', function () {
    $alpha = seedDefaultContext();
    $beta = InventoryContext::factory()->create([
        'name' => 'Cliente Beta',
        'slug' => 'cliente-beta',
        'type' => InventoryContextType::Client,
    ]);

    createProbeTable();

    $user = User::factory()->create();
    $manager = app(InventoryContextManager::class);

    $this->actingAs($user);
    $manager->switchTo($alpha, $user);
    ContextProbeRecord::query()->create(['label' => 'alpha-row']);

    $manager->switchTo($beta, $user);
    ContextProbeRecord::query()->create(['label' => 'beta-row']);

    expect(ContextProbeRecord::query()->pluck('label')->all())->toBe(['beta-row']);

    $manager->switchTo($alpha, $user);
    expect(ContextProbeRecord::query()->pluck('label')->all())->toBe(['alpha-row']);

    expect(ContextProbeRecord::query()->withoutInventoryContext()->count())->toBe(2);
});
