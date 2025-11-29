<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Common\DashboardRequest;
use App\Models\PlanTransaction;
use App\Services\Reports\VendorDashboardReportService;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class DashboardController extends Controller
{

    private $reportService;

    public function __construct(VendorDashboardReportService $reportService)
    {
        $this->reportService = $reportService;
    }


    /**
     * Display a listing of the Over All Information on Vendor Dashboard.
     *
     * @return Dashboard page view
     */
    public function index()
    {
        $roleId = auth()->user()->roleUser->role_id;
        $vendor = auth()->user()->vendors->first();
        $vendor_plan = $vendor->plan;
        $vendor_id_verified = $vendor->id_verified;
        $vendor_phone_verified = $vendor->phone_verified;
        $vendor_address_verified = $vendor->address_verified;
        $vendor_certifikate_l = $vendor->certifikate_l;
        $vendor_property_tax_receipt = $vendor->property_tax_receipt;
        $vendor_irs_ein = $vendor->irs_ein;

        if ($roleId != 1)
        {
            if($vendor_id_verified != 1 || $vendor_phone_verified != 1 || $vendor_address_verified != 1 ||
                $vendor_certifikate_l != 1 || $vendor_property_tax_receipt != 1 || $vendor_irs_ein != 1 ) {
                Session::flash('fail', 'We require additional information for documents that have been rejected.');
            }

            if($vendor->billing_paid !== $vendor_plan->cost){

                $vendor_date_register = $vendor->created_at;
                $carbon_date = Carbon::parse($vendor_date_register);
                $currentDate = \Carbon\Carbon::now();
                $trialPeriodEnd = $carbon_date->copy()->addDays(13);
                $daysLeft = $currentDate->diffInDays($trialPeriodEnd);
                $plan_transaction = PlanTransaction::where('vendor_id',$vendor->id )
                    ->where('trial_period', '>',  date('Y-m-d H:i:s'))->first();
                if($daysLeft >= 0 && (!isset($plan_transaction) || $plan_transaction->payment_status == 'Unpaid')){
                    Session::flash('fail', 'You are using a trial period that will end in ' . $daysLeft . ' days' );
                }
//                else {
//                    Session::flash('fail', 'Trial period expired' );
//                }

            }
        }


        return view('vendor.dashboard', $this->reportService
            ->thisMonthOrdersCount()
            ->thisMonthSalesCount()
            ->newProductsCount()
            ->newRefundsCount()
            ->orderStatusWithCount()
            ->salesOfTheMonth()
            ->thisMonthOrdersCompare()
            ->thisMonthSalesCompare()
            ->thisMonthReviews()
            ->thisMonthReviewCompare()
            ->newProductsCountCompare()
            ->newRefundsCountCompare()
            ->walletBalances()
            ->topSoldBrands()
            ->listingProductsCount()
            ->getArray());
    }

    /**
     * Get the most ordered products
     * @param DashboardRequest $request
     * @return mixed
     */
    public function mostSoldProducts(DashboardRequest $request)
    {
        return $this->response($this->reportService->mostSoldProducts()->get());
    }


    /**
     * Get the most ordered products
     * @param DashboardRequest $request
     * @return mixed
     */
    public function mostActiveUsers(DashboardRequest $request)
    {
        return $this->reportService->mostActiveUsers()->getResponse();
    }


    /**
     * Get vendor status
     * @param DashboardRequest $request
     * @return mixed
     */
    public function vendorStats(DashboardRequest $request)
    {
        return $this->reportService->vendorStats()->getResponse();
    }


    /**
     * Get product details
     * @param DashboardRequest $request
     * @return Response
     */
    public function getProductData(DashboardRequest $request)
    {
        return $this->reportService->productDetails($request->uid)->getResponse();
    }


    /**
     * Get user details
     * @param DashboardRequest $request
     * @return Response
     */
    public function getUserData(DashboardRequest $request)
    {
        return $this->reportService->userDetails($request->uid)->getResponse();
    }


    /**
     * Get user details
     * @param DashboardRequest $request
     * @return Response
     */
    public function salesOfTheMonth(DashboardRequest $request)
    {
        return $this->reportService->salesOfTheMonth()->getResponse();
    }
}
