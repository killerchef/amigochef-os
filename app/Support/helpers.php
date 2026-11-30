<?php

use App\Models\InventoryContext;
use App\Services\InventoryContextManager;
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
