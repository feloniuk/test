<?php

namespace Tests\Feature\Admin\Blog\AICreate;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Services\Admin\Products\Create\GetMethodService;

use Illuminate\Support\Facades\Cache;
use Queue;
use App\Models\Product;
use App\Jobs\ProductsUpdateJob;


class ProductAIUpdateTest extends TestCase
{

    public function testHandleMethod()
    {
        Queue::fake();

        $product_id = '1';

        ProductsUpdateJob::dispatch(Product::where('id',$product_id)->first())->onQueue('product_update');

        Queue::assertPushed(PostCreateJob::class, function ($job) {
           return $job;
        });
    }
}
