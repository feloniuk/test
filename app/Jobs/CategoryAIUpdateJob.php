<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Jobs\CategoryJob;

class CategoryAIUpdateJob implements ShouldQueue
{

    use Dispatchable,
        InteractsWithQueue,
        Queueable,
        SerializesModels;
    public $categories;
    public $openAIKey;
    public $openAI;

    public function __construct($categories)
    {
        $this->categories = $categories;
    }

    public function handle()
    {
        foreach ($this->categories as $category) {
            CategoryJob::dispatch($category)->onQueue('category_queue');
        }
    }
}
