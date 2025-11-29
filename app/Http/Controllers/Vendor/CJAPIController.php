<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDeleteProducts;
use App\Jobs\ProcessFullProductsUpdateJob;
use App\Jobs\ProcessProductsFromCategoryJob;
use App\Jobs\StoreCategoryJobCJ;
use App\Models\Category;
use App\Models\Product;
use App\Services\Dropshipping\CjDropshippingService;
use App\Services\Dropshipping\HelperAPIService;
use App\Traits\TelegramNotificationTrait;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;


class CJAPIController extends Controller
{
    use TelegramNotificationTrait;

    private $cj_service;

    public function __construct(CjDropshippingService $cj_service)
    {
        $this->cj_service = $cj_service;
    }

    /**
     * Add Categories from CJ API to dispatch queue
     * @return void
     * @throws GuzzleException
     * @throws RequestException
     */
    public function CategoriesCJAPI()
    {
        $this->sendTelegramNotification(" 🤖 Notice 🤖 \n changes in: CJ API \n add dispatch for categories queue process start 🚀");

        $cj_categories = $this->cj_service->getCategories();
        // CJ categories should be ids between 20001 and 40000
        $category_id = 20000;
        foreach ($cj_categories['data'] as $cj_group_category){
            $category_id = $category_id + 1;

             $created_category_group = $category_id;
                 StoreCategoryJobCJ::dispatch($category_id, $cj_group_category['categoryFirstName'], $cj_group_category['categoryFirstId'], null)
                    ->onConnection('database')
                    ->onQueue('cj_categories_queue');

            if (isset($cj_group_category['categoryFirstList']) && !empty($cj_group_category['categoryFirstList'])) {

                $created_category_sub_group = null;
                foreach ( $cj_group_category['categoryFirstList'] as  $cj_sub_group_category){
                        $category_id = $category_id + 1;

                        if ($created_category_sub_group === null){
                            $created_category_sub_group = $category_id;
                            $parent_id_for_category = $created_category_sub_group;

                            StoreCategoryJobCJ::dispatch($category_id, $cj_sub_group_category['categorySecondName'], $cj_sub_group_category['categorySecondId'], $created_category_group)
                                ->onConnection('database')
                                ->onQueue('cj_categories_queue');

                        } else {
                            $parent_id_for_category = $category_id;
                            StoreCategoryJobCJ::dispatch($category_id, $cj_sub_group_category['categorySecondName'], $cj_sub_group_category['categorySecondId'], $created_category_group)
                                ->onConnection('database')
                                ->onQueue('cj_categories_queue');
                        }

                        if (isset($cj_sub_group_category['categorySecondList']) && !empty($cj_sub_group_category['categorySecondList'])) {

                                foreach ($cj_sub_group_category['categorySecondList'] as $cj_category){
                                    $category_id = $category_id + 1;
                                    StoreCategoryJobCJ::dispatch($category_id, $cj_category['categoryName'], $cj_category['categoryId'], $parent_id_for_category)
                                        ->onConnection('database')
                                        ->onQueue('cj_categories_queue');
                                }

                            }

                    }

            }

        }

        $this->sendTelegramNotification(" ✅ Notice ✅ \n changes in: CJ API \n add dispatch for categories queue process end ");

    }

    /**
     * start cj_categories_queue for add Categories from CJ API
     * @return void
     */

    public function startCJCategoryQueue(){
        $command = 'php artisan queue:work database --queue=cj_categories_queue --stop-when-empty --daemon';
        exec($command);
        $this->sendTelegramNotification(" 🤖 Notice 🤖 \n changes in: CJ API \n queue categories process start 🚀 ");

    }

    /**
     * Add product list from CJ API to queue for first saving as Draft (first loop)
     * Add Telegram notification about start and end of the process
     * @return RedirectResponse
     */

