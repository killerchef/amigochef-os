<?php

namespace App\Http\Middleware;

use App\Services\TenantManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwner
{
    public function __construct(
        protected TenantManager $tenants
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $tenant = $this->tenants->active();

        if ($user === null) {
            abort(403);
        }

        if ($user->isBoss()) {
            return $next($request);
        }

        if ($tenant === null || ! $user->isOwnerOf($tenant)) {
            abort(403, 'Acesso reservado ao proprietário do tenant.');
        }

        return $next($request);
    }
}
