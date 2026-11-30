<?php

namespace App\Providers;

use App\Models\InventoryContext;
use App\Policies\InventoryContextPolicy;
use App\Services\InventoryContextManager;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(InventoryContextManager::class);
    }

    public function boot(): void
    {
        Gate::policy(InventoryContext::class, InventoryContextPolicy::class);

        $timezone = config('amigochef.timezone', 'Europe/Lisbon');
        config(['app.timezone' => $timezone]);
        date_default_timezone_set($timezone);
        Carbon::setLocale(config('amigochef.locale', 'pt_PT'));

        View::composer('layouts.app', function ($view): void {
            if (! auth()->check()) {
                return;
            }

            /** @var InventoryContextManager $manager */
            $manager = app(InventoryContextManager::class);

            $view->with([
                'activeInventoryContext' => $manager->active(),
                'availableInventoryContexts' => $manager->available(),
                'navigationItems' => config('amigochef.navigation', []),
            ]);
        });
    }
}
