<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Jobs\ProductsUpdateJob;

class ProductsAllUpdateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $products;

    public function __construct($products)
    {
        $this->products = $products;
    }

    public function handle()
    {
        try {
            foreach ($this->products as $product) {
                dispatch(new ProductsUpdateJob($product))->onQueue('product_update');
            }
        } catch (Exception $exc) {
            report($exc);
        }
    }
}