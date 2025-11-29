<?php

namespace App\Services\Admin\PrmiumAnalytics\View;

use Cart;
use Illuminate\Support\Facades\Session;
use App\Models\OrderDetail;
use App\Models\Review;
use App\Services\Reports\ReportHelperTrait;
use Illuminate\Support\Facades\DB;

class PremiumAnalyticsService
{
    use ReportHelperTrait;

    /**
     * View Product Premium Analytics
     * @param $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse
     */
    // Get the analytics for a single product for a specific date range
    public function getAnalytics($id) // $id is the product code
    {
        $range = $this->getDay($this->offsetDate());
        $currentMonth = $this->getMonth($this->offsetDate());

        $premium_analytics = OrderDetail::select('order_details.id', 'order_details.vendor_id', 'order_details.product_id', 'order_details.price',
            'order_details.order_status_id', DB::raw('SUM(order_details.quantity) as quantity'))
            ->join('products', 'order_details.product_id', '=', 'products.id')
            ->join('vendors', 'order_details.vendor_id', '=', 'vendors.id')
            ->leftJoin('shops', 'order_details.shop_id', '=', 'shops.id')
            ->with(['product:id,name,slug,code', 'vendor:id,name'])
            ->where('products.code', $id)
            ->where('order_details.created_at', '>=', $this->offsetDate('-' . (60 + $range - 1))) // Adjust the date range as needed
            ->where('order_details.created_at', '<', $this->tomorrow())
            ->first();


        $premium_analytics->get()
            ->map(function ($sale) use ($currentMonth) {
                $month = $this->getMonth($sale->created_at);
                if ($currentMonth < 3 && $month > 10) {
                    $month -= 12;
                }

                $sale->month = $month;
                $sale->day = $this->getDay($sale->created_at);
            });

        return $premium_analytics;
    }

    //Get the rating for a single product
    public function getProductRating($premium_analytics){

        $productRating = '';
        if ($premium_analytics->product) {
            $productRating = Review::where('product_id', $premium_analytics->product->id)
                ->avg('rating');
        }

        return $productRating;
    }

    //Get the sum sale for a single product
    public function getSalePrice($premium_analytics){

        $price = $premium_analytics->price;
        $quantity = $premium_analytics->quantity;
        $salePrice = $price * $quantity;

        return $salePrice;
    }

    //Get the count refund for a single product
    public function getCountRefund($premium_analytics){

        $countRefund = '';
        if ($premium_analytics->order_status_id) {
            $countRefund = OrderDetail::where('product_id', $premium_analytics->product_id)
                ->where('order_status_id', 7)
                ->count();
        }

        return $countRefund;
    }

    //Get the sales country for a single product
    public function getCountriesSold($premium_analytics){

        $countriesSold = [];
        if ($premium_analytics->order_status_id) {
            $countriesSold = OrderDetail::select('addresses.country', DB::raw('SUM(quantity) as quantity'))
                ->join('orders', 'order_details.order_id', '=', 'orders.id')
                ->join('addresses', 'orders.user_id', '=', 'addresses.user_id')
                ->where('order_details.product_id', $premium_analytics->product_id)
                ->groupBy('addresses.country')
                ->get(); // Fetch the results using 'get()' instead of 'pluck'
        }

        return $countriesSold;
    }

    //Get the count cancelled for a single product
    public function getCountCancelled($premium_analytics){

        $countCancelled = '';
        if ($premium_analytics->order_status_id) {
            $countCancelled = OrderDetail::where('product_id', $premium_analytics->product_id)
                ->where('order_status_id', 6)
                ->count();
        }

        return $countCancelled;
    }

    // Get the count of the product in all user`s carts
    public function getProductCartQuantity($premium_analytics)
    {
        $allCartData = Cart::getAllCartData();
        $productQuantity = 0;
        // Loop through all users' cart data
        foreach ($allCartData as $userCart) {
            foreach ($userCart as $userId) {
                foreach ($userId as $productId => $item) {
                    if ($productId == $premium_analytics->product_id) {
                        $productQuantity += $item['quantity'];
                    }
                }
            }
        }

        return $productQuantity;
    }

        public function getCountVisitProduct($premium_analytics){

            $clickedProductsCount = DB::table('activity_logs')
                ->where('log_name', 'PRODUCT VISIT')
                ->where('description', 'like', "%visited product: {$premium_analytics->product->slug}")
                ->count();


            return  $clickedProductsCount;
        }

    public function getCountViewedProduct($premium_analytics){

        $viewedProductsCount = DB::table('activity_logs')
            ->where('log_name', 'PRODUCT VIEWED')
            ->where('description', 'like', "%viewed product: {$premium_analytics->product->slug}")
            ->count();

        return  $viewedProductsCount;
    }

    //Get the referer social networks for a single product
    public function getSocialNetworks($premium_analytics) {
        $socialNetworks = ['facebook', 'telegram', 'instagram', 'whatsapp', 'linkedin', 'pinterest', 'tiktok', 'twitter', 'youtube'];

        $socialNetworkVisits = [];

        foreach ($socialNetworks as $network) {
            $networkVisits = DB::table('activity_logs')
                ->where('log_name', 'PRODUCT VISIT')
                ->where('properties', 'like', "%{$network}%")
                ->where('subject_type', 'App\\Models\\Product')
                ->where('subject_id', $premium_analytics->product_id)
                ->count();

            $socialNetworkVisits[$network] = $networkVisits;
        }

        return $socialNetworkVisits;
    }

}