    public function getProductsCJAPI(CjDropshippingService $cj_service)
    {
//        $categories = Category::whereNotNull('external_id')->get();
        $categories = Category::where('external_data->source', 'cj')->get();


//        $this->sendTelegramNotification(" 🤖 Notice 🤖 \n changes in: CJ API \n add dispatch for products adding queue process start 🚀");

        foreach ($categories as $category) {
//            (new \App\Services\CjDropshippingService)->testSavingProducts($category);
//            $cj_service->testSavingProducts($category);
            ProcessProductsFromCategoryJob::dispatch( $category )
                ->onConnection('database')
                ->onQueue('cj_create_product_queue');
        }

//        $this->sendTelegramNotification(" ✅ Notice ✅ \n changes in: CJ API \n add dispatch for products queue process end");

        return redirect()->back()->with('success', 'Products was added to queue');
    }

    /**
     * Run start queue in daemon mode with longer time working and increased tries
     * @return RedirectResponse
     */

    public function runCreateProductsFromCJ()
    {
        // nohup php artisan queue:work --queue=cj_create_product_queue --tries=3 --timeout=3600 > storage/logs/queue.log &
        $command = 'nohup php artisan queue:work --queue=cj_create_product_queue --tries=3 --timeout=3600 > storage/logs/queue.log &';
        exec($command);
        return redirect()->back()->with('success', 'Start creating Products process in nohup');
    }

    /**
     * Handle update products after getting full information from CJ API by CJ-category-id
     * If process stuck more than 3hrs
     * Use route http://coolorca.cc.loc/vendor/products/force-run-product-update-cj
     * @return void
     * @throws GuzzleException
     * @throws RequestException
     */

    public function forceUpdateProductCJAPI()
    {
        $created_product = Product::whereJsonContains('external_data->source', 'CJ Storage')
            ->orderBy('updated_at')
//            ->where('id', 68623)
            ->first();
//        dd($created_product);
        $result = $this->cj_service->CJProductsUpdate($created_product);

        $lock_file = storage_path('command.lock');

        if (File::exists($lock_file)) {
            File::delete($lock_file);
        }

//        redirect()->route('vendor.products')->with('success', 'lock file removed' . $result . $created_product);
        dd('lock file removed', $result, $created_product);

    }

    public function testMethod()
    {
        $order_number = 'ORD-12323xcvljvnkjbc';
        $shipping_zip = '74100';
        $country_code = 'UA';
        $country_name = 'Ukraine';
        $province_for_delivery = 'Kyivska';
        $city_for_delivery = 'Irpin';
        $address_for_delivery = 'Main Street, 123, Apt 456';
        $shipping_customer_name = 'Test Test';
        $shipping_phone = '1234567890';
        $note = 'be careful with packing, please';


        $result = CjDropshippingService::createOrder([
            'order_number'  =>  $order_number,
            'shipping_zip'  =>  $shipping_zip,
            'country_code'  =>  $country_code,
            'country_name'  =>  $country_name,
            'shipping_province'  =>  $province_for_delivery,
            'shipping_city'  =>  $city_for_delivery,
            'shipping_address'  =>  $address_for_delivery,
            'shipping_customer_name'  =>  $shipping_customer_name,
            'shipping_phone'  =>  $shipping_phone,
            'note'  =>  isset($note) ? $note : '',

        ]);
        dd('stop', $result);


        $this->cj_service->testSavingProducts();
        dd('stop controller');

        \App\Models\File::where( 'id', 576 )->update( [
            'showing' => false,
        ] );

        dd('stop');

        $batchSize = 100; // Размер одной порции

        $maxId = Product::max('id'); // Max product ID
        $minId = Product::min('id'); // Min product ID

        $startId = $minId; // First ID
        $endId = $startId + $batchSize; // Last ID

        while ($startId <= $maxId) {
            $products = Product::withTrashed()
                ->where('id', '>=', intval($startId))
                ->where('id', '<', $endId)
                ->get();

            foreach ($products as $created_product) {
                HelperAPIService::forceDeleteProduct($created_product->id);
                // working on product
            }

            $startId = $endId; // first updating ID
            $endId = $startId + $batchSize; // last updating ID
        }

        $iteration = 0;

//        $products = Product::withTrashed()
////            ->whereNotNull('external_data')
////            ->whereJsonContains('external_data->product_cj_id', ['' => null], 'and', '$ne')
//            ->chunk(700, function ($products) {
//                $iteration = 0;
//                foreach ($products as $created_product) {
////                    if ($iteration < 5) {
//
//                        HelperAPIService::forceDeleteProduct($created_product->id);
//
////                    ProcessDeleteProducts::dispatch( $created_product )
////                        ->onConnection('database')
////                        ->onQueue('cj_delete_product_queue');
//
////                        $iteration++;
////                    } else {
////                        break; // Limit by 5items for test
////                    }
//
//
//                }
//            });


//        ProductController::forceDeleteBanggoodProduct($created_product->id);
        return redirect()->back()->with('success', 'Products added to Remove queue');




//        $test_string = 'Geek Smart L8 Robot Vacuum Cleaner And amazon Mop, charger amz amazon Aliexpress Home Ebay ebay.Banned From Selling On Amazon';
//        $cleared_string = removerBrandNames( $test_string );
//        dd($cleared_string);

//        $categories = Category::whereNotNull('external_id')->get();
//
//        foreach ($categories as $category) {
//            $this->cj_service->testSavingProducts($category);
////            ProcessProductsFromCategoryJob::dispatch( $category )
////                ->onConnection('database')
////                ->onQueue('cj_create_product_queue');
//        }
    }

    public function testUpdateProductCJAPI()
    {
//        $this->sendTelegramNotification(" 🤖 Notice 🤖 \n changes in: CJ API \n add dispatch for Update queue process start 🚀");
        $created_product = Product::orderBy('updated_at')->first();
        $result = $this->cj_service->CJProductsUpdate($created_product);
        dd('done', $result, $created_product);

//        $iteration = 0;

//        $products = Product::withTrashed()
//            ->whereNotNull('external_data')
//            ->whereJsonContains('external_data->product_cj_id', ['' => null], 'and', '$ne')
//            ->where(function ($query) {
//                $query->whereRaw('external_data->>"$.updated_loop" IS NULL')
//                    ->orWhereRaw('external_data->>"$.updated_loop" != "first_updating"'); // filter for products updated before
//            })
//            ->chunk(700, function ($products) {
//                $iteration = 0;
//                foreach ($products as $created_product) {
////                    $this->cj_service->CJProductsUpdate($created_product);
//                    if ($iteration < 5) {
//                        ProcessFullProductsUpdateJob::dispatch( $created_product )
//                            ->onConnection('database')
//                            ->onQueue('cj_update_product_queue');
//                        $iteration++;
//                    } else {
//                        break; // Limit by 5items for test
//                    }
//
//
//                }
//            });


//        $products = Product::withTrashed()
//            ->whereNotNull('external_data')
//            ->whereJsonContains('external_data->product_cj_id', ['' => null], 'and', '$ne')
//            ->where(function ($query) {
//                $query->whereRaw('external_data->>"$.updated_loop" IS NULL')
//                    ->orWhereRaw('external_data->>"$.updated_loop" != "first_updating"'); // filter for products updated before
//            })
//            ->chunk(700, function ($products) {
//                foreach ($products as $created_product) {
////                    $this->cj_service->CJProductsUpdate($created_product);
//                    ProcessProductsFromCategoryJob::dispatch( $created_product )
//                        ->onConnection('database')
//                        ->onQueue('cj_update_product_queue');
//                }
//            });
//
//        $this->sendTelegramNotification(" ✅ Notice ✅ \n changes in: CJ API \n add dispatch for products queue process completed ");
//        return redirect()->back()->with('success', 'Products was added to queue');
    }


}
