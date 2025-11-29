<?php

namespace App\Http\Middleware\Api;

use Closure;

/**
 * Check user has the permission to see the records or not
 */
class CheckPermission
{
    /**
     *  Handle an incoming request.
     * @param Request $request
     * @param  Closure $next
     * @param string $permissions
     * @return json $data
     */
    public function handle($request, Closure $next)
    {
        if (!hasPermission()) {
            $data['status']  = ['code' => 403, 'text' => __('Forbidden')];
            $data['message'] = __('You do not have permission to access these records.');
            return response()->json(['response' => $data]);
        }
        return $next($request);
    }
}
