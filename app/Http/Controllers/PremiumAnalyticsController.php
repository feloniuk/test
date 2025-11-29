<?php

namespace App\Http\Controllers;

use App\DataTables\PremiumAnalyticListDataTable;
use App\Services\Admin\PrmiumAnalytics\View\PremiumAnalyticsService;

class PremiumAnalyticsController extends Controller
{
    protected $premiumAnalyticsService;

    public function __construct(
        PremiumAnalyticsService $premiumAnalyticsService,
    ) {
        $this->premiumAnalyticsService = $premiumAnalyticsService;
    }

    /**
     * Review List
     * @param PremiumAnalyticListDataTable $dataTable
     * @return mixed
     */
    public function index(PremiumAnalyticListDataTable $dataTable)
    {
        return $dataTable->render('admin.premium_analytics.index');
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
            return redirect()->route('premium_analytics.index');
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

        return view('admin.premium_analytics.view', $data);
    }

}
