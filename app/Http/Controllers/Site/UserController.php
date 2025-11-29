<?php

namespace App\Http\Controllers\Site;

use App\Models\Address;
use App\Models\Country;
use Auth;
use Hash;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Activitylog\Models\Activity;
use App\Services\UserAgentParserService;

class UserController extends Controller
{
    /**
     * Edit
     * @return \Illuminate\Contracts\View\View
     */
    public function edit()
    {
        $data['user'] = User::getAll()->where('id', Auth::user()->id)->first();
        return view('site.user.edit', $data);
    }

    /**
     * Update
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Routing\Redirector
     */
    public function update(Request $request)
    {
        $response = ['status' => 'fail', 'message' => __('Invalid Request')];
        if ($request->isMethod('post')) {
            $request->merge(['phone' => removeSymbols([' ', "(", ")"], $request->phone)]);

            $result = $this->checkExistence(Auth::user()->id, 'users');
            if ($result['status'] === true) {
                $validator = User::siteUpdateValidation($request->all(), Auth::user()->id);

                if ($validator->fails()) {
                    return back()->withErrors($validator)->withInput();
                }
                if ((new user)->updateUser($request->only('name', 'email', 'phone', 'birthday', 'address', 'gender'), Auth::user()->id)) {
                    $response = ['status' => 'success', 'message' => __('Your information has been successfully saved.')];
                }

            } else {
                $response['message'] = $result['message'];
            }
        }

        $this->setSessionValue($response);
        return redirect()->route('site.userProfile');
    }

    /**
     * Setting
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function setting()
    {
        $parsedUA = (new UserAgentParserService())->parse(request()->header('user-agent'));
        $data['addresses'] = Address::getAll()->where('user_id', Auth::user()->id);
        $data['countries'] = Country::getAll();

        return view('site.user.setting', $parsedUA, $data);
    }

    /**
     * Edit
     * @return \Illuminate\Contracts\View\View
     */
    public function editPassword()
    {
        return view('site.user.edit-password');
    }

    /**
     * Update password
     * @param Request $request
     * @return \Illuminate\Routing\Redirector
     */
    public function updatePassword(Request $request)
    {
        $data = ['status' => 'fail', 'message' => __('Invalid Request')];
            $response = $this->checkExistence(Auth::user()->id, 'users', ['getData' => true]);
            if ($response['status'] === true) {
                $validator = User::siteUpdatePasswordValidation($request->all());
                if ($validator->fails()) {
                    return back()->withErrors($validator)->withInput();
                }
                if (!Hash::check($request->old_password, $response['data']->password)) {
                    $data['message'] = __('Old password is wrong.');
                    $this->setSessionValue($data);
                    return back();
                }
                $request['password'] = \Hash::make(trim($request->new_password));

                if ((new User)->siteUpdatePassword($request->only('password'), Auth::user()->id)) {
                    $data = ['status' => 'success', 'message' => __('The :x has been successfully saved.', ['x' => __('Password')])];
                } else {
                    $data['message'] = __('Nothing is updated.');
                }
            } else {
                $data['message'] = $response['message'];
            }

        $this->setSessionValue($data);
        return back();
    }

    /**
     * Delete
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {

        if (auth()->user()->role()->slug == 'super-admin') {
            return back()->withFail(__("Admin account can't be deleted."));
        }
        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->withFail(__('Password does not match'));
        }
        if (User::where('id', \Auth::user()->id)->update(['status' => 'Deleted'])) {
            Auth::guard('user')->logout();
            return redirect()->route('site.index')->withSuccess(__('The :x has been successfully deleted.', ['x' => __('Account')]));
        }

        return back()->withFail(__('Something went wrong, please try again.'));
    }

    /**
     * Delete Image
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function removeImage()
    {
        if ((new User)->removeProfileImage()) {
            return back()->withSuccess(__('Profile image remove successfully.'));
        }

        return back()->withFail(__('Profile image remove fail.'));
    }

    /**
     * Distinct User Activity
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function activity()
    {
        $idArray = [];
        $lastLogins = \DB::table(config('activitylog.table_name'))
            ->select(\DB::raw('MAX(id) as id'))
            ->where('causer_id', auth()->id())
            ->where('log_name', 'user login')
            ->where('description', 'LIKE', '%successful%')
            ->groupBy(['properties->ip_address', 'properties->browser'])->get();

        foreach ($lastLogins as $lastLogin){
            $idArray[] = $lastLogin->id;
        }

        $userActivities = \DB::table(config('activitylog.table_name'))
            ->select(\DB::raw('id, properties, created_at'))
            ->whereIn('id', $idArray)
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return view('site.user.activity', compact('userActivities'));
    }
}
