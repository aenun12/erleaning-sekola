<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureRole
{
    /**
     * Handle an incoming request.
     * Usage: ->middleware('role:Administrator')
     */
    public function handle(Request $request, Closure $next, string $roleName)
    {
        $user = $request->user();
        if (! $user) {
            abort(403);
        }

        // safe: if role relation exists
        if (! method_exists($user, 'role') || ! $user->role) {
            abort(403);
        }

        if (strtolower($user->role->nama_role) !== strtolower($roleName)) {
            abort(403);
        }

        return $next($request);
    }
}
