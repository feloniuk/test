<?php

namespace App\Services\Stripe;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Stripe\StripeClient;
use Carbon\Carbon;

class StripeService
{
    protected StripeClient $stripeClient;

    public function __construct()
    {
        $country = json_decode(auth()->user()->withdrawalSettings()->first()->param)->country;
        
        if ($country == 'US') {
            $this->stripeClient = new StripeClient(env('STRIPE_SECRET_US', null));
        } else {
            $this->stripeClient = new StripeClient(env('STRIPE_SECRET', null));
        }
    }

    public function connectToStripe($setting_data)
    {
        $user = Auth::user();
        $vendor = $user->vendors()->first();
        $shop = $vendor->shop;
        $data = json_decode($setting_data);

        Log::debug($data->country);
        if (is_null($vendor)) {
            abort(404);
        }

        if (!$vendor->completed_stripe_onboarding) {

            $token = Str::random();
            \DB::table('stripe_state_tokens')->insert([
                'created_at' => now(),
                'updated_at' => now(),
                'vendor_id'  => $vendor->id,
                'token'      => $token
            ]);

            try {
                if (is_null($vendor->stripe_connect_id)) {
                    $bankAccountParams = [
                        'country' => $data->country,
                        'currency' => currency()->name,
                        'account_holder_name' => $data->account_holder_name,
                        'account_holder_type' => 'individual',
                        'account_number' => $data->bank_account_number,
                    ];
                    // $bankAccountParams = [
                    //     'country' => 'BE',
                    //     'currency' => 'eur',
                    //     'account_holder_name' => 'Name Surname',
                    //     'account_holder_type' => 'individual',
                    //     'account_number' => 'BE89370400440532013000',
                    //     'swift_code' => 'BPOTBEB1',
                    // ];
                    if ($data->country == 'US') {
                        $bankAccountParams['routing_number'] = $data->routing_number;
                    }
                    
                    $bank_account = $this->stripeClient->tokens->create([
                        'bank_account' => $bankAccountParams,
                    ]);
                    Log::debug($bank_account);

                    $vendor_dob = ['1901', '1', '1'];
                    try {
                        $vendor_dob = explode('-', $user->birthday); //year month day
                    } catch (\Exception $exception){
                        $vendor_dob = ['1901', '1', '1'];
                    }
                    
                    $individual_params = [
                        'first_name' => $vendor->formal_name,
                        'last_name' => $vendor->formal_name,
                        'dob' => [
                            'day' => $vendor_dob[2],
                            'month' => $vendor_dob[1],
                            'year' => $vendor_dob[0],
                        ],
                        'id_number' => '000000000',
                        'email' => $vendor->email,
                        "phone" => $vendor->phone,
                    ];
                    if ($data->country == 'US') {
                        $individual_params['ssn_last_4'] = '0000';
                    }
                    $account = $this->stripeClient->accounts->create([
                        'type'    => 'custom',
                        'country' => $data->country,
                        'email' => $shop->email,
                        'capabilities' => [
                            'card_payments' => ['requested' => true],
                            'transfers' => ['requested' => true],
                        ],
                        'company' => [
                            'address' => [
                                "city" => $shop->city,
                                "country" => $data->country,
                                "line1" => $shop->address,
                                "line2" => null,
                                "postal_code" => $shop->post_code,
                                "state" => $shop->state,
                            ],
                            "name" => $shop->name,
                            "phone" => $vendor->phone,
                            'tax_id' => '000000000',
                        ],
                        'business_type' => 'individual',
                        'individual' => $individual_params,
                        'business_profile' => [
                            'mcc' => '7623',
                            'url' => 'coolorca.com',  //$shop->website,
                        ],
                        "tos_acceptance" => [
                            "date" => Carbon::now()->timestamp,
                            "ip" => $_SERVER['REMOTE_ADDR'],
                            "user_agent" => $_SERVER['HTTP_USER_AGENT'],
                        ],
                        "settings" => [
                            "payments" => [
                                'statement_descriptor' => $vendor->name,
                            ],
                        ],
                    ]);
                    $this->stripeClient->accounts->createExternalAccount(
                        $account->id,
                        [
                          'external_account' => $bank_account->id,
                        ]
                      );
                    Log::debug($account);
                    $vendor->update(['stripe_connect_id' => $account->id]);
                    $vendor->save();

                    $this->saveStripeAccount($token);
                }
            } catch (\Exception $exception) {
                return back()->withErrors(['message' => $exception->getMessage()]);
            }
        }

        return back();
    }


    public function saveStripeAccount($token)
    {
        $stripeToken = \DB::table('stripe_state_tokens')
            ->where('token', '=', $token)
            ->first();

        if (is_null($stripeToken)) {
            abort(404);
        }

        $vendor = Auth::user()->vendors()->first();

        $vendor->update([
            'completed_stripe_onboarding' => true
        ]);
    }

    public function payoutToVendor($transfer_data)
    {
        $vendor = Auth::user()->vendors()->first();
        $data = $transfer_data;

        $vendorBankInfo = $this->stripeClient->accounts->allExternalAccounts(
            $vendor->stripe_connect_id,
            [
              'object' => 'bank_account',
              'limit' => 3,
            ]
          );
        $currency = $data['currency_id'];
        $transfer = $this->stripeClient->transfers->create([
            'amount' => intval(round($data['amount'] * 100)),
            'currency' => currency()->name,
            'destination' => $vendor->stripe_connect_id,
          ]);

        $payout = $this->stripeClient->payouts->create([
            'amount' => intval(round($data['amount'] * 100)), 
            'currency' => currency()->name,
            'destination' => $vendorBankInfo["data"][0]["id"],
            'source_type' => 'card',
        ],["stripe_account" => $vendor->stripe_connect_id]);

        return response()->json(['message' => 'Transfer and payout completed successfully']);
    }
}
