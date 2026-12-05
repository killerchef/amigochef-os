<?php

namespace App\Http\Middleware;

use App\Services\InventoryContextManager;
use App\Services\TenantManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInventoryContext
{
    public function __construct(
        protected InventoryContextManager $contexts,
        protected TenantManager $tenants
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && $this->tenants->activeId() !== null) {
            $this->contexts->ensureActiveContext($request->user());
        }

        return $next($request);
    }
}
