<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateVendorRequest;
use App\Services\ActivityLogService;
use App\Services\Mail\UserSetPasswordMailService;
use Illuminate\Http\Request;
use App\DataTables\UserActivityDataTable;

use App\Models\{Country, File, Plan, PlanTransaction, Role, User, UserPlan, Vendor};
use Auth, Cache, Session;
use Illuminate\Support\Facades\DB;
use Modules\Commission\Http\Models\Commission;

class VendorController extends Controller
{
    /**
     * Profile
     * @return view
     */
    public function profile()
    {
        $userId = Auth::guard('user')->user()->id;
        $data['user'] = isset($userId) && !empty($userId) ? User::with('vendors')->get()->where('id', $userId)->first() : null;
        $data['roleIds'] = $data['user']->roles()->pluck('id')->toArray();
        $data['roles'] = Role::getAll();
        $data['plans'] = Plan::getAll();
        $data['vendor'] = $data['user']->vendors->first();
        $data['shop'] = $data['vendor']->shop;
        $data['country'] = $data['shop']->country ?? 'null';
        $data['state'] = $data['shop']->state ?? 'null';
        $data['city'] = $data['shop']->city ?? 'null';
        $data['country_user'] = $data['user']->country_user ?? 'null';
        $data['state_user'] = $data['user']->state_user ?? 'null';
        $data['city_user'] = $data['user']->city_user ?? 'null';
        $data['policy_shipping'] = $data['vendor']->policyShippings->first();
        $data['vendor_verifieds'] = $data['vendor']->vendorVerified;

        return view('vendor.profile.index', $data);
    }

    public function userInformation()
    {
        $userId = Auth::guard('user')->user()->id;
        $data['user'] = isset($userId) && !empty($userId) ? User::with('vendors')->get()->where('id', $userId)->first() : null;
        $data['roleIds'] = $data['user']->roles()->pluck('id')->toArray();
        $data['roles'] = Role::getAll();
        $data['plans'] = Plan::getAll();
        $data['vendor'] = $data['user']->vendors->first();
        $data['shop'] = $data['vendor']->shop;
        $data['country'] = $data['user']->country ?? 'null';
        $data['state'] = $data['user']->state ?? 'null';
        $data['city'] = $data['user']->city ?? 'null';

        return view('vendor.profile.user_information', $data);
    }

    /**
     * Update Vendor
     * @param Request $request
     * @param $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $response = ['status' => 'fail', 'message' => __('Invalid Request')];
        $result = $this->checkExistence($id, 'users');
        if ($result['status'] === true) {
            $validator = User::updateProfileValidation($request->all(), $id);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            $request['email'] = validateEmail($request->email) ? strtolower($request->email) : null;

            $data['userData'] = $request->only('name','country', 'state', 'city', 'post_code', 'email', 'gender', 'birthday', 'address');
            $data['userMetaData'] = $request->only('designation', 'description', 'facebook', 'twitter', 'instagram');
            (new user)->updateUser($data, $id);

            $response['status'] = 'success';
            $response['message'] = __('The :x has been successfully saved.', ['x' => strtolower(__('Vendor Info'))]);
        } else {
            $response['message'] = $result['message'];
        }

        $this->setSessionValue($response);
        if (isset($request->user_profile)) {
            return redirect()->back();
        }
        return redirect()->back();
    }

    /**
     * Update password
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Routing\Redirector
     */
    public function updatePassword(Request $request, $id = null)
    {
        $data = ['status' => 'fail', 'message' => __('Invalid Request')];
        if ($request->isMethod('post')) {
            $response = $this->checkExistence($id, 'users', ['getData' => true]);
            if ($response['status'] === true) {
                $validator = User::updatePasswordValidation($request->all());
                if ($validator->fails()) {
                    return back()->withErrors($validator)->withInput();
                }

                $request['user_name'] =  $response['data']->name;
                $request['email'] =  $response['data']->email;
                $request['raw_password'] = $request->password;
                $request['updated_at'] = date('Y-m-d H:i:s');
                $request['password'] = \Hash::make(trim($request->password));
                if ((new User)->updateUser($request->only('password', 'updated_at'), $id)) {
                    $data['status'] = 'success';
                    $data['message'] = __('Password update successfully.');
                } else {
                    $data['message'] = __('Nothing is updated.');
                }
            } else {
                $data['message'] = $response['message'];
            }
        }

        $this->setSessionValue($data);
        return redirect()->route('vendor-dashboard');
    }

