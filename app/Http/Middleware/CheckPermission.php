<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPermission
{
    /**
     * Handle an incoming request.
     * Usage: ->middleware('perm:can_accept_withdrawals')
     */
    public function handle(Request $request, Closure $next, $permission = null)
    {
        $admin = auth('admin')->user();

        if (! $admin) {
            abort(401, 'Not authenticated as admin.');
        }

        if (! $permission) {
            return $next($request);
        }

        $has = $admin->permissions()->where('slug', $permission)->exists();

        if (! $has) {
            abort(403, 'You do not have the required permission.');
        }

        return $next($request);
    }
}
