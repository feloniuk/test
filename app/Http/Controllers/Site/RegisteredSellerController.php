<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Controllers\EmailController;
use App\Http\Requests\Site\SellerRequest;
use App\Http\Requests\Site\StoreSellerRequest;
use App\Http\Requests\Site\StoreSellerSecondStepRequest;
use Illuminate\Http\JsonResponse as JsonResponseAlias;
use Illuminate\Http\Request;
use App\Models\{Currency, PolicyShipping, Role, User, Vendor, RoleUser, VendorUser, UserPlan, Plan, Wallet};
use Illuminate\Support\Facades\Auth;
use Modules\Shop\Http\Models\Shop;
use App\Services\Mail\BeASellerMailService;
use App\Services\Mail\SellerRequestMailService;
use Illuminate\Support\Facades\Session;
use SoapClient;
use Str, Log;
use Illuminate\Foundation\Auth\VerifiesEmails;


class RegisteredSellerController extends Controller
{
    use VerifiesEmails;

    /**
     * RegisteredSellerController Constructor
     *
     * @param EmailController $email
     * @return void
     */
    public function __construct(EmailController $email)
    {
        $this->email = $email;
    }

    /**
     * Display the registration view.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showSignUpForm()
    {
        if (preference('vendor_signup') != '1') {
            abort(404);
        }
        if (Auth::user()) {
           return redirect()->route('site.seller.request-form');
        }

        $plans = Plan::all();

        return view('site.vendor.register', compact('plans'));
    }

    public function showInformation()
    {
        if (preference('vendor_signup') != '1') {
            abort(404);
        }
        if (Auth::user()) {
            return redirect()->route('site.seller.request-form');
        }


        return view('site.vendor.information');
    }

    public function signUpFirst(StoreSellerRequest $request)
    {
        if (preference('vendor_signup') != '1') {
            abort(404);
        }



        $response = $this->messageArray(__('Invalid Request'), 'fail');
        $request['password'] = \Hash::make($request->password);
        $request['status'] = preference('vendor_default_signup_status') ?? 'Active';
        $user = User::whereEmail($request->email)->first();
        $has_vendor = User::whereHas('vendorUser')->whereEmail($request->email)->first();

        if ($has_vendor) {
            $response['status'] = 'info';
            $response['message'] = __("You are already registered.");
            $this->setSessionValue($response);
            return redirect()->route('login');
        }

        try {
            \DB::beginTransaction();

            // Store user information
            if (empty($user)) {
                $user_id = (new User)->store($request->only('name', 'email', 'password', 'activation_code', 'activation_otp', 'status'));
                $this->resendVerificationCode($request);
            } else {
                $user_id = $user->id;
            }
            //Wallet
            Wallet::create([
                'user_id' => $user_id,
                'balance' => 0,
                'currency_id' => (int)$request->currency_id,
                'is_default'=> 1,
            ]);

            if (!empty($user_id)) {
                $roleId = Role::where('slug', 'vendor-admin')->first()->id;
                $roles = ['user_id' => $user_id, 'role_id' =>  $roleId];

                if (!empty($roles)) {
                    (new RoleUser)->update($roles);
                }

                $plan_id = $request->plan_id;
                $currency_id = $request->currency_id;
            }
            \DB::commit();
            $response = $this->messageArray(__('The :x has been successfully saved.', ['x' => __('Vendor')]), 'success');
        } catch (\Exception $e) {
            \DB::rollBack();
            $response['status'] = 'fail';
            $response['message'] = __('Failed! Something has gone wrong. Please contact with admin.');
            $this->setSessionValue($response);
            return redirect()->back();
        }

        $prefer = preference();
        if ($prefer['email'] == 'token') {
            $response['message'] = __("Success! Registration has been done and account activation key has been sent your account.");
            $this->setSessionValue($response);
            return redirect()->route('site.seller.signUp');
        }
        Session::put('plan-id', $plan_id);
        Session::put('currency-id', $currency_id);
        Session::put('coolorca-seller', User::find($user_id));
        return redirect()->route('site.seller.otp');
    }

    public function signUpSecond(StoreSellerSecondStepRequest $request)
    {
        if (preference('vendor_signup') != '1') {
            abort(404);
        }

        $response = $this->messageArray(__('Invalid Request'), 'fail');
        $request['password'] = \Hash::make($request->password);
        $request['status'] = preference('vendor_default_signup_status') ?? 'Active';
        $user = session()->get('coolorca-seller');
        $has_vendor = User::whereHas('vendorUser')->whereEmail($request->email)->first();
        $vendor = Vendor::withTrashed()->whereEmail($request->email)->first();

        if ($vendor) {
            $response['status'] = 'info';
            $response['message'] = __("The email address has already been taken.");
            $this->setSessionValue($response);
            return redirect()->back();
        }
        if ($has_vendor) {
            $response['status'] = 'info';
            $response['message'] = __("You are already registered.");
            $this->setSessionValue($response);
            return redirect()->route('login');
        }

        try {
            \DB::beginTransaction();

            $user_id = $user->id;
            // Store vendor information
            $data['vendorData'] = $request->only('name', 'email', 'phone', 'formal_name', 'website', 'status', 'plan_id', 'business_type','plan_name');
            $data['vendorData']['agree'] = $request->has('agree') ? 1 : 0;
            $data['vendorData']['property_tax_receipt'] = 1;
            $vendorId = (new Vendor)->store($data);


            // Store shop information
            $request['vendor_id'] = $vendorId;
            $alias=cleanedUrl($request->shop_name);
            $request->merge([ 'alias' => $alias , 'name' => $request->shop_name]);
            (new Shop)->store($request->only( 'name', 'vendor_id', 'email', 'website', 'alias', 'phone', 'address', 'country', 'state', 'city', 'post_code', 'company_registration_number','tax_n'));

            PolicyShipping::create([
                'vendor_id' => $vendorId,
            ]);

            if (!empty($user_id)) {
                $roleId = Role::where('slug', 'vendor-admin')->first()->id;
                $roles = ['user_id' => $user_id, 'role_id' =>  $roleId];

                if (!empty($roles)) {
                    (new RoleUser)->update($roles);
                }

                $request['user_id'] = $user_id;
                (new VendorUser)->store($request->only('vendor_id', 'user_id', 'status'));
                (new BeASellerMailService)->send($request);
                UserPlan::create(['user_id' => $user_id, 'plan_id' => $request->plan_id]);
            }
            \DB::commit();
            $response = $this->messageArray(__('The :x has been successfully saved.', ['x' => __('Vendor')]), 'success');
        } catch (\Exception $e) {
//            dd($e->getMessage());
            \DB::rollBack();
            $response['status'] = 'fail';
            $response['message'] = __('Failed! Something has gone wrong. Please contact with admin.');
            $this->setSessionValue($response);
            return redirect()->back();
        }
        Session::forget('coolorca-seller');
        return redirect()->route('site.signInSellerView');
    }

    /**
     * Display the seller Request form view.
     *
     * @return \View\Site
     */
    public function showRequestForm()
    {
        // checking if seller sign up is enabled and if not, notifies in the user panel
        if (preference('vendor_signup') != '1') {
            $response = ['status' => 'fail', 'message' => __('Seller sign up is temporarily unavailable. Please try again later.')];
            $this->setSessionValue($response);

            return redirect()->back();
        }

        if (auth()->user()->role()->slug == 'super-admin' || auth()->user()->role()->slug == 'vendor-admin') {
           return redirect()->route('site.index');
        }
        return view('site.vendor.sellerRequestForm');
    }

    public function sellerRequestStore(SellerRequest $request)
    {
        if (preference('vendor_signup') != '1') {
            abort(404);
        }

        $response = $this->messageArray(__('Invalid Request'), 'fail');
        $request['password'] = \Hash::make($request->password);

        try {
            \DB::beginTransaction();

            $data['vendorData'] = $request->only('name', 'email', 'phone', 'formal_name', 'website', 'status');
            $vendorId = (new Vendor)->store($data);
            $request['vendor_id'] = $vendorId;
            $data = $request->only('vendor_id', 'email', 'website', 'alias', 'phone', 'address', 'country', 'state', 'city', 'description');
            $data['name'] = $request->shop_name;
            (new Shop)->store($data);

            // Store user information
            $id = Auth::user()->id;

            if (!empty($id)) {
                $roleId = Role::where('slug', 'vendor-admin')->first()->id;
                $roles = ['user_id' => $id, 'role_id' =>  $roleId];

                if (!empty($roles)) {
                    (new RoleUser)->update($roles);
                }

                $request['user_id'] = $id;
                (new VendorUser)->store($request->only('vendor_id', 'user_id', 'status'));
                (new SellerRequestMailService)->send($request);
            }
            \DB::commit();
            $response = $this->messageArray(__('The :x has been successfully submitted.', ['x' => __('Vendor request')]), 'success');
        } catch (\Exception $e) {
            \DB::rollBack();
            $response['status'] = 'fail';
            $response['message'] = __('Something went wrong, please try again.');
            $this->setSessionValue($response);
            return redirect()->back();
        }
        $this->setSessionValue($response);
        return redirect()->route('site.dashboard');
    }

