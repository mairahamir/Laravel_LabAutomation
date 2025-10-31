<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // first we will check user is login or not.
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors('Please login first.');
        }

        $user = Auth::user(); //we will use auth facade

        // check role is match or not
        if ($user && $user->role === $role) {
            return $next($request);
        }

        //if role is incorrect
        return redirect()->route('login')->withErrors('You are not authorized to access this page.');
    }
}
