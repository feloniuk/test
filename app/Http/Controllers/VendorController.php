<?php

namespace App\Http\Controllers;

use App\DataTables\StaffVendorListDataTable;
use App\DataTables\TrashVendorListDataTable;
use App\DataTables\VendorVerifiedDataTable;
use Illuminate\Http\Request;
use App\DataTables\VendorListDataTable;
use App\Exports\VendorListExport;
use App\Http\Controllers\Controller;
use App\Services\Mail\UserMailService;
use Modules\Shop\Http\Models\Shop;
use Modules\Commission\Http\Models\Commission;
use App\Http\Resources\AjaxSelectSearchResource;
use Illuminate\Support\Facades\Session;
use App\Http\Requests\Admin\{
    StoreVendorRequest,
    UpdateVendorRequest
};
use App\Models\{Product, Role, User, Vendor, VendorVerified};
use Excel, Str;

class VendorController extends Controller
{
    /**
     * Constructor
     * @param EmailController $email
     */
    public function __construct(EmailController $email)
    {
        $this->email = $email;
    }

    /**
     * Vendor List
     * @param VendorListDataTable $dataTable
     * @return mixed
     */
    public function index(VendorListDataTable $dataTable)
    {

        return $dataTable->render('admin.vendors.index');
    }

    public function indexTrash(TrashVendorListDataTable $dataTable)
    {

        return $dataTable->render('admin.vendors.index_trash');
    }

    public function vendorStaff(StaffVendorListDataTable $dataTable)
    {

        return $dataTable->render('admin.vendors.index_staff');
    }
    public function vendorVerified()
    {
        $data['verifieds'] = VendorVerified::orderByDesc('vendor_id')->get();
        return view('admin.vendors.kyc_index', $data);

    }

