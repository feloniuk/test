<?php

namespace App\Console\Commands;

use App\Services\CurrencyService;
use Illuminate\Console\Command;

class Currencies extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'currencies:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Updating currencies rate';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $success = CurrencyService::getCurrencyData();
        if($success) {
            $this->info(__('The :x has been successfully updated.', ['x' => __('Currencies')]));
            return Command::SUCCESS;
        }
        $this->error(__('The :x has been nod updated. API problems.', ['x' => __('Currencies')]));

        return Command::FAILURE;
    }
}
