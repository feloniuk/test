<?php

namespace App\Console\Commands;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DeleteUnpaidOrders extends Command
{
    protected $signature = 'delete:unpaid-orders';

    protected $description = 'Delete unpaid orders older than 24 hours';

    public function handle()
    {
        $orders = Order::where('payment_status', '=', 'Unpaid')
            ->where('created_at', '<=', Carbon::now()->subHours(24))
            ->get();

        foreach ($orders as $order) {
            $order->delete();
            if ($order->deleted_at !== null){
                $order->order_status_id = 6;
                $order->save();
            }
        }
    }
}
