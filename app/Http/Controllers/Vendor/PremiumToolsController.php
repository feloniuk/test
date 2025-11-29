<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\ListingQuantity;
use App\Models\PremiumTool;
use App\Models\PremiumToolTransaction;
use App\Models\Vendor;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Modules\Commission\Http\Models\Commission;

class PremiumToolsController extends Controller
{
    public function index()
    {
        $vendor = auth()->user()->vendor()->vendor;
        $premium_tools = PremiumTool::where('status', 'Active')->get();
        return view('vendor.premium_tools.index', compact('premium_tools' , 'vendor'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'premium_tool_id' => 'required|integer',
        ]);

        $vendor = Vendor::findOrFail($id);
        $premium_tool = PremiumTool::where('id', $request->premium_tool_id)->first();
        $commission_transaction = Commission::getAll()->first();
        $total = ($premium_tool->price * $commission_transaction->amount)/100 + $premium_tool->price + 0.45;
        $commission = ($premium_tool->price * $commission_transaction->amount)/100 + 0.45;
        $wallet = Wallet::where(['user_id' => auth()->id()])->first();

        try {
            DB::beginTransaction();
            if ($total > $wallet->balance)
            {
                Session::flash('fail', 'Insufficient balance' );
                return redirect()->back();
            }

            $wallet->balance -= $total;
            $wallet->save();

            if ($premium_tool->type == PremiumTool::TYPE_LISTING)
            {
                $premiumToolTransaction = new PremiumToolTransaction();
                $premiumToolTransaction->vendor_id = $vendor->id;
                $premiumToolTransaction->premium_tool_id = $request->premium_tool_id;
                $premiumToolTransaction->total = $total;
                $premiumToolTransaction->paid = $total;
                $premiumToolTransaction->payment_status = 'Paid';
                $premiumToolTransaction->commission = $commission;
                $premiumToolTransaction->trial_period = null;
                $premiumToolTransaction->created_at = now();
                $premiumToolTransaction->save();

                $premiumToolTransactionId = $premiumToolTransaction->id;
                $listingQuantityOld = ListingQuantity::where('vendor_id', $vendor->id)->first();

            if ($listingQuantityOld)
            {
                $listingQuantityOld->stock_limit = $listingQuantityOld->stock_limit + $premium_tool->stock_limit;
                $listingQuantityOld->premium_tool_transaction_id = $premiumToolTransactionId;
                $listingQuantityOld->save();
            }else
                {
                    $listingQuantity = new ListingQuantity();
                    $listingQuantity->vendor_id = $vendor->id;
                    $listingQuantity->premium_tool_id = $request->premium_tool_id;
                    $listingQuantity->premium_tool_transaction_id = $premiumToolTransactionId;
                    $listingQuantity->stock_limit = $premium_tool->stock_limit;
                    $listingQuantity->sold_limit = 0;
                    $listingQuantity->created_at = now();
                    $listingQuantity->save();
            }


            }else{
                $PremiumToolTransaction[] = [
                    'vendor_id' => $vendor->id,
                    'premium_tool_id' => $request->premium_tool_id,
                    'total' => $total,
                    'paid' => $total,
                    'payment_status' => 'Paid',
                    'commission' => $commission,
                    'trial_period' => now()->addMonth(),
                    'created_at' => now(),
                ];

                (new PremiumToolTransaction())->store($PremiumToolTransaction);
            }

            DB::commit();

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Status changed failed');
        }

        return redirect()->back()->with('success', 'Status changed successfully');
    }
}
