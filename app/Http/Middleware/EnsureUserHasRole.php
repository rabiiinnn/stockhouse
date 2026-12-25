<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user && $user->hasRole(UserRole::Admin)) {
            return $next($request);
        }

        $allowedRoles = collect($roles)->map(fn (string $role) => UserRole::tryFrom($role))->filter()->all();

        abort_unless($user && $user->hasRole(...$allowedRoles), 403);

        return $next($request);
    }
}
