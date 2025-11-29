<?php

namespace App\Jobs;

use App\Models\Product;
use App\Services\CjDropshippingService;
use App\Services\HelperAPIService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessFullProductsUpdateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 7200;
    protected $created_product;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct( $created_product )
    {
        $this->created_product = $created_product;
    }

    /**
     * Execute the job.
     *
     * @param CjDropshippingService $cj_service
     * @return void
     */
    public function handle( CJDropShippingService $cj_service )
    {
        $result = $cj_service->CJProductsUpdate( $this->created_product );
        if ( $result == 'api_error' ){
            $date_time = now()->format('Y-m-d H:i:s');
            \Log::channel('cj-api-error')->error( "Error in getting API response. timestamp: " . $date_time );
//            $this->fail();
            $this->release(2);
        }
    }
}
