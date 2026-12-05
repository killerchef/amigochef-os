<?php

use App\Models\InventoryContext;
use App\Models\Tenant;
use App\Services\InventoryContextManager;
use App\Services\RuleChecker;
use App\Services\TenantManager;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

if (! function_exists('inventory_context')) {
    function inventory_context(): ?InventoryContext
    {
        return app(InventoryContextManager::class)->active();
    }
}

if (! function_exists('inventory_context_id')) {
    function inventory_context_id(): ?int
    {
        return app(InventoryContextManager::class)->activeId();
    }
}

if (! function_exists('current_tenant')) {
    function current_tenant(): ?Tenant
    {
        return app(TenantManager::class)->active();
    }
}

if (! function_exists('current_tenant_id')) {
    function current_tenant_id(): ?int
    {
        return app(TenantManager::class)->activeId();
    }
}

if (! function_exists('user_can_rule')) {
    function user_can_rule(string $ruleCode): bool
    {
        $user = auth()->user();

        if ($user === null) {
            return false;
        }

        return app(RuleChecker::class)->allows($user, $ruleCode);
    }
}

if (! function_exists('amigochef_date')) {
    function amigochef_date(?CarbonInterface $date = null): string
    {
        $date ??= Carbon::now(config('amigochef.timezone'));

        return $date->timezone(config('amigochef.timezone'))
            ->format(config('amigochef.date_format'));
    }
}

if (! function_exists('amigochef_money')) {
    function amigochef_money(float|int|string $amount): string
    {
        $formatted = number_format((float) $amount, 2, ',', ' ');

        return $formatted.' '.config('amigochef.currency_symbol');
    }
}
