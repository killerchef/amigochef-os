<?php

namespace App\Http\Controllers;

use App\Enums\TenantType;
use App\Models\SupplierTenantLink;
use App\Models\Tenant;
use App\Services\SupplierPriceService;
use App\Services\TenantManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierPriceController extends Controller
{
    public function index(TenantManager $tenants, SupplierPriceService $prices): View
    {
        $tenant = $tenants->active();
        abort_if($tenant === null, 404);

        if ($tenant->type === TenantType::Supplier) {
            abort_unless(
                request()->user()->isBoss() || request()->user()->isOwnerOf($tenant),
                403
            );

            $chefIds = SupplierTenantLink::query()
                ->active()
                ->where('supplier_tenant_id', $tenant->id)
                ->pluck('chef_tenant_id');

            return view('supplier-prices.index', [
                'mode' => 'supplier',
                'tenant' => $tenant,
                'chefs' => Tenant::query()->whereIn('id', $chefIds)->orderBy('name')->get(),
                'prices' => $tenant->supplierItemPricesAsSupplier()
                    ->with('chefTenant')
                    ->orderBy('item_label')
                    ->get(),
            ]);
        }

        abort_unless(
            request()->user()->isBoss()
                || request()->user()->isOwnerOf($tenant)
                || request()->user()->isMemberOf($tenant),
            403
        );

        return view('supplier-prices.index', [
            'mode' => 'chef',
            'tenant' => $tenant,
            'chefs' => collect(),
            'prices' => $prices->pricesForChef($tenant)->load('supplierTenant'),
        ]);
    }

    public function store(
        Request $request,
        TenantManager $tenants,
        SupplierPriceService $prices
    ): RedirectResponse {
        $tenant = $tenants->active();
        abort_if($tenant === null || $tenant->type !== TenantType::Supplier, 404);
        abort_unless($request->user()->isBoss() || $request->user()->isOwnerOf($tenant), 403);

        $data = $request->validate([
            'chef_tenant_id' => ['required', 'exists:tenants,id'],
            'item_key' => ['required', 'string', 'max:64', 'alpha_dash'],
            'item_label' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:32'],
            'price' => ['required', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'size:3'],
        ]);

        $chef = Tenant::query()->findOrFail($data['chef_tenant_id']);

        $prices->upsert(
            $tenant,
            $chef,
            $data['item_key'],
            $data['item_label'],
            $data['price'],
            $data['unit'],
            $data['currency'] ?? 'EUR',
        );

        return back()->with('status', 'Preço guardado para este chef.');
    }
}
