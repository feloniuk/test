<?php

namespace App\Http\Controllers\Vendor;

use App\DataTables\WithdrawalHistoryDataTable;
use App\Exports\VendorWithdrawalHistoryExport;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Vendor\StripeController;
use App\Services\Stripe\StripeService;
use App\Http\Requests\Vendor\Withdrawal\PaypalRequest;
use Illuminate\Http\Request;

use Modules\Commission\Http\Models\CommissionTransaction;
use Modules\Shop\Http\Models\Shop;
use App\Models\{Transaction, UserWithdrawalSetting, Vendor, WithdrawalMethod};
use Excel;

class WithdrawalController extends Controller
{

    /**
     * Withdrawal list
     * @return \Illuminate\Contracts\View\View
     */
    public function index(WithdrawalHistoryDataTable $dataTable)
    {
        return $dataTable->render('vendor.withdrawal.index');
    }

    /**
     * Withdrawal Setting
     * @param Request $request
     * @return \Illuminate\Contracts\View\View
     */
    public function setting(PaypalRequest $request)
    {
        if ($request->isMethod('get')) {
            $data['methods'] = WithdrawalMethod::getAll()->where('status', 'Active');
            return view('vendor.withdrawal.setting', $data);
        } else if ($request->isMethod('post')) {
            $response = $this->checkExistence($request->id, 'withdrawal_methods', ['getData' => true]);

            if ($response['status']) {
                if ($response['data']->method_name == 'Paypal') {
                    $request = json_encode((object) ['email' => $request->email]);
                } else if ($response['data']->method_name == 'Bank') {
                    $request['param'] = json_encode((object) $request->except(['_token', 'id', 'is_default']));
                }
            }

            $request['user_id'] = auth()->user()->id;
            $request['withdrawal_method_id'] = $request->id;
            $response = (new UserWithdrawalSetting())->updateData($request->only('user_id', 'withdrawal_method_id', 'param', 'is_default'));

            $this->setSessionValue($response);

            $setting_data = $request['param'];
            return (new StripeService())->connectToStripe($setting_data);

            //(new StripeController())->connectToStripe($request);
            //$resu = redirect()->route('vendor.stripe.connect')->with('setting_data', $setting_data);
            //$resu = redirect()->action('StripeController@connectToStripe');
            return back();
        }
    }

    /**
     * Withdraw money
     * @param Request $request
     * @return \Illuminate\Contracts\View\View
     */
    public function withdraw(Request $request)
    {
        if ($request->isMethod('get')) {
            $data['methods'] = WithdrawalMethod::getAll()->where('status', 'Active');
            $data['commission'] = CommissionTransaction::getAll()->first();
            return view('vendor.withdrawal.withdraw', $data);
        } else if ($request->isMethod('post')) {
            $validator = Transaction::withdrawValidation($request->all());
            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }
            if (auth()->user()->withdrawalSettings()->where('withdrawal_method_id', $request['withdrawal_method_id'])->count() == 0) {
                return redirect()->route('vendorWithdrawal.setting')->withFail(__('Please update withdrawal setting.'));
            }
            $commission = CommissionTransaction::getAll()->first();

            if (!empty($commission) && $commission->is_active == 1)
            {
                $commission_amount = ($request['amount'] * $commission->amount) / 100 + 0.45;
                $amount = $request['amount'] - $commission_amount;
            }
            else{
                $commission_amount = 0;
                $amount = $request['amount'] - $commission_amount + 0.45;
            }

            $vendorId = session()->get('vendorId');
            $vendorShop = Shop::where('vendor_id', $vendorId)->first();
            $request['total_amount'] = $amount;
            $request['commission_transactions'] = $commission_amount;
            $request['transaction_type'] = 'Withdrawal';
            $request['status'] = 'Pending';
            $request['vendor_id'] = $vendorId;
            $request['shop_id'] = !empty($vendorShop) ? $vendorShop->id : null;
            $response = (new Transaction())->storeData($request->only('withdrawal_method_id', 'currency_id', 'amount', 'user_id', 'total_amount', 'transaction_type', 'transaction_date', 'status', 'vendor_id', 'shop_id', 'commission_transactions'));

            $this->setSessionValue($response);

            $transfer_data = $request->only('total_amount', 'amount', 'currency_id');
            return (new StripeService())->payoutToVendor($transfer_data);

            return $response['status'] == 'fail' ? back() : redirect()->route('vendorWithdrawal.index');
        }
    }

    /**
     * Withdrawal list pdf
     * @return html static page
     */
    public function pdf()
    {
        $data['withdrawals'] = Transaction::where(['user_id' => auth()->user()->id, 'transaction_type' => 'Withdrawal'])->get();

        return printPDF(
            $data,
            'withdrawal_history' . time() . '.pdf',
            'vendor.withdrawal.pdf',
            view('vendor.withdrawal.pdf', $data),
            'pdf'
        );
    }

    /**
     * order list csv
     * @return html static page
     */
    public function csv()
    {
        return Excel::download(new VendorWithdrawalHistoryExport(), 'withdrawal_history' . time() . '.csv');
    }
}
