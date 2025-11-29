<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\{Personnel, VendorPersonnel, User, Role, Wishlist, VendorUser, RoleUser, Wallet};

use App\Services\Mail\UserVerificationCodeMailService;

use Str, DB, Auth;

use App\DataTables\{
    PersonnelDataTable,
};

class VendorPersonnelController extends Controller
{
    public function index()
    {
        $user = Auth::user()->vendors->first();
        $vendorId = $user->id;
        $personnels = Personnel::where('vendor_id', $vendorId)->paginate(15);
        return view('vendor.personnel.index', compact('personnels'));
    }

    public function create(Request $request)
    {

        if($request->isMethod('get')){

            $auth_user_id = Auth::user()->id;


            $vendor_id = VendorUser::where('user_id', $auth_user_id)->value('vendor_id');

            $count_create = VendorPersonnel::where('vendor_id', $vendor_id)->count();
            $user = Auth::user();
            $vendor = $user->vendors->first();
            $vendor_plan = $vendor->plan;

            $team_size = $vendor_plan->team_size;

            if($count_create >= $team_size)
            {
                $response['status'] = 'fail';
                $response['message'] = __('Your plan does not allow you to create more users.');
                $this->setSessionValue($response);
                return redirect()->back();
            }

            return view('vendor.personnel.create');

        }else {

            if (preference('customer_signup') != '1') {
                return back()->withErrors(['error' =>  __('Customer sign up temporarily unavailable.')]);
            }

            $response = ['status' => 0];
            $role = Role::getAll()->where('slug', 'staff')->first();
            $request['status'] = preference('user_default_signup_status') ?? 'Pending';
            $validator = User::siteStoreValidation($request->all());
            $auth_user_id = Auth::user()->id;
            $vendor_id = VendorUser::where('user_id', $auth_user_id)->value('vendor_id');
            $vendor = Auth::user()->vendors->first();

            if ($validator->fails()) {
                $response['status'] = 0;
                $response['error'] = $validator->errors();
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $request['raw_password'] = $request->password;
            $request['password'] = \Hash::make($request->password);
            $request['email'] = validateEmail($request->email) ? strtolower($request->email) : null;
            $request['activation_code'] = Str::random(10);
            $request['activation_otp'] = random_int(1111, 9999);

            try {
                DB::beginTransaction();
                $id = (new User)->store($request->only('name', 'email', 'activation_code', 'activation_otp', 'password', 'status', 'agree'));

                if (!empty($id)) {
                    if (!empty($role)) {
                        (new RoleUser)->store(['user_id' => $id, 'role_id' => $role->id]);
                    }

                    $emailResponse = (new UserVerificationCodeMailService)->send($request);
                    if ($emailResponse['status'] == false) {
                        \DB::rollBack();
                        $response['error'] = $emailResponse['message'];
                        return $response;
                    }

                    Wallet::create([
                        'user_id' => $id,
                        'balance' => 0,
                        'currency_id' => 3,
                        'is_default'=> 1,
                    ]);

                    VendorPersonnel::create([
                        'user_id' => $id,
                        'vendor_id' => $vendor_id,
                    ]);

                    Personnel::create([
                        'name' => $request->name,
                        'vendor_id' => $vendor_id,
                        'user_id' => $id,
                        'vendor_name' => $vendor->name,
                        'email' => $request->email,

                    ]);

                    DB::commit();
                    $response['status'] = 'success';
                    $response['message'] = __('The user has been successfully saved.');

                    return redirect()->route('vendor.user.list');
                }
            } catch (Exception $e) {
                DB::rollBack();
                return redirect()->back()->withErrors($e->getMessage());
            }

        }
    }

    public function profile($id)
    {
        try {
            $personnel = Personnel::findOrFail($id);

            $personnel->profile = $personnel->profile === 0 ? 1 : 0;
            $personnel->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function withdrawal($id)
    {
        try {
            $personnel = Personnel::findOrFail($id);

            $personnel->withdrawal = $personnel->withdrawal === 0 ? 1 : 0;
            $personnel->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function refund($id)
    {
        try {
            $personnel = Personnel::findOrFail($id);

            $personnel->refund = $personnel->refund === 0 ? 1 : 0;
            $personnel->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function shipping($id)
    {
        try {
            $personnel = Personnel::findOrFail($id);

            $personnel->shipping = $personnel->shipping === 0 ? 1 : 0;
            $personnel->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function orders($id)
    {
        try {
            $personnel = Personnel::findOrFail($id);

            $personnel->orders = $personnel->orders === 0 ? 1 : 0;
            $personnel->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function products($id)
    {
        try {
            $personnel = Personnel::findOrFail($id);

            $personnel->products = $personnel->products === 0 ? 1 : 0;
            $personnel->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function transactions($id)
    {
        try {
            $personnel = Personnel::findOrFail($id);

            $personnel->transactions = $personnel->transactions === 0 ? 1 : 0;
            $personnel->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function coupons($id)
    {
        try {
            $personnel = Personnel::findOrFail($id);

            $personnel->coupons = $personnel->coupons === 0 ? 1 : 0;
            $personnel->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function personnel($id)
    {
        try {
            $personnel = Personnel::findOrFail($id);

            $personnel->personnel = $personnel->personnel === 0 ? 1 : 0;
            $personnel->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function delete($id)
    {
        VendorPersonnel::where('user_id', $id)->delete();
        RoleUser::where('user_id', $id)->delete();
        Wallet::where('user_id', $id)->delete();
        Personnel::where('user_id', $id)->delete();
        User::where('id', $id)->forceDelete();


        $response['status'] = 'success';
        $response['message'] = __('User deleted successfully');
        $this->setSessionValue($response);
        return redirect()->back();

    }
}
