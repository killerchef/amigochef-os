<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\TenantMembership;
use App\Services\MembershipService;
use App\Services\TenantManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(TenantManager $tenants): View
    {
        $tenant = $tenants->active();
        abort_if($tenant === null, 404);

        $this->authorize('manageTeam', $tenant);

        return view('team.index', [
            'tenant' => $tenant->load('plan'),
            'memberships' => $tenant->memberships()->with(['user', 'position'])->orderBy('role')->get(),
            'positions' => Position::query()->active()->orderBy('name')->get(),
            'seatLimit' => $tenant->employeeSeatLimit(),
            'seatsUsed' => $tenant->activeEmployeeCount(),
        ]);
    }

    public function store(Request $request, TenantManager $tenants, MembershipService $memberships): RedirectResponse
    {
        $tenant = $tenants->active();
        abort_if($tenant === null, 404);
        $this->authorize('manageTeam', $tenant);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
            'position_id' => ['nullable', 'exists:positions,id'],
        ]);

        $memberships->createEmployeeUser($tenant, $data);

        return back()->with('status', 'Colaborador adicionado.');
    }

    public function updatePosition(
        Request $request,
        TenantMembership $membership,
        TenantManager $tenants,
        MembershipService $memberships
    ): RedirectResponse {
        $tenant = $tenants->active();
        abort_if($tenant === null || (int) $membership->tenant_id !== (int) $tenant->id, 404);
        $this->authorize('manageTeam', $tenant);

        $data = $request->validate([
            'position_id' => ['nullable', 'exists:positions,id'],
        ]);

        $position = isset($data['position_id'])
            ? Position::query()->find($data['position_id'])
            : null;

        $memberships->assignPosition($membership, $position);

        return back()->with('status', 'Posição atualizada.');
    }
}
