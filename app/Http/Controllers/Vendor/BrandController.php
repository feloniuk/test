<?php

namespace App\Http\Controllers\Vendor;

use App\DataTables\BrandListDataTable;
use App\DataTables\VendorBrandListDataTable;
use App\Exports\BrandListExport;
use App\Http\Controllers\Controller;
use App\Services\Brand\BrandService;
use App\Models\{Brand, BrandRequest, BrandVendor, BrandVerified, User};
use Illuminate\Http\Request;
use Excel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    protected $brandService;

    public function __construct(BrandService $brandService)
    {
        $this->brandService = $brandService;
    }
    /**
     * Brand List
     * @param BrandListDataTable $dataTable
     * @return mixed
     */
    public function index(VendorBrandListDataTable $dataTable)
    {
        return $dataTable->render('vendor.brands.index');
    }

    /**
     * Brand create
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function create()
    {
        return view('vendor.brands.create');
    }

    public function requestBrand()
    {
        $super_admin = User::whereHas('roles', function ($query) {
            $query->where('slug', 'super-admin');
        })->first();
        $vendor = $super_admin->vendors->first();
        $vendor_id = $vendor->id;
        $brands = Brand::where('vendor_id', $vendor_id)->get();
        return view('vendor.brands.request_brand', compact('brands'));
    }

    /**
     * Store Brand
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        $vendor = $user->vendors->first();

        $response = $this->messageArray(__('Invalid Request'), 'fail');
        if ($request->isMethod('post')) {
            $validator = Brand::storeValidation($request->all());
            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }
            $brandData = $request->only('name', 'description', 'status');
            $brandData['vendor_id'] = $vendor->id;
            if ($user->role()->slug == 'super-admin')
            {
                $brandData['status'] = 'Active';
            }
            $brandId = (new Brand)->store($brandData);
            $response = $this->messageArray(__('The :x has been successfully saved.', ['x' => __('Brand')]), 'success');
        }
        $this->setSessionValue($response);
        if ($user->role()->slug == 'super-admin')
        {
            return redirect()->route('vendor.brands.index');
        }else
        {
            return redirect()->route('vendor.brands.edit', ['id' => $brandId]);
        }
    }

    /**
     * Edit Brand
     * @param $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit($id)
    {
        $super_admin = User::whereHas('roles', function ($query) {
            $query->where('slug', 'super-admin');
        })->first();
        $vendor_admin = $super_admin->vendors->first();
        $vendor = auth()->user()->vendors->first();
        $brand = Brand::getAll()->where('id', $id)->first();
        if (empty($brand)) {
            $response = $this->messageArray(__(':x does not exist.', ['x' => __('Brand')]), 'fail');
            $this->setSessionValue($response);
            return redirect()->route('vendor.brands.index');
        }
        $data['vendor'] = $vendor;
        $data['vendor_admin_id'] = $vendor_admin->id;
        $data['files'] = BrandVerified::where('brand_id', $id)->get();
        $data['brands'] = $brand;
        $data['brand_request'] = BrandRequest::where('brand_id', $id)
            ->where('vendor_id',$vendor->id)->first();
        return view('vendor.brands.edit', $data);
    }

    /**
     * Update Brand
     * @param Request $request
     * @param $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $response = $this->messageArray(__('Invalid Request'), 'fail');
        if ($request->isMethod('post')) {
            $result = $this->checkExistence($id, 'brands');
            if ($result['status'] === true) {
                $validator = Brand::updateValidation($request->all(), $id);
                if ($validator->fails()) {
                    return back()->withErrors($validator)->withInput();
                }
                if ((new Brand)->updateBrand($request->only('name',  'description', 'status'), $id)) {
                    $response = $this->messageArray(__('The :x has been successfully saved.', ['x' => __('Brand')]), 'success');
                }
            } else {
                $response['message'] = $result['message'];
            }
        }
        $this->setSessionValue($response);
        return redirect()->route('vendor.brands.index');
    }

    /**
     * Remove Brand
     * @param Request $request
     * @param $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request, $id)
    {
        $response = $this->messageArray(__('Invalid Request'), 'fail');
        if ($request->isMethod('post')) {
            $result = $this->checkExistence($id, 'brands');
            if ($result['status'] === true) {
                $response = (new Brand)->remove($id);
            } else {
                $response['message'] = $result['message'];
            }
        }

        $this->setSessionValue($response);
        return redirect()->route('vendor.brands.index');
    }

    /**
     * Brand list pdf
     * @return html static page
     */
    public function pdf()
    {
        $data['brands'] = Brand::getAll();

        return printPDF(
            $data,
            'brands_lists' . time() . '.pdf',
            'admin.brands.list_pdf',
            view('vendor.brands.list_pdf', $data),
            'pdf'
        );
    }

    /**
     * Brand list csv
     * @return html static page
     */
    public function csv()
    {
        return Excel::download(new BrandListExport(), 'brands_lists' . time() . '.csv');
    }

    public function editUploadFiles(Request $request)
    {
        $vendor = auth()->user()->vendors->first();

        try {
            \DB::beginTransaction();
            if ($request->hasFile('files')) {
                $uploadedFiles = $request->file('files');

                foreach ($uploadedFiles as $file) {
                    $fileName = uniqid() . '.' . $file->getClientOriginalExtension();

                    $file->storeAs('public/files', $fileName);

                    $fileModel = new BrandVerified();
                    $fileModel->brand_id = $request->brand_id;
                    $fileModel->vendor_id = $vendor->id;
                    $fileModel->file_name = $fileName;
                    $fileModel->path = '/storage/app/public/files/' . $fileName;
                    $fileModel->save();

                }

                \DB::commit();

                return redirect()->back()->with('success', 'Request sent successfully');
            } else {
                Session::flash('fail', 'You have already made a request for this brand.');

                return redirect()->back();

            }
        } catch (\Exception $e) {
            \DB::rollBack();
            $response['status'] = 'fail';
            $response['message'] = __('Failed! You have already made a request for this brand.');
            $this->setSessionValue($response);
            return redirect()->back();

        }
    }

    public function uploadFiles(Request $request)
    {
        $vendor = auth()->user()->vendors->first();
        $brand = Brand::findOrFail($request->brand_id);

        try {
            \DB::beginTransaction();
        if ($request->hasFile('files') && !BrandRequest::where('name', $brand->name)->where('vendor_id', $vendor->id)->exists()) {
            $uploadedFiles = $request->file('files');

            foreach ($uploadedFiles as $file) {
                $fileName = uniqid() . '.' . $file->getClientOriginalExtension();

                $file->storeAs('public/files', $fileName);

                $fileModel = new BrandVerified();
                $fileModel->brand_id = $request->brand_id;
                $fileModel->vendor_id = $vendor->id;
                $fileModel->file_name = $fileName;
                $fileModel->path = '/storage/app/public/files/' . $fileName;
                $fileModel->save();
            }

            BrandRequest::create([
                'name' => $brand->name,
                'vendor_id' => $vendor->id,
                'brand_id' => $request->brand_id,
                'description' => $brand->description,
                'status' => $brand->status,
                'verify' => 0,
                'created_at' => now(),
            ]);

            BrandVendor::create([
                'brand_id' => $request->brand_id,
                'vendor_id' => $vendor->id,
                'created_at' => now(),
            ]);

            \DB::commit();

            return redirect()->back()->with('success', 'Request sent successfully');
        } else {
            Session::flash('fail', 'You have already made a request for this brand.');

            return redirect()->back();

        }
        } catch (\Exception $e) {
            \DB::rollBack();
            $response['status'] = 'fail';
            $response['message'] = __('Failed! You have already made a request for this brand.');
            $this->setSessionValue($response);
            return redirect()->back();

        }
    }

    public function showImage($filename)
    {
        return $this->brandService->showImageService($filename);

    }

    public function showFile($filename)
    {
        return $this->brandService->showFileService($filename);

    }

        public function brandRequestDeleteAll($id)
    {
        if ($this->brandService->brandRequestDeleteService($id)) {
            return redirect()->back()->with('success', 'Status changed successfully');
        } else {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function deleteFile($filename)
    {
        $brand_verified = BrandVerified::where('file_name', $filename)->first();
        Storage::disk('public')->delete('/files/' . $filename);
        $brand_verified->delete();
        return redirect()->back()->with('success', 'File deleted successfully.');
    }
}
