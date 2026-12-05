<?php

namespace App\Providers;

use App\Models\InventoryContext;
use App\Models\Tenant;
use App\Policies\InventoryContextPolicy;
use App\Policies\TenantPolicy;
use App\Services\InventoryContextManager;
use App\Services\RuleChecker;
use App\Services\TenantManager;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TenantManager::class);
        $this->app->singleton(InventoryContextManager::class);
        $this->app->singleton(RuleChecker::class);
    }

    public function boot(): void
    {
        Gate::policy(InventoryContext::class, InventoryContextPolicy::class);
        Gate::policy(Tenant::class, TenantPolicy::class);

        Gate::define('boss', fn ($user) => $user->isBoss());

        $timezone = config('amigochef.timezone', 'Europe/Lisbon');
        config(['app.timezone' => $timezone]);
        date_default_timezone_set($timezone);
        Carbon::setLocale(config('amigochef.locale', 'pt_PT'));

        View::composer('layouts.app', function ($view): void {
            if (! auth()->check()) {
                return;
            }

            /** @var TenantManager $tenants */
            $tenants = app(TenantManager::class);
            /** @var InventoryContextManager $manager */
            $manager = app(InventoryContextManager::class);
            /** @var RuleChecker $rules */
            $rules = app(RuleChecker::class);

            $user = auth()->user();
            $activeTenant = $tenants->active();

            $navigationItems = collect(config('amigochef.navigation', []))
                ->filter(function (array $item) use ($user, $activeTenant, $rules): bool {
                    $audience = $item['audience'] ?? 'all';

                    return match ($audience) {
                        'boss' => $user->isBoss(),
                        'owner' => $user->isBoss() || ($activeTenant && $user->isOwnerOf($activeTenant)),
                        'member' => $user->isBoss() || ($activeTenant && $user->isMemberOf($activeTenant)),
                        'rule' => isset($item['rule']) && $rules->allows($user, $item['rule'], $activeTenant),
                        default => true,
                    };
                })
                ->values()
                ->all();

            $view->with([
                'activeTenant' => $activeTenant,
                'availableTenants' => $tenants->available($user),
                'activeInventoryContext' => $manager->active(),
                'availableInventoryContexts' => $manager->available(),
                'navigationItems' => $navigationItems,
            ]);
        });
    }
}
