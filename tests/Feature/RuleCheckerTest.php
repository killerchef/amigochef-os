<?php

use App\Enums\MembershipRole;
use App\Models\Position;
use App\Models\Rule;
use App\Models\Tenant;
use App\Models\TenantMembership;
use App\Models\User;
use App\Services\RuleChecker;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('grants owners all rules within their tenant', function () {
    $tenant = Tenant::factory()->chef()->create();
    $user = User::factory()->create(['active_tenant_id' => $tenant->id]);
    TenantMembership::factory()->owner()->create([
        'tenant_id' => $tenant->id,
        'user_id' => $user->id,
        'role' => MembershipRole::Owner,
    ]);

    expect(app(RuleChecker::class)->allows($user, 'stock.view', $tenant))->toBeTrue();
});

it('grants employees only rules from their position', function () {
    $tenant = Tenant::factory()->chef()->create();
    $allowed = Rule::factory()->create(['code' => 'inventory.view']);
    $denied = Rule::factory()->create(['code' => 'team.manage']);
    $position = Position::factory()->create();
    $position->rules()->attach($allowed->id);

    $user = User::factory()->create(['active_tenant_id' => $tenant->id]);
    TenantMembership::factory()->employee()->create([
        'tenant_id' => $tenant->id,
        'user_id' => $user->id,
        'position_id' => $position->id,
    ]);

    $checker = app(RuleChecker::class);

    expect($checker->allows($user, 'inventory.view', $tenant))->toBeTrue();
    expect($checker->allows($user, 'team.manage', $tenant))->toBeFalse();
    expect($checker->codesFor($user, $tenant))->toContain('inventory.view');
    expect($checker->codesFor($user, $tenant))->not->toContain('team.manage');
    expect($denied->code)->toBe('team.manage');
});

it('denies employees without a position', function () {
    $tenant = Tenant::factory()->chef()->create();
    Rule::factory()->create(['code' => 'inventory.view']);

    $user = User::factory()->create(['active_tenant_id' => $tenant->id]);
    TenantMembership::factory()->employee()->create([
        'tenant_id' => $tenant->id,
        'user_id' => $user->id,
        'position_id' => null,
    ]);

    expect(app(RuleChecker::class)->allows($user, 'inventory.view', $tenant))->toBeFalse();
});