    /**
     * Opt form
     *
     * @return vendor otp form
     */
    public function otpForm()
    {
        $user = Session::get('coolorca-seller');
        if ($user) {
            $data['user'] = User::find($user->id);
        }
        if (isset($data['user']) && !empty($data['user']) && empty($data['user']->email_verified_at)) {
            return view('site.vendor.otp', $data);
        }

        return redirect()->route('site.signInView');
    }

    /**
     * showResetForm method
     * @param string $tokens
     * @return show reset password page view
     */
    public function otpVerification(Request $request)
    {
        if (empty($request->token)) {
            return redirect()->back()->withErrors(['otp' => __("The OTP field is required.")]);
        }

        $user = User::where('activation_otp', $request->token)->whereEmail($request->email)->first();
        if (empty($user)) {
            $response['message'] = __('Your OTP is invalid.');
            return redirect()->back()->withErrors(['otp' => __('Your OTP is invalid.')]);
        }

        $user->update(['activation_otp' => null, 'activation_code' => null, 'status' => 'Active', 'email_verified_at' => now()]);
        (new SellerRequestMailService)->send($user);
//        Session::forget('coolorca-seller');
        return redirect()->route('site.seller.information');
    }


    /**
     * seller Verification
     *
     * @param $code
     * @return $msg
     */
    public function verification($code)
    {
        $user = User::where('activation_code', $code)->first();
        if (empty($user)) {
            $msg = __('Invalid Request');
            return $this->login($msg);
        } else if ($user->status == 'Active') {
            $msg = __('This account is already activated.');
            return $this->login($msg);
        }

        (new User)->updateUser(['status' => 'Active', 'activation_code' => NULL, 'activation_otp' => NULL, 'email_verified_at' => now()], $user->id);
        $msg = __('Your account is activated, please login.');
        (new SellerRequestMailService)->send($user);
        Session::forget('coolorca-seller');
        return $this->login($msg);
    }

    /**
     * @return login page view
     */
    public function login($verifyMsg = null)
    {
        if (session()->get('prev1') == session()->get('prev3')) {
            return redirect('/admin')->with('loginRequired', true);
        }
        if (isset(Auth::user()->id)) {
            return back();
        }
        if (!is_null($verifyMsg)) {
            return redirect('/admin')->with('loginRequired', true)->with('verifyMsg', $verifyMsg);
        }

        return back()->with('loginRequired', true);
    }


    /**
     * Re-send vendor verification code
     * @param Request $request
     * return $response;
     */
    public function resendVerificationCode(Request $request)
    {
        $data['activation_code'] = Str::random(10);
        $data['activation_otp'] = random_int(1111, 9999);

        $user = User::where('email', $request->email)->first();

        $result = (new User)->updateUser($data, $user->id);
        $result = User::find($user->id);
        (new BeASellerMailService)->send($result);
        return true;
    }

    /**
     * @param Request $request
     * @return JsonResponseAlias
     * @throws \JsonException
     */
    public function verifyTaxNum(Request $request): JsonResponseAlias
    {
        $comNum = $request->input('com_n');
        $taxNum = $request->input('tax_n');

        if (isset($taxNum) && $taxNum !== '0') {
            $endpoint = "https://api.vatsense.com/1.0/validate?vat_number=$taxNum";
            $apikey = getenv('VAT_SENSE_API_KEY');
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $endpoint);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_setopt($ch, CURLOPT_USERPWD, 'user:'.$apikey);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            header('Content-Type: application/json');
            $responseData = json_decode($response, true, 512, JSON_THROW_ON_ERROR);
            if ($httpCode === 200) {
                return response()->json(['result' => __('Verified')]);
            }
            if ($httpCode === 404) {
                return response()->json(['result' => __('Not found company by the number')]);
            }
            if ($httpCode === 412) {
                return response()->json(['result' => $responseData['error']['title']]);
            }
            return response()->json(['result' => __('Not found company with the VAT')]);

        } elseif (isset($comNum)) {
            $apiKey = base64_encode(getenv('COMPANIES_HOUSE_API_KEY'));
            $url = "https://api.company-information.service.gov.uk/company/$comNum";
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Authorization: Basic $apiKey",
            ]);
            curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200) {
                return response()->json(['result' => __('Verified')]);
            }
            if ($httpCode === 404) {
                return response()->json(['result' => __('Not found company by the number')]);
            }
            return response()->json(['result' => __('Error! Notify us, please')]);
        }
        return response()->json(['result' => __('You must enter Registration number or VAT')]);
    }
}
