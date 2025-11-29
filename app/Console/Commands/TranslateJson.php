<?php

namespace App\Console\Commands;

use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Modules\Refund\Entities\Refund;
use OpenAI;
use CategoryAI;
use App\Jobs\ProcessTranslateJob;
use App\Jobs\TranslateJOb;

class TranslateJson extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'translate:json';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';


    public function handle()
    {
        $categories = Category::all();
        TranslateJob::dispatch($categories)->onQueue('translate_categories1');
    }
}
