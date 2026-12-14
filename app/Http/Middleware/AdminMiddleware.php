<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $user = Auth::user();
        
        // If user is admin, allow access
        if ($user->role === 'admin') {
            return $next($request);
        }
        
        // Redirect non-admins to their own dashboard
        return match($user->role) {
            'employee' => redirect()->route('employee.dashboard'),
            default => redirect()->route('dashboard'),
        };
    }
}