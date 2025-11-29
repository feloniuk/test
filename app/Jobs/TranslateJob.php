<?php

namespace App\Jobs;

use App\Services\HelperAPIService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use OpenAI;
use App\models\Category;
use App\Jobs\ProcessTraslateJob;
use Illuminate\Support\Carbon;


class TranslateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public  $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function handle()
    {
        foreach ($this->data as $datum) {
            ProcessTranslateJob::dispatch($datum, '')->onQueue('translate_categories1');
        }
    }
}
