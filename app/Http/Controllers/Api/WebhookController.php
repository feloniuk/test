<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\{Order, OrderDetail, OrderStatus, User, StripeStateTokens};
use App\Services\Mail\UserInvoiceMailService;
use App\Services\Mail\VendorInvoiceMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Modules\Gateway\Entities\PaymentLog;
use Stripe\StripeClient;

class WebhookController extends Controller
{
    protected StripeClient $stripeClient;

    public function __construct()
    {
        $this->stripeClient = new StripeClient(config('stripe.secret'));
    }

    public function processWebhook(Request $request)
    {
        $payload = $request->getContent();
        $secret = env('STRIPE_WEBHOOK', null);

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload, $request->header('stripe-signature'), $secret
            );
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            return response('Webhook signature verification failed', 400);
        }

        Log::debug('Received Stripe Webhook Event:');
        Log::debug(json_encode($event->jsonSerialize(), JSON_PRETTY_PRINT));

        if ($event->type === 'payment_intent.succeeded') {
            $paymentIntent = $event->data->object;
            Log::debug('Payment succeeded: ' . $paymentIntent->id);

            $log = PaymentLog::firstWhere('code', $paymentIntent->description);
            $log->status = 'completed';
            $log->save();

            try {
                $code = $paymentIntent->description;
                $order = Order::where('reference', $code)->first();
                Log::debug('order: ');
                Log::debug($order);
                $orderStatusInfo = OrderStatus::getAll()->where('slug', 'processing')->first();
                Log::debug($orderStatusInfo);


                if (!$order) {
                    return response('Order not found.', 404);
                }

                if (!$log) {
                    return response('Payment data not found.', 404);
                }

                $order->paid = number_format($paymentIntent->amount/100, 2, '.', ' ');
                $order->amount_received = number_format($paymentIntent->amount/100, 2, '.', ' ');
                $order->payment_status = "Paid";
                $order->order_status_id = $orderStatusInfo->id;
                //order transaction
                $order->transactionStore();

                foreach ($order->orderDetails as $detail) {
                    (new OrderDetail)->updateOrder(['order_status_id' => $orderStatusInfo->id, 'payment_status' => "Paid"], $detail->id);
                }

                $order->checkOrderStatus();
                $order->save();

                // Send invoice to user and vendor
                (new UserInvoiceMailService)->send($order);
                (new VendorInvoiceMailService)->send($order);
            } catch (\Exception $e) {
                return $e->getMessage();
            }
        }

        return response('Webhook received', 200);
    }
}