    /**
     * logout operation.
     *
     * @return redirect login page view
     */
    public function logout()
    {
        $user = Auth::user();
        Auth::guard('user')->logout();

        if (isset($user)) {
            (new ActivityLogService())->userLogout('success', 'Logout successful', $user);
        }
        Session::flush();
        return redirect()->route('site.index');
    }

    /**
     * Update vendor
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Routing\Redirector
     */
    public function updateVendor(UpdateVendorRequest $request, $id)
    {
        $response = ['status' => 'fail', 'message' => __('Invalid Request')];
        $result = $this->checkExistence($id, 'vendors');
        if ($result['status'] === true) {
            try {
                DB::beginTransaction();
                $data['vendorData'] = $request->only('name', 'email', 'phone', 'formal_name', 'website');
                $data['vendorMetaData'] = $request->only('description', 'cover_photo', 'vendor_logo');
                $data['shop'] = $request->only('name', 'address', 'country', 'state', 'city', 'post_code', 'company_registration_number', 'tax_n', 'website');
                (new Vendor)->updateVendor($data, $id);
                $response = $this->messageArray(__('The :x has been successfully saved.', ['x' => __('Vendor')]), 'success');
                DB::commit();
            } catch (\App\Exceptions\EmailException $th) {
                DB::rollBack();
                $response['status'] = 'fail';
                $response['message'] = __('Failed! Please configure your mail or template properly.');
            }
        } else {
            $response['message'] = $result['message'];
        }

        $this->setSessionValue($response);
        return redirect()->back();
    }

    /**
     * Show only vendor activity
     *
     * @param UserActivityDataTable $dataTable
     * @return mixed
     */
    public function loginActivity(UserActivityDataTable $dataTable)
    {
        $logTypes = ['USER LOGIN', 'USER LOGOUT'];
        return $dataTable->render('vendor.profile.login_activity', ['logTypes' => $logTypes]);
    }

    public function toggleStatus($id)
    {
        $vendor = Vendor::findOrFail($id);

        if ($vendor->status === 'Active') {
            $newStatus = 'Inactive';
            $productStatus = 'Draft';
        } else {
            $newStatus = 'Active';
            $productStatus = 'Published';
        }

        $vendor->status = $newStatus;
        $vendor->save();

        $vendor->products()->update(['status' => $productStatus]);

        return redirect()->back()->with('success', 'Status changed successfully');
    }

    public function updatePlanId(Request $request, $id)
    {
        $request->validate([
            'plan_id' => 'required|integer',
        ]);

        $vendor = Vendor::findOrFail($id);
        $user_id = $vendor->users->first()->user_id;
        $plan = Plan::where('id', $request->plan_id)->first();
        $user_plan = UserPlan::where('user_id', $user_id)->first();
        $commission_transaction = Commission::All()->first();
        $total = ($plan->cost * $commission_transaction->amount)/100 + $plan->cost + 0.45;
        $commission = ($plan->cost * $commission_transaction->amount)/100 + 0.45;
        try {
            DB::beginTransaction();
            $vendor->plan_id = $request->plan_id;
            $vendor->plan_name = $plan->name;
            if ($user_plan)
            {
                $user_plan->plan_id = $request->plan_id;
                $user_plan->save();
            }else
                {
                    $userPlan[] = [
                        'user_id' => $user_id,
                        'plan_id' => $request->plan_id,
                        'created_at' => now(),
                    ];

                    (new UserPlan())->store($userPlan);
            }

            $vendor->save();

                    $planTransaction[] = [
                        'vendor_id' => $vendor->id,
                        'plan_id' => $request->plan_id,
                        'total' => $total,
                        'commission' => $commission,
                        'trial_period' => now()->addMonth(),
                        'created_at' => now(),
                    ];

                (new PlanTransaction())->store($planTransaction);

                DB::commit();

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Status changed failed');
        }
        return redirect()->back()->with('success', 'Status changed successfully');
    }

    public function destroy(Request $request)
    {

        if (auth()->user()->role()->slug == 'super-admin') {
            return back()->withFail(__("Admin account can't be deleted."));
        }
        if (User::where('id', \Auth::user()->id)->update(['status' => 'Deleted'])) {
            $vendor = auth()->user()->vendors->first();
            if ($vendor) {
                $vendor->status = 'Deleted';
                $vendor->save();            }
            Auth::guard('user')->logout();
            return redirect()->route('site.index')->withSuccess(__('The :x has been successfully deleted.', ['x' => __('Account')]));
        }

        return back()->withFail(__('Something went wrong, please try again.'));
    }
}
