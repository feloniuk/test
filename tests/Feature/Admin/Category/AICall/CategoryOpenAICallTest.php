<?php

namespace Tests\Feature\Admin\Category\AICall;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Services\Admin\Products\Create\GetMethodService;

use Illuminate\Support\Facades\Cache;
use Queue;
use App\Models\Category;
use App\Jobs\CategoryJob;


class CategoryOpenAICallTest extends TestCase
{

    public function testHandleMethod()
    {
        Queue::fake();

        $category = Category::all();
        CategoryJob::dispatch($category)->onQueue('update_categories_seo');
        Queue::assertPushed(CategoryJob::class, function ($job) {
           return $job;
        });
    }
}
