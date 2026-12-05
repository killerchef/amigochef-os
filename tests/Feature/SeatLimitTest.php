<?php

use App\Models\Plan;
use App\Models\Tenant;
use App\Models\User;
use App\Services\MembershipService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

it('enforces plan employee seat limits for chef tenants', function () {
    $plan = Plan::factory()->create(['max_employees' => 1]);
    $tenant = Tenant::factory()->chef($plan)->create(['plan_id' => $plan->id]);
    $service = app(MembershipService::class);

    $first = User::factory()->create();
    $second = User::factory()->create();

    $service->addEmployee($tenant, $first);

    expect(fn () => $service->addEmployee($tenant, $second))
        ->toThrow(ValidationException::class);
});

it('enforces supplier employee seat max of two', function () {
    $tenant = Tenant::factory()->supplier()->create();
    $service = app(MembershipService::class);

    $service->addEmployee($tenant, User::factory()->create());
    $service->addEmployee($tenant, User::factory()->create());

    expect($tenant->employeeSeatLimit())->toBe(2);
    expect(fn () => $service->addEmployee($tenant, User::factory()->create()))
        ->toThrow(ValidationException::class);
});