    /**
     * Vendor create
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function create()
    {
        $data['roles'] = Role::getAll()->where('type', 'vendor');
        $data['commission'] = Commission::getAll()->first();

        return view('admin.vendors.create', $data);
    }

    /**
     * Store vendor
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreVendorRequest $request)
    {
        $response = $this->messageArray(__('Invalid Request'), 'fail');


        try {
            \DB::beginTransaction();

            $vendorId = (new Vendor)->store($request->vendor_data);
            $request['vendor_id'] = $vendorId;
            $alias = cleanedUrl($request->alias);
            $request->merge(['alias' => $alias]);
            (new Shop)->store($request->only('vendor_id', 'name', 'email', 'website', 'alias', 'phone', 'address'));

            // Store user information
            $id = (new User)->store($request->only('name', 'email', 'password', 'activation_code', 'status'));

            if (empty($id)) {
                \DB::rollBack();
            }

            $user = User::find($id);
            $user->roles()->sync($request->role_ids);
            $user->vendors()->sync($vendorId);

            if (isset($request->send_mail) && $request->status != 'Inactive' && !empty($request['email'])) {
                $emailResponse = (new UserMailService)->send($request);

                if ($emailResponse['status'] == false) {
                    \DB::rollBack();
                }
            }

            \DB::commit();
            $response = $this->messageArray(__('The :x has been successfully saved.', ['x' => __('Vendor')]), 'success');

        } catch (\Exception $e) {
            \DB::rollBack();
            $response['status'] = 'fail';
            $response['message'] = $e->getMessage();
        }

        $this->setSessionValue($response);

        return redirect()->route('vendors.index');
    }

    /**
     * Edit vendor
     * @param $id
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit(Request $request, $id)
    {
        $vendor = Vendor::getAll()->where('id', $id)->first();

        if (empty($vendor)) {
            $response = $this->messageArray(__(':x does not exist.', ['x' => __('Vendor')]), 'fail');
            $this->setSessionValue($response);
            return redirect()->route('vendors.index');
        }

        $data['commission'] = Commission::getAll()->first();
        $data['vendors'] = $vendor;
        $data['shops'] = Shop::getAll()->where('vendor_id', $id);
        $data['shop_exist'] = isset($request->shop) && !empty($request->shop) ? $request->shop : null;

        return view('admin.vendors.edit', $data);
    }

    /**
     * Update Vendor
     * @param Request $request
     * @param $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateVendorRequest $request, $id)
    {
        $response = $this->messageArray(__('Invalid Request'), 'fail');
        $result = $this->checkExistence($id, 'vendors');

        if ($result['status'] === false) {
            $response['message'] = $result['message'];
            $this->setSessionValue($response);
            return redirect()->route('vendors.index');
        }

        (new Vendor)->updateVendor($request->data, $id);
        $response = $this->messageArray(__('The :x has been successfully saved.', ['x' => __('Vendor')]), 'success');
        $this->setSessionValue($response);

        if ($request->shop) {
            return redirect()->route('shop.index');
        }

        return redirect()->route('vendors.index');
    }

    /**
     * Remove Vendor
     * @param Request $request
     * @param $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request, $id)
    {
        $vendor = Vendor::find($id);
        $user = $vendor->userList->first();
        $shop = $vendor->shop;


        $response = $this->messageArray(__('Invalid Request'), 'fail');

        if ($request->isMethod('post')) {
            $result = $this->checkExistence($id, 'vendors');

            if ($result['status'] === true) {

                $products = Product::where('vendor_id', $id)->get();
                foreach ($products as $product) {
                    $product->delete();
                }
                $shop->status = 'Deleted';
                $vendor->status = 'Deleted';
                $user->status = 'Deleted';
                $shop->save();
                $vendor->save();
                $user->save();
                $shop->delete();
                $vendor->delete();
                $user->delete();

            } else {
                $response['message'] = $result['message'];
            }
        }
        return redirect()->route('vendors.index')->with('success', __('Vendor successfully removed.'));
    }

    public function forceDelete(Request $request, $id)
    {
        $vendor = Vendor::withTrashed()->find($id);
        $user = $vendor->userList->first();
        $shop = $vendor->shopTrash;

        $response = $this->messageArray(__('Invalid Request'), 'fail');

        if ($request->isMethod('post')) {
            $result = $this->checkExistence($id, 'vendors');

            if ($result['status'] === true) {

                $shop->forceDelete();
                $vendor->forceDelete();
                $user->forceDelete();

            } else {
                $response['message'] = $result['message'];
            }
        }
        return redirect()->route('vendors.index.trash')->with('success', __('Vendor successfully removed.'));
    }


    public function restoreSeller($id)
    {
        $vendor = Vendor::withTrashed()->find($id);
        $user = $vendor->userList->first();
        $shop = $vendor->shopTrash;


        if (!$vendor) {
            return response()->json(['message' => 'Vendor not found'], 404);
        }
        $shop->status = 'Active';
        $vendor->status = 'Active';
        $user->status = 'Active';
        $shop->save();
        $vendor->save();
        $user->save();
        $user->restore();
        $vendor->restore();
        $shop->restore();

        return redirect()->back()->with('success', __('Vendor restored successfully.'));
    }
    /**
     * Vendor list pdf
     * @return html static page
     */
    public function pdf()
    {
        $data['vendors'] = Vendor::getAll();

        return printPDF($data, 'vendors_lists' . time() . '.pdf', 'admin.vendors.list_pdf', view('admin.vendors.list_pdf', $data), 'pdf');
    }

    /**
     * Vendor list csv
     * @return html static page
     */
    public function csv()
    {
        return Excel::download(new VendorListExport(), 'vendor_lists' . time() . '.csv');
    }

    /**
     * Find vendors
     *
     * @param Request $request
     * @return json
     */
    public function findVendor(Request $request)
    {
        $vendors = Vendor::whereLike('name', $request->q)->limit(10)->get();
        return AjaxSelectSearchResource::collection($vendors);
    }

