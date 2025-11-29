<?php

namespace App\Http\Middleware;

use App\Models\PlanTransaction;
use App\Models\Vendor;
use Closure;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class CheckVendorPayment
{
    public function handle($request, Closure $next)
    {
        $vendor = auth()->user()->vendor()->vendor;
        $plan_transaction = PlanTransaction::where('vendor_id',$vendor->id )
            ->where('trial_period', '>',  date('Y-m-d H:i:s'))->first();

        if ((!isset($plan_transaction) || $plan_transaction->payment_status == 'Unpaid') && $vendor->created_at->diffInDays(Carbon::now()) >= 13 && auth()->user()->role()->slug !== 'super-admin') {
            Session::flash('fail', 'Your trial period has ended, pay for the selected plan' );
            return redirect()->route('vendor.profile');
        }

        return $next($request);
    }
}
