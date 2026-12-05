<?php

namespace App\Services;

use App\Enums\MembershipRole;
use App\Models\Position;
use App\Models\Tenant;
use App\Models\TenantMembership;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class MembershipService
{
    public function addOwner(Tenant $tenant, User $user): TenantMembership
    {
        return TenantMembership::query()->updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'user_id' => $user->id,
            ],
            [
                'role' => MembershipRole::Owner,
                'position_id' => null,
                'is_active' => true,
            ]
        );
    }

    public function addEmployee(
        Tenant $tenant,
        User $user,
        ?Position $position = null,
        bool $activate = true
    ): TenantMembership {
        $existing = TenantMembership::query()
            ->where('tenant_id', $tenant->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing === null || ($existing->isEmployee() && ! $existing->is_active && $activate)) {
            $this->assertEmployeeSeatAvailable($tenant, $existing);
        }

        return TenantMembership::query()->updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'user_id' => $user->id,
            ],
            [
                'role' => MembershipRole::Employee,
                'position_id' => $position?->id,
                'is_active' => $activate,
            ]
        );
    }

    /**
     * @param  array{name: string, email: string, password: string, position_id?: int|null}  $data
     */
    public function createEmployeeUser(Tenant $tenant, array $data): TenantMembership
    {
        return DB::transaction(function () use ($tenant, $data) {
            $this->assertEmployeeSeatAvailable($tenant);

            $user = User::query()->updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make($data['password']),
                    'email_verified_at' => now(),
                ]
            );

            $position = isset($data['position_id'])
                ? Position::query()->active()->find($data['position_id'])
                : null;

            return $this->addEmployee($tenant, $user, $position);
        });
    }

    public function assignPosition(TenantMembership $membership, ?Position $position): TenantMembership
    {
        if ($membership->isOwner()) {
            throw ValidationException::withMessages([
                'position_id' => 'O proprietário não usa posição; tem acesso total ao tenant.',
            ]);
        }

        if ($position !== null && ! $position->is_active) {
            throw ValidationException::withMessages([
                'position_id' => 'Esta posição está inativa.',
            ]);
        }

        $membership->forceFill([
            'position_id' => $position?->id,
        ])->save();

        return $membership->refresh();
    }

    public function assertEmployeeSeatAvailable(Tenant $tenant, ?TenantMembership $existing = null): void
    {
        if ($existing !== null && $existing->isEmployee() && $existing->is_active) {
            return;
        }

        if ($tenant->remainingEmployeeSeats() > 0) {
            return;
        }

        $limit = $tenant->employeeSeatLimit();

        throw ValidationException::withMessages([
            'seats' => $tenant->isSupplier()
                ? "Limite de {$limit} colaboradores do fornecedor atingido."
                : "Limite de {$limit} colaboradores do plano atingido.",
        ]);
    }
}
