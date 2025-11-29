<?php

namespace App\DataTables;

use App\DataTables\DataTable;
use App\Models\OrderDetail;
use App\Services\Reports\ReportHelperTrait;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Review;

class PremiumAnalyticListDataTable extends DataTable
{
    use ReportHelperTrait;
    /*
   * DataTable Ajax
   *
   * @return \Yajra\DataTables\DataTableAbstract|\Yajra\DataTables\DataTables
   */
    public function ajax()
    {
        $vendors = $this->query();
        return datatables()
            ->of($vendors)
            ->editColumn('image', function ($vendors) {
                return '<img src="' . optional($vendors->product)->getFeaturedImage('small') . '" alt="' . __('image') . '" width="50" height="50">';
            })
            ->editColumn('vendor_name', function ($vendors) {

                $strVendorName = '<div style="text-align: center;">'
                    . ($vendors->vendor)->name
                    . '</div>';
                return $strVendorName;
            })
            ->editColumn('shop_country', function ($vendors) {
                $vendorCountry = '';
                if ($vendors->vendor) {
                    $shop = $vendors->vendor->shop;
                    if ($shop) {
                        $vendorCountry = $shop->country;
                    }
                }
                $strVendorCountry = '<div style="text-align: center;">'
                    . $vendorCountry . ' ' . '<img style="padding-left: 10px;" src="' . url("datta-able/fonts/flag/flags/4x3/". getSVGFlag($vendorCountry) .".svg") . '" alt="' . __('image') . '" width="35" height="15">'
                    . '</div>';
                return $strVendorCountry;
            })
            ->editColumn('product_name', function ($vendors) {
                return  wrapIt(optional($vendors->product)->name, 10, ['columns' => 3]);
            })
            ->editColumn('price', function ($vendors) {

                $strPrice = '<div style="text-align: center;">'
                    . number_format($vendors->price, 0, '', '') . ' ' . '$'
                    . '</div>';

                return  $strPrice; // Remove values after the dot
            })
            ->editColumn('quantity', function ($vendors) {

                $strQuantity = '<div style="text-align: center;">'
                    . number_format($vendors->quantity, 0, '', '')
                    . '</div>';

                return $strQuantity; //
            })
            ->editColumn('rating', function ($vendors) {
                $productRating = '';
                if ($vendors->product) {
                    $productRating = Review::where('product_id', $vendors->product->id)
                        ->avg('rating');
                }

                $ratingStars = '';
                for ($i = 0; $i < 5; $i++) {
                    $fillColor = $i < $productRating ? '#F37012' : '#C4C4C4';
                    $ratingStars .= '<span>
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="20" viewBox="0 0 22 20" fill="none">
                <path d="M10.8476 0L13.283 7.49548H21.1642L14.7882 12.1279L17.2236 19.6234L10.8476 14.991L4.47153 19.6234L6.90696 12.1279L0.530918 7.49548H8.41214L10.8476 0Z" fill="' . $fillColor . '" />
            </svg>
        </span>';
                }

                $strRating = '<div class="d-flex align-items-center">'
                    . $ratingStars
                    . '</div>';

                return $strRating;
            })
            ->editColumn('sale_price', function ($vendors) {
                $price = $vendors->price;
                $quantity = $vendors->quantity;
                $salePrice = $price * $quantity;

                $strSalePrice = '<div style="text-align: center;">'
                    . number_format($salePrice, 0, '', '') . ' ' . '$'
                    . '</div>';
                return $strSalePrice; // Remove values after the dot
            })
            ->addColumn('action', function ($vendors) {
                $strView = '<div style="text-align: center;">'
                . '<a title="' . __('Show') . '" href="' . route('premium_analytics.view', ['id' => optional($vendors->product)->code]) . '" class="btn btn-xs btn-outline-dark"><i class="feather icon-eye"></i></a>&nbsp;'
                    . '</div>';

                return $strView;
            })
            ->rawColumns(['id', 'parent_id', 'product_name', 'vendor_name', 'shop_country','price', 'quantity', 'sale_price', 'image', 'rating', 'action'])
            ->make(true);
    }

    /*
    * DataTable Query
    *
    * @return mixed
    */
    public function query()
    {
        $range = $this->getDay($this->offsetDate());
        $currentMonth = $this->getMonth($this->offsetDate());

        $vendors = OrderDetail::select('order_details.id', 'order_details.vendor_id', 'order_details.product_id', 'order_details.price',
            DB::raw('SUM(order_details.quantity) as quantity'))
            ->join('products', 'order_details.product_id', '=', 'products.id')
            ->join('vendors', 'order_details.vendor_id', '=', 'vendors.id')
            ->leftJoin('shops', 'order_details.shop_id', '=', 'shops.id')
            ->with(['product:id,name,code', 'vendor:id,name'])
            ->whereHas('vendor')
            ->whereHas('product')
            ->where('order_details.created_at', '>=', $this->offsetDate('-' . (60 + $range - 1))) // Adjust the date range as needed
            ->where('order_details.created_at', '<', $this->tomorrow())
            ->groupBy('products.id', 'vendors.id')
            ->orderByDesc('quantity')
            ->orderByDesc(DB::raw('(SELECT AVG(rating) FROM reviews WHERE reviews.product_id = products.id)'))
            ->limit(100);

        $vendors->get()
            ->map(function ($sale) use ($currentMonth) {
                $month = $this->getMonth($sale->created_at);
                if ($currentMonth < 3 && $month > 10) {
                    $month -= 12;
                }

                $sale->month = $month;
                $sale->day = $this->getDay($sale->created_at);
            });

        return $this->applyScopes($vendors);
    }

    /*
    * DataTable HTML
    *
    * @return \Yajra\DataTables\Html\Builder
    */
    public function html()
    {
        return $this->builder()
            ->addColumn(['data' => 'id', 'name' => 'id', 'title' => __('Id'), 'visible' => false])
            ->addColumn(['data' => 'image', 'name' => 'image', 'title' => __(''), 'width' => '5%', 'orderable' => false, 'searchable' => false])
            ->addColumn(['data' => 'product_name', 'name' => 'product.name', 'title' => __('Product'), 'orderable' => false])
            ->addColumn(['data' => 'price', 'name' => 'price', 'title' => __('Price'), 'orderable' => false])
            ->addColumn(['data' => 'vendor_name', 'name' => 'vendor.name', 'title' => __('Shop Name'), 'orderable' => false])
            ->addColumn(['data' => 'shop_country', 'name' => 'shops.country', 'title' => __('Shop Country'), 'searchable' => false, 'orderable' => false])
            ->addColumn(['data' => 'quantity', 'name' => 'quantity', 'title' => __('Total Sales'), 'orderable' => false])
            ->addColumn(['data' => 'rating', 'name' => 'rating', 'title' => __('Rating Product'), 'orderable' => false, 'searchable' => false])
            ->addColumn(['data' => 'sale_price', 'name' => 'sale_price', 'title' => __('Total Sales Price'), 'searchable' => false, 'orderable' => false])
            ->addColumn(['data'=> 'action', 'name' => 'action', 'title' => __('Action'), 'width' => '12%',
                'orderable' => false, 'searchable' => false])
            ->parameters([
                'lengthMenu' => [[10], [10]], // Set the length menu options
                'pageLength' =>  10,
                'language'   => ['url' => url('/resources/lang/' . config('app.locale') . '.json')],
                'order'      => [0, 'DESC'],
            ]);
    }
}
