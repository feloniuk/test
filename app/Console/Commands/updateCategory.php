<?php

namespace App\Console\Commands;

use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Modules\Refund\Entities\Refund;
use OpenAI;
use CategoryAI;
use App\Jobs\CategoryAIUpdateJob;
use App\Jobs\CategoryJob;

class updateCategory extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:category';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';


    public function handle()
    {
        $categories = Category::all();
        CategoryJob::dispatch($categories)->onQueue('update_categories_seo');
    }
}