    public function c_p_c()
    {
        if (!g_e_v()) {
            return true;
        }
        if (!g_c_v()) {
            try {
                $d_ = g_d();
                $e_ = g_e_v();
                $e_ = explode('.', $e_);
                $c_ = md5($d_ . $e_[1]);
                if ($e_[0] == $c_) {
                    p_c_v();
                    return false;
                }
                return true;
            } catch (\Exception $e) {
                return true;
            }
        }
        return false;
    }

    public function idVerify($id)
    {
        try {
            $vendor = Vendor::findOrFail($id);
if ($vendor->id_verified == 2 ){
    $vendor->id_verified = $vendor->id_verified === 2 ? 1 : 2;
    $vendor->save();
}
else{
    $vendor->id_verified = $vendor->id_verified === 0 ? 1 : 0;
    $vendor->save();
}
            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function idNotVerify($id)
    {
        try {
            $vendor = Vendor::findOrFail($id);

            $vendor->id_verified = 2;
            $vendor->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }


    public function phoneVerify($id)
    {
        try {
            $vendor = Vendor::findOrFail($id);

            if ($vendor->phone_verified == 2 ){
                $vendor->phone_verified = $vendor->phone_verified === 2 ? 1 : 2;
                $vendor->save();
            }
            else{
                $vendor->phone_verified = $vendor->phone_verified === 0 ? 1 : 0;
                $vendor->save();
            }

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function phoneNotVerify($id)
    {
        try {
            $vendor = Vendor::findOrFail($id);

            $vendor->phone_verified = 2;
            $vendor->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function addressVerify($id)
    {
        try {
            $vendor = Vendor::findOrFail($id);

            if ($vendor->address_verified == 2 ){
                $vendor->address_verified = $vendor->address_verified === 2 ? 1 : 2;
                $vendor->save();
            }
            else{
                $vendor->address_verified = $vendor->address_verified === 0 ? 1 : 0;
                $vendor->save();
            }
            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function addressNotVerify($id)
    {
        try {
            $vendor = Vendor::findOrFail($id);

            $vendor->address_verified = 2;
            $vendor->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function certifikateVerify($id)
    {
        try {
            $vendor = Vendor::findOrFail($id);
            if ($vendor->certifikate_l == 2 ){
                $vendor->certifikate_l = $vendor->certifikate_l === 2 ? 1 : 2;
                $vendor->save();
            }
            else{
                $vendor->certifikate_l = $vendor->certifikate_l === 0 ? 1 : 0;
                $vendor->save();
            }
            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function certifikateNotVerify($id)
    {
        try {
            $vendor = Vendor::findOrFail($id);

            $vendor->certifikate_l = 2;
            $vendor->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }


    public function taxVerify($id)
    {
        try {
            $vendor = Vendor::findOrFail($id);

            if ($vendor->property_tax_receipt == 2 ){
                $vendor->property_tax_receipt = $vendor->property_tax_receipt === 2 ? 1 : 2;
                $vendor->save();
            }
            else{
                $vendor->property_tax_receipt = $vendor->property_tax_receipt === 0 ? 1 : 0;
                $vendor->save();
            }

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function taxNotVerify($id)
    {
        try {
            $vendor = Vendor::findOrFail($id);

            $vendor->property_tax_receipt = 2;
            $vendor->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function einVerify($id)
    {
        try {
            $vendor = Vendor::findOrFail($id);

            if ($vendor->irs_ein == 2 ){
                $vendor->irs_ein = $vendor->irs_ein === 2 ? 1 : 2;
                $vendor->save();
            }
            else{
                $vendor->irs_ein = $vendor->irs_ein === 0 ? 1 : 0;
                $vendor->save();
            }
            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function einNotVerify($id)
    {
        try {
            $vendor = Vendor::findOrFail($id);

            $vendor->irs_ein = 2;
            $vendor->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }
}
