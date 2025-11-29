<?php

namespace App\Http\Middleware;

use App\Models\Personnel;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PermissionTransactionsPersonnel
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
            if ($personnel->transactions == 1) {
                return $next($request);
            }
            Session::flash('fail', 'You don not have access');
            return redirect()->back();
        }
        else
        {
            return $next($request);
        }
    }
}
