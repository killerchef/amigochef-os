<?php

namespace App\Http\Controllers;

use App\Models\InventoryContext;
use App\Services\InventoryContextManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InventoryContextController extends Controller
{
    public function switch(Request $request, InventoryContext $inventoryContext, InventoryContextManager $manager): RedirectResponse
    {
        $this->authorize('switch', $inventoryContext);

        $manager->switchTo($inventoryContext, $request->user());

        return back()->with('status', 'Contexto de inventário atualizado: '.$inventoryContext->name);
    }
}
