<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vendor\Withdrawal\PaypalRequest;
use App\Models\Currency;
use App\Models\User;
use App\Models\UserTransaction;
use App\Models\UserWithdrawalSetting;
use App\Models\WithdrawalMethod;
use Illuminate\Http\Request;
use Auth;
use App\Services\Reports\VendorDashboardReportService;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Modules\Commission\Http\Models\CommissionTransaction;
use Modules\Shop\Http\Models\Shop;
use function League\Flysystem\UnixVisibility\defaultForDirectories;

class WalletUserController extends Controller
{
    private $reportService;


    public function __construct(VendorDashboardReportService $reportService)
    {
        $this->reportService = $reportService;

    }
    public function index()
    {
        $transactions = $this->getUserTransaction();
        $methods = WithdrawalMethod::getAll()->where('status', 'Active');
        return view('site.wallet.index', $this->reportService
            ->walletBalances()
            ->getArray(), ['transactions' => $transactions,'methods' =>$methods],
            );
    }

    public function transferForm()
    {
        $user = Auth::guard('user')->user();
        $wallets = Wallet::where(['user_id' => $user->id])->first();
        $currencies = Currency::where(['id'=>$wallets->currency_id])->first();

        return view('site.wallet.transfer',compact('wallets', 'currencies'));
    }

    public function transfer(Request $request)
    {
        $toEmail = $request->receiver_id;
        $amount = $request->amount;

        DB::beginTransaction();

        try {
                    $fromUser = Auth::guard('user')->user();

                    $toUser = User::where('email', $toEmail)->first();

                    $fromWallet = Wallet::where(['user_id' => $fromUser->id])->first();
                    $toWallet = Wallet::where(['user_id' => $toUser->id, 'currency_id' => $fromWallet->currency_id])->first();

                    $commission = CommissionTransaction::getAll()->first();
            if (!empty($commission) && $commission->is_active == 1)
            {
                $commission_amount = ($amount * $commission->amount) / 100 + 0.45;
            }
            else
                {
                $commission_amount = 0;
            }

                    if ($toWallet == null)
                    {
                        $toWallet = new Wallet([
                            'user_id' => $toUser->id,
                            'balance' => 0,
                            'currency_id' => $fromWallet->currency_id,
                            'is_default'=> 1,
                        ]);
                        $toWallet->save();
                    }

                    if ($fromWallet->balance < ($amount + $commission_amount)) {
                        throw new \Exception('Insufficient balance');
                    }

                    $beforeBalanceFrom = $fromWallet->balance;
                    $beforeBalanceTo = $toWallet->balance;

                    $fromWallet->balance -= $amount;
                    $fromWallet->save();

                    $toWallet->balance += ($amount - $commission_amount);
                    $toWallet->save();

                    $fromUser->fromUserTransaction()->create([
                        'to_user_id' => $toUser->id,
                        'amount'=> $amount,
                        'currency_id'=> $fromWallet->currency_id,
                        'email_to'=> $toEmail,
                        'email_from'=> $fromUser->email,
                        'name_to'=> $toUser->name,
                        'name_from'=> $fromUser->name,
                        'before_balance_from' => $beforeBalanceFrom,
                        'after_balance_from' => $fromWallet->balance,
                        'before_balance_to' => $beforeBalanceTo,
                        'after_balance_to' => $toWallet->balance,
                        'commissions' => $commission_amount,
                    ]);

                    DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }

        return redirect()->back()->withSuccess('operation completed');
    }

    public function userWithdrawalIndex()
    {
            return view('site.wallet.withdrawals');
    }

    public function setting(PaypalRequest $request)
    {
        if ($request->isMethod('get')) {
            $data['methods'] = WithdrawalMethod::getAll()->where('status', 'Active');
            return view('site.wallet.setting', $data);
        } else if ($request->isMethod('post')) {
            $response = $this->checkExistence($request->id, 'withdrawal_methods', ['getData' => true]);

            if ($response['status']) {
                if ($response['data']->method_name == 'Paypal') {
                    $request['param'] = json_encode((object) ['email' => $request->email]);
                } else if ($response['data']->method_name == 'Bank') {
                    $request['param'] = json_encode((object) $request->except(['_token', 'id', 'is_default']));
                }
            }

            $request['user_id'] = auth()->user()->id;
            $request['withdrawal_method_id'] = $request->id;
            $response = (new UserWithdrawalSetting())->updateData($request->only('user_id', 'withdrawal_method_id', 'param', 'is_default'));

            $this->setSessionValue($response);
            return back();
        }
    }

    public function userWithdrawal(Request $request)
    {
        if ($request->isMethod('get')) {
            $data['methods'] = WithdrawalMethod::getAll()->where('status', 'Active');
            return view('site.wallet.withdraw', $data);
        } else if ($request->isMethod('post')) {
            $validator = Transaction::withdrawValidation($request->all());
            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }
            if (auth()->user()->withdrawalSettings()->where('withdrawal_method_id', $request['withdrawal_method_id'])->count() == 0) {
                return redirect()->route('userWithdrawal.setting')->withFail(__('Please update withdrawal setting.'));
            }
            $userId = auth()->id();
            $userCustomer = User::where('id', $userId)->first();
            $request['total_amount'] = $request['amount'];
            $request['transaction_type'] = 'Withdrawal';
            $request['status'] = 'Pending';
            $request['user_id'] = $userId;
            $response = (new Transaction())->storeData($request->only('withdrawal_method_id', 'currency_id', 'amount', 'user_id', 'total_amount', 'transaction_type', 'transaction_date', 'status'));

            $this->setSessionValue($response);
            return $response['status'] == 'fail' ? back() : redirect()->route('user.withdrawal');
        }
    }

    public function listTransaction()
    {
        $transactions = $this->getUserTransaction();
        return view('site.wallet.index', compact('transactions'));
    }

    private function getUserTransaction()
    {
        $userId = Auth::guard('user')->id();
        return UserTransaction::with(['fromUser', 'toUser'])->where('from_user_id', $userId)->orWhere('to_user_id', $userId)->get();
    }
}
