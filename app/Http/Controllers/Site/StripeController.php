<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\{Order, User, StripeStateTokens};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Modules\Gateway\Entities\PaymentLog;
use Stripe\StripeClient;

class StripeController extends Controller
{
    protected StripeClient $stripeClient;

    public function __construct()
    {
        $this->stripeClient = new StripeClient(config('stripe.secret'));
    }

    public function createOrderPayment(Request $request)
    {
        $stripe = new \Stripe\StripeClient(config('stripe.secret'));

        $amount = $request->input('amount');
        $currency = $request->input('order_currency');
        $order_reference = $request->input('order_reference');
        
        $paymentMethod = $request->input('payment_method');

        if ($paymentMethod == 'visa' || $paymentMethod == 'mastercard') {
            $paymentType = 'card';
        } elseif($paymentMethod == 'sepa') {
            $paymentType = 'sepa_debit';
        } elseif($paymentMethod == 'ideal') {
            $paymentType = 'ideal';
        } elseif($paymentMethod == 'bancontact') {
            $paymentType = 'bancontact';
        }
        try {
            $payment = $stripe->paymentIntents->create([
                'amount' => intval(round($amount * 100)),
                'currency' => $currency,
                'payment_method_types' => [$paymentType],
                'description' => $order_reference,
            ]);
            $order = Order::where('reference', $order_reference)->first();

            $log = PaymentLog::create([
                'total' => $amount,
                'currency_code' => $currency,
                'sending_details' => json_encode($order),
                'code' => $order_reference,
                'status' => 'pending'
            ]);

            return view('site.payment.confirmation', [
                'paymentId' => $payment->id, 
                'clientSecret' => $payment->client_secret, 
                'currency' => $currency, 
                'amount' => $amount, 
                'paymentMethod' => $paymentMethod,
                'customerName'=> Auth::check() ? Auth::user()->name : null,
                'customerEmail'=> Auth::check() ? Auth::user()->email : null,
            ]);
        } catch (ApiErrorException $exception) {
            return back()->withErrors(['message' => $exception->getMessage()]);
        }
    }

    public function processPayment(Request $request)
    {
        $stripe = new \Stripe\StripeClient(config('stripe.secret'));

        $paymentIntentId = $request->input('payment_intent_id');
        $paymentMethod = $request->input('payment_method');

        if (empty($paymentIntentId)) {
            return back()->with('error', 'Payment intent ID is missing.');
        }

        try {
            $intent = $stripe->paymentIntents->retrieve($paymentIntentId);

            switch ($paymentMethod) {
                case 'visa':
                case 'mastercard':
                    // Handle card payments
                    // $intent->confirm([
                    //     'payment_method' => $paymentMethod,
                    // ]);
                    break;
                case 'sepa':
                    // Handle SEPA payments
                    // $intent->confirm([
                    //     'payment_method' => 'sepa_debit',
                    // ]);
                    break;
                case 'ideal':
                    // Handle iDEAL payments
                    // $intent->confirm([
                    //     'payment_method' => 'pm_ideal',
                    // ]);
                    break;
                case 'bancontact':
                    // Handle Bancontact payments
                    // $intent->confirm([
                    //     'payment_method' => 'pm_bancontact',
                    // ]);
                    break;
                default:
                    return back()->with('error', 'Invalid payment method selected.');
            }

            return redirect('/')->with('success', 'Payment successful');
        } catch (ApiErrorException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    
}
