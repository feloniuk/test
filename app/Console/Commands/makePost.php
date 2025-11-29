<?php

namespace App\Console\Commands;


use Carbon\Carbon;
use Illuminate\Console\Command;
use Modules\Refund\Entities\Refund;
use OpenAI;
use CategoryAI;
use App\Jobs\PostCreateJob;

class makePost extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:post';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';


    public function handle()
    {
       PostCreateJob::dispatch('1')->onQueue('create_post');

    }
}
