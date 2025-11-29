<?php

namespace Tests\Feature\Admin\Blog\AICreate;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Services\Admin\Products\Create\GetMethodService;

use Illuminate\Support\Facades\Cache;
use Queue;
use App\Models\Category;
use App\Jobs\PostCreateJob;
use Illuminate\Support\Facades\Request;


class BlogAICreateTest extends TestCase
{

    public function testHandleMethod()
    {
        Queue::fake();

        $category_id = '1';
        $id = '1';
        $title = 'title';

        PostCreateJob::dispatch($category_id, $id, $title)->onQueue('create_post');

        Queue::assertPushed(PostCreateJob::class, function ($job) {
           return $job;
        });
    }
}
