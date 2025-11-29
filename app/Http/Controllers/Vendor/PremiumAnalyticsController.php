<?php

namespace App\Http\Controllers\Vendor;

use App\DataTables\VendorPremiumAnalyticListDataTable;
use App\Http\Controllers\Controller;
use App\Services\Vendor\PremiumAnalytics\View\PremiumAnalyticsService;


class PremiumAnalyticsController extends Controller
{
    protected $premiumAnalyticsService;

    public function __construct(PremiumAnalyticsService $premiumAnalyticsService) {
        $this->premiumAnalyticsService = $premiumAnalyticsService;
    }

    /**
     * Review List
     * @param VendorPremiumAnalyticListDataTable $dataTable
     * @return mixed
     */
    public function index(VendorPremiumAnalyticListDataTable $dataTable)
    {
        return $dataTable->render('vendor.premium_analytics.index');
    }

    /**
     * View Product Premium Analytics
     * @param $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse
     */
    public function view($id)
    {
        $premium_analytics = $this->premiumAnalyticsService->getAnalytics($id);
        $productRating = $this->premiumAnalyticsService->getProductRating($premium_analytics);
        $salePrice = $this->premiumAnalyticsService->getSalePrice($premium_analytics);
        $countRefund = $this->premiumAnalyticsService->getCountRefund($premium_analytics);
        $countriesSold = $this->premiumAnalyticsService->getCountriesSold($premium_analytics);
        $countCancelled = $this->premiumAnalyticsService->getCountCancelled($premium_analytics);
        $productQuantity = $this->premiumAnalyticsService->getProductCartQuantity($premium_analytics);
        $clickedProductsCount = $this->premiumAnalyticsService->getCountVisitProduct($premium_analytics);
        $viewedProductsCount = $this->premiumAnalyticsService->getCountViewedProduct($premium_analytics);
        $socialNetworkVisits = $this->premiumAnalyticsService->getSocialNetworks($premium_analytics);

        if (!$premium_analytics) {
            $response = $this->messageArray(__('Premium Analytics does not exist.'), 'fail');
            $this->setSessionValue($response);
            return redirect()->route('vendor.premium_analytics.index');
        }

        $data['premium_analytics'] = $premium_analytics;
        $data['productRating'] = $productRating;
        $data['salePrice'] = $salePrice;
        $data['countRefund'] = $countRefund;
        $data['countriesSold'] = $countriesSold;
        $data['countCancelled'] = $countCancelled;
        $data['productQuantity'] = $productQuantity;
        $data['clickedProductsCount'] = $clickedProductsCount;
        $data['viewedProductsCount'] = $viewedProductsCount;
        $data['socialNetworkVisits'] = $socialNetworkVisits;

        return view('vendor.premium_analytics.view', $data);
    }

    public function pdf(VendorPremiumAnalyticListDataTable $dataTable)
    {
        $query = $dataTable->query();

        $data['premium_analytics'] = $query->get();

        return printPDF(
            $data,
            'premium_analytics_lists' . time() . '.pdf',
            'vendor.premium_analytics.list_pdf',
            view('vendor.premium_analytics.list_pdf', $data),
            'pdf'
        );
    }
//
//    /**
//     * Review list csv
//     * @return html static page
//     */
//    public function csv(PremiumAnalyticListDataTable $dataTable)
//    {
//        $query = $dataTable->query();
//        $data['premium_analytics'] = $query->get();
//
//        return Excel::download(new PremiumAnalyticsListExport($data['premium_analytics']), 'premium_analytics_lists' . time() . '.csv');
//    }

}
