<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Usage: Route::middleware('role:admin') / 'role:vendor' / 'role:rider,admin' */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();

        abort_unless($user && in_array($user->role, $roles, true) && $user->is_active, 403);

        return $next($request);
    }
}
