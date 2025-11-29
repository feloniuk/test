<?php

namespace App\Console\Commands;

use App\Models\Review;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class UpdateReviewStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:review';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update review status after 5 days';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
            $today = Carbon::now()->format('Y-m-d H:i:s');
            $reviews = Review::where('status', 'Inactive')
                ->whereRaw("DATEDIFF('$today', created_at) >= 5");

            $isUpdated = $reviews->update(['status' => 'Active']);
            if($isUpdated){
                $this->info("reviews were updated successfully! ");
                return Command::SUCCESS;
            }
            $this->error("OOPS! something went wrong!");
            return Command::FAILURE;
    }
}
