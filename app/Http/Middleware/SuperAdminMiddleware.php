<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SuperAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
//        return $next($request);
        // Check if the user is an admin (replace '1' with the admin user ID or use any other logic)
        if ($request->user()->id === 1) {
            return $next($request);
        }

        // If the user is not an admin, you can redirect them or return a response with an error message
        return redirect('/')->with('error', 'You are not authorized to access this page.');

    }
}
