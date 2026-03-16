<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Handle an incoming request.
     * Protects all admin routes — redirects to login if session is missing.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->get('admin_logged_in')) {
            // AJAX request → return JSON error
            if ($request->expectsJson()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Session expired. Please login again.',
                    'redirect' => route('login'),
                ], 401);
            }

            // Normal request → redirect to login
            return redirect()->route('login')->with('error', 'Please login to continue.');
        }

        return $next($request);
    }
}
