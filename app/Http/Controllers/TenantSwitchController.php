<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Services\InventoryContextManager;
use App\Services\TenantManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TenantSwitchController extends Controller
{
    public function __invoke(
        Request $request,
        Tenant $tenant,
        TenantManager $tenants,
        InventoryContextManager $contexts
    ): RedirectResponse {
        $tenants->switchTo($tenant, $request->user());
        session()->forget(InventoryContextManager::SESSION_KEY);
        $contexts->ensureActiveContext($request->user());

        return back();
    }
}
