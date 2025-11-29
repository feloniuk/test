<?php

namespace App\Console\Commands;

use App\Models\ProductCategory;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Modules\Refund\Entities\Refund;
use OpenAI;
use CategoryAI;
use App\Jobs\ProductsUpdateJob;



class updateProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:products';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';


    public function handle()
    {
          $products = ProductCategory::where('category_id',3865)->get();
          foreach ($products as $product) {
                ProductsUpdateJob::dispatch(Product::where('id',$product->product_id)->first())->onQueue('product_update');
          }
    }
}
