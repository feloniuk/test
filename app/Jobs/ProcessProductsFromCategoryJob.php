<?php

namespace App\Jobs;

use App\Models\Category;
use App\Models\Product;
//use App\Services\CjDropshippingService;
use App\Services\Dropshipping\CjDropshippingService;
use App\Traits\TelegramNotificationTrait;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessProductsFromCategoryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TelegramNotificationTrait;

    protected $category;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Category $category)
    {
        $this->category = $category;
    }

    /**
     * Execute the job.
     *
     * @param CjDropshippingService $cj_service
     * @return void
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Illuminate\Http\Client\RequestException
     */
    public function handle(CjDropshippingService $cj_service)
    {
        $result = $cj_service->createEmptyProductFromApi( $this->category );

        switch ( $result['result'] ) {
            case 'no_products':
                $this->fail();
                $job_id = $this->jobId();
                \Log::channel('cj-api-error')->error( "Error: request to productList API return empty array \n category_id: " . $result['category_ex_id'] . " category_name: " . $result['category_name'] . "job_id: " . $job_id . " timestamp: " . $result['datetime'] );
                break;
            case 'empty_array':
                \Log::channel('cj-api-error')->error( "Error: API return empty array or another problem \n product name: " . isset($result['details'][0]['productNameEn']) . " categoryId: " . isset($result['details'][0]['categoryId']) . "pid: " . isset($result['details'][0]['pid']) );
                break;
            case 'success':
                \Log::channel('cj-api-info')->info("Product : " . $result['product_name'] . " created successfully  | timestamp: " . $result['datetime'] );
                break;
        }

//        $category_id = $this->category->id;
//        $category_cj_id = $this->category->external_id;
//
//        $products_array = $cj_service->getProductsFromCategory($this->category->external_id, $this->category->name);
//
//        // If products array is empty, repeat try after pause in 2 seconds, because sometimes API needs pause between requests
//        if (empty($products_array)) {
//
//            sleep(1.2);
//            $products_array = $cj_service->getProductsFromCategory($this->category->external_id, $this->category->name);
//        }
//
//        // If products array is empty second time, mark task as failed
//        if (empty($products_array)) {
//
//            $date_time = now()->format('Y-m-d H:i:s');
//            \Log::channel('cj-api-error')->error( "Error: request to productList API return empty array \n category_id: " . $this->category->external_id . " category_name: " . $this->category->name . " timestamp: " . $date_time);
////            $this->fail();
//            $this->release(2);
//
//        } else {
//
//            // save each product from current category as first creating to Draft
//            foreach ($products_array as $product) {
//                // Get existing product with matching product_cj_id
//                $existing_product = Product::where('external_data->product_cj_id', $product['pid'])->first();
//                // If product exists, skip creation
//                if ($existing_product) {
//                    continue;
//                }
//                $cj_service->createProduct($product, $this->category->id);
//            }
//        }


    }


//    public function failed()
//    {
//        $this->sendTelegramNotification("🤖 Notice 🤖 \n CJ API queue execution stopped ❌");
////        $this->failed($exception);
//    }


}
