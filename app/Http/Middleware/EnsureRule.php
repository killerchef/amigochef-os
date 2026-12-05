<?php

namespace App\Http\Middleware;

use App\Services\RuleChecker;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRule
{
    public function __construct(
        protected RuleChecker $rules
    ) {}

    public function handle(Request $request, Closure $next, string $ruleCode): Response
    {
        $user = $request->user();

        if ($user === null || ! $this->rules->allows($user, $ruleCode)) {
            abort(403, 'Sem permissão para esta regra.');
        }

        return $next($request);
    }
}
