<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user() || $request->user()->role !== $role) {
            if ($request->user()) {
                // Redirect ke dashboard yang sesuai role mereka
                return redirect()->route(
                    $request->user()->isAdmin() ? 'admin.dashboard' : 'user.dashboard'
                );
            }
            return redirect()->route('login');
        }

        return $next($request);
    }
}
