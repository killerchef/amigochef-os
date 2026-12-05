<?php

namespace Database\Factories;

use App\Enums\MembershipRole;
use App\Models\Tenant;
use App\Models\TenantMembership;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TenantMembership>
 */
class TenantMembershipFactory extends Factory
{
    protected $model = TenantMembership::class;

    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'user_id' => User::factory(),
            'role' => MembershipRole::Employee,
            'position_id' => null,
            'is_active' => true,
        ];
    }

    public function owner(): static
    {
        return $this->state(fn () => [
            'role' => MembershipRole::Owner,
            'position_id' => null,
        ]);
    }

    public function employee(): static
    {
        return $this->state(fn () => [
            'role' => MembershipRole::Employee,
        ]);
    }
}
