<?php

namespace App\Console\Commands;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Modules\Refund\Entities\Refund;

class refundOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'refund:orders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $threeDaysAgo = Carbon::now()->subDays(3)->toDateTimeString();

        $orders = Order::where('created_at', '<=', $threeDaysAgo)
            ->where('order_status_id', '=', 3)
            ->get();
        DB::beginTransaction();
        try {
            foreach ($orders as $order) {
                $products = $order->order_details()->where('order_status_id', '=', 3)->get();
                foreach ($products as $product) {

                    if (!$product->refund) {
//                    $validator = Refund::updateValidation($product->toArray(), $product->id);
//
//                    if ($validator->fails()) {
//                        return back()->withErrors($validator)->withInput();
//                    }
                        $product->order_status_id = 6;

                        $product->save();
                        $total = $product->price * $product->quantity;
                        $data = [
                            "user_id" => $order->user_id,
                            "total" => $total,
                            "order_id" => $order->reference,
                            "vendor_email" => $product->vendor->email,
                            "status" => "Accepted",
                            "id" => $product->id,
                        ];
                        $response = (new Refund)->updateData($data, $product->id);
//
//                    if ($response['status'] == 'success') {
//                        (new RefundMailService)->send($product);
//                    }
//                        Log::error();
//                        Log::info();
                    }

                }
            }

            $response = ['status' => 'success', 'message' => 'success'];
            DB::commit();
        }
        catch (\Exception $e) {
            DB::rollBack();
            $response = ['status' => 'fail', 'message' => $e->getMessage()];
        }
        $this->setSessionValue($response);

        }
}
