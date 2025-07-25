<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        
        // Check if user is authenticated and has admin role
        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized action. Admin access required.');
        }

        return $next($request);
    }
}