<?php

use App\Http\Controllers\Boss\PlanController as BossPlanController;
use App\Http\Controllers\Boss\PositionController as BossPositionController;
use App\Http\Controllers\Boss\RuleController as BossRuleController;
use App\Http\Controllers\Boss\TenantController as BossTenantController;
use App\Http\Controllers\InventoryContextController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierPriceController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TenantSwitchController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/inventory-context/{inventoryContext}/switch', [InventoryContextController::class, 'switch'])
        ->name('inventory-context.switch');

    Route::post('/tenant/{tenant}/switch', TenantSwitchController::class)
        ->name('tenant.switch');

    Route::get('/team', [TeamController::class, 'index'])->name('team.index');
    Route::post('/team', [TeamController::class, 'store'])->name('team.store');
    Route::patch('/team/{membership}/position', [TeamController::class, 'updatePosition'])->name('team.position');

    Route::get('/supplier-prices', [SupplierPriceController::class, 'index'])->name('supplier-prices.index');
    Route::post('/supplier-prices', [SupplierPriceController::class, 'store'])->name('supplier-prices.store');

    Route::middleware('boss')->prefix('boss')->name('boss.')->group(function () {
        Route::get('/tenants', [BossTenantController::class, 'index'])->name('tenants.index');
        Route::get('/tenants/create', [BossTenantController::class, 'create'])->name('tenants.create');
        Route::post('/tenants', [BossTenantController::class, 'store'])->name('tenants.store');

        Route::get('/plans', [BossPlanController::class, 'index'])->name('plans.index');
        Route::post('/plans', [BossPlanController::class, 'store'])->name('plans.store');

        Route::get('/rules', [BossRuleController::class, 'index'])->name('rules.index');
        Route::post('/rules', [BossRuleController::class, 'store'])->name('rules.store');

        Route::get('/positions', [BossPositionController::class, 'index'])->name('positions.index');
        Route::post('/positions', [BossPositionController::class, 'store'])->name('positions.store');
        Route::put('/positions/{position}', [BossPositionController::class, 'update'])->name('positions.update');
    });
});

require __DIR__.'/auth.php';
