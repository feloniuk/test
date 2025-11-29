<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UserRoutePermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, Closure $next)
    {
        $role = auth()->user()->role()->slug ;

            if ($role == 'customer' || $role == 'super-admin') {
                return $next($request);
            }
            return redirect()->back()->with('error', 'You don not have access');
        }

}
