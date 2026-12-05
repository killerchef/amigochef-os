<?php

namespace App\Http\Controllers\Boss;

use App\Enums\InventoryContextType;
use App\Enums\TenantType;
use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Tenant;
use App\Models\User;
use App\Services\MembershipService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(): View
    {
        $tenants = Tenant::query()
            ->with('plan')
            ->orderBy('name')
            ->get();

        return view('boss.tenants.index', compact('tenants'));
    }

    public function create(): View
    {
        return view('boss.tenants.create', [
            'plans' => Plan::query()->where('is_active', true)->orderBy('max_employees')->get(),
            'types' => TenantType::cases(),
        ]);
    }

    public function store(Request $request, MembershipService $memberships): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:tenants,slug'],
            'type' => ['required', Rule::enum(TenantType::class)],
            'plan_id' => ['nullable', 'exists:plans,id'],
            'owner_name' => ['required', 'string', 'max:255'],
            'owner_email' => ['required', 'email', 'max:255'],
            'owner_password' => ['required', 'string', 'min:8'],
        ]);

        $type = TenantType::from($data['type']);

        $tenant = Tenant::query()->create([
            'name' => $data['name'],
            'slug' => $data['slug'] ?: Str::slug($data['name']),
            'type' => $type,
            'plan_id' => $type === TenantType::Chef ? ($data['plan_id'] ?? null) : null,
            'is_active' => true,
        ]);

        $owner = User::query()->updateOrCreate(
            ['email' => $data['owner_email']],
            [
                'name' => $data['owner_name'],
                'password' => $data['owner_password'],
                'email_verified_at' => now(),
            ]
        );

        $memberships->addOwner($tenant, $owner);

        $tenant->inventoryContexts()->create([
            'name' => $tenant->name.' — Geral',
            'slug' => 'geral',
            'type' => InventoryContextType::Business,
            'description' => 'Inventário geral de '.$tenant->name,
            'is_active' => true,
            'is_default' => true,
        ]);

        return redirect()
            ->route('boss.tenants.index')
            ->with('status', 'Tenant criado.');
    }
}
