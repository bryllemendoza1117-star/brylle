<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    public function handle(Request $request, Closure $next): Response
    {
        // For now, check if user is authenticated
        // In a real app, you'd check a role/permission in the users table
        if (!auth()->check()) {
            return redirect('/login');
        }

        // TODO: Add proper admin role check when you add is_admin column to users table
        // For now, we'll let only user ID 1 access admin routes
        if (auth()->id() !== 1) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
