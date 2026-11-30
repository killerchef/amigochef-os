<?php

namespace App\Http\Middleware;

use App\Models\InventoryContext;
use App\Services\InventoryContextManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInventoryContext
{
    public function __construct(
        protected InventoryContextManager $contexts
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && InventoryContext::query()->active()->exists()) {
            $this->contexts->ensureActiveContext($request->user());
        }

        return $next($request);
    }
}
