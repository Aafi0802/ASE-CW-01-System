<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401);
        }

        $userRoleSlug = $user->role?->slug;

        if (! $userRoleSlug || (count($roles) > 0 && ! in_array($userRoleSlug, $roles, true))) {
            abort(403);
        }

        return $next($request);
    }
}
