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

        $allowedRoles = collect($roles)
            ->flatMap(fn ($role) => explode(',', $role))
            ->map(fn ($role) => trim($role))
            ->filter()
            ->values()
            ->all();

        if (! in_array($userRole, $allowedRoles, true)) {
            // Redirect unauthorized user to their own portal with clear feedback
            return match ($userRole) {
                'admin' => redirect()->route('admin.dashboard')->with('error', 'Unauthorized access to the requested section.'),
                'security' => redirect()->route('security.terminal')->with('error', 'Unauthorized access to the requested section.'),
                'staff' => redirect()->route('admin.helpdesk')->with('error', 'Unauthorized access to the requested section.'),
                default => redirect()->route('resident.dashboard')->with('error', 'Unauthorized access to the requested section.'),
            };
        }

        return $next($request);
    }
}
