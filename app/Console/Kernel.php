<?php

namespace App\Console;

use App\Models\Review;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Carbon;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        \Laravel\Passport\Console\InstallCommand::class,
        \Laravel\Passport\Console\KeysCommand::class,
        \Laravel\Passport\Console\ClientCommand::class,
        \App\Console\Commands\refundOrders::class,
        \App\Console\Commands\DeleteUnpaidOrders::class,
        Commands\HoldStock::class,
        Commands\LowStockThreshold::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param \Illuminate\Console\Scheduling\Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('nohup php artisan queue:work --queue=update_categories_seo --stop-when-empty')->hourly();
        $schedule->command('delete:unpaid-orders')->dailyAt('08:00');
        $schedule->command('refund:orders')->dailyAt('08:00');
        $schedule->command('update:subscription')->daily();
        $schedule->command('hold:stock')->everyMinute();
        $schedule->command('update:review')->daily();
        $schedule->command('generate:sitemap')->daily();
        $schedule->command('currencies:update')->cron('0 */3 * * 1-6');

        if (preference('stock_threshold') == 1) {
            $schedule->command('stock:threshold')->daily();
        }
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
