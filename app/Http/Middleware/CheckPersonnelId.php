<?php

namespace App\Http\Middleware;

use App\Models\Personnel;
use Closure;
use Illuminate\Http\Request;

class CheckPersonnelId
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
        $personnelId = session()->get('personnelId');
        if ($personnelId)
        {
            $personnel = Personnel::where('user_id', $personnelId)->first();
            if ($personnel->profile == 1) {
                return $next($request);
            }
            return redirect()->back()->with('error', 'You don not have access');
        }
        else
        {
            return $next($request);
        }
    }
}
