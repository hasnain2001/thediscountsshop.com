<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EmployeeMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $user = Auth::user();
        
        // If user is employee or admin, allow access
        if (in_array($user->role, ['employee', 'admin'])) {
            return $next($request);
        }
        
        // Redirect regular users to their own dashboard
        return redirect()->route('dashboard');
    }
}