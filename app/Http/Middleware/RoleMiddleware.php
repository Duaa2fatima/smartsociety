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
        if (! $request->user()) {
            return redirect()->route('login')->with('error', 'Please log in to access this portal.');
        }

        $userRole = $request->user()->role;

        if (! in_array($userRole, $roles, true)) {
            // Redirect user to their own portal rather than showing a raw error
            return match ($userRole) {
                'admin' => redirect()->route('admin.dashboard'),
                'security' => redirect()->route('security.terminal'),
                'staff' => redirect()->route('admin.helpdesk'),
                default => redirect()->route('resident.dashboard'),
            };
        }

        return $next($request);
    }
}
