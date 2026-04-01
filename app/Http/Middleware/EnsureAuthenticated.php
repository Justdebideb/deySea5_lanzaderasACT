<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * EnsureAuthenticated Middleware
 *
 * Protects all CRUD web routes. Redirects unauthenticated users
 * to the login page. For API routes, returns a 401 JSON response.
 */
class EnsureAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('login')
                ->with('error', 'You must be logged in to perform this action.');
        }

        return $next($request);
    }
}
