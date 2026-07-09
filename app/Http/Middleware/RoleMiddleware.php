<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Restrict access to a route based on which Laravel auth guard is logged in.
     * Usage in routes: ->middleware('role:admin') or ->middleware('role:teacher,admin')
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        foreach ($roles as $role) {
            if (auth($role)->check()) {
                // Mark which guard is active for this request, used by views/controllers.
                $request->attributes->set('active_guard', $role);
                return $next($request);
            }
        }

        return redirect()->route('login')
            ->with('error', 'You are not authorized to access this page.');
    }
}
