<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectBasedOnRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();
                
                // Check current route to prevent redirect loops
                $isAdminRoute = $request->routeIs('admin.*');
                $isUserRoute = $request->routeIs('dashboard');
                
                if ($user->role === 'admin' && !$isAdminRoute) {
                    return redirect()->route('admin.dashboard');
                } elseif ($user->role === 'user' && !$isUserRoute) {
                    return redirect()->route('dashboard');
                }
            }
        }

        return $next($request);
    }
}