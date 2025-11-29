<?php

namespace App\Http\Controllers;

use App\DataTables\BrandListDataTable;
use App\DataTables\RequestBrandListDataTable;
use App\DataTables\VerifiedBrandListDataTable;
use App\Events\RecordDeleted;
use App\Exports\BrandListExport;
use App\Http\Controllers\Controller;
use App\Services\Brand\BrandService;
use App\Models\{Brand, BrandRequest, BrandVendor, BrandVerified};
use Illuminate\Http\Request;
use Excel;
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
    public function index(BrandListDataTable $dataTable)
    {
        $vendor = auth()->user()->vendors->first();
        $vendor_id = $vendor->id;
        $data['count_brand_verify'] = BrandRequest::where('verify', '!=', 1)->whereHas('brand', function ($query) use ($vendor_id) {
                $query->whereNot('vendor_id', $vendor_id);
            })->count();
        $data['count_brand_request'] = BrandRequest::where('verify', '!=', 1)->whereHas('brand', function ($query) use ($vendor_id) {
            $query->where('vendor_id', $vendor_id);
        })->count();
        return $dataTable->render('admin.brands.index', $data);
    }

    public function indexVerified(VerifiedBrandListDataTable $dataTable)
    {
        $vendor = auth()->user()->vendors->first();
        $vendor_id = $vendor->id;
        $data['count_brand_request'] = BrandRequest::where('verify', '!=', 1)->whereHas('brand', function ($query) use ($vendor_id) {
            $query->where('vendor_id', $vendor_id);
        })->count();
        $data['count_brand_verify'] = BrandRequest::where('verify', '!=', 1)->whereHas('brand', function ($query) use ($vendor_id) {
            $query->whereNot('vendor_id', $vendor_id);
        })->count();
        return $dataTable->render('admin.brands.verify', $data);
    }

    public function indexRequest(RequestBrandListDataTable $dataTable)
    {
        $vendor = auth()->user()->vendors->first();
        $vendor_id = $vendor->id;
        $data['count_brand_request'] = BrandRequest::where('verify', '!=', 1)->whereHas('brand', function ($query) use ($vendor_id) {
            $query->where('vendor_id', $vendor_id);
        })->count();
        $data['count_brand_verify'] = BrandRequest::where('verify', '!=', 1)->whereHas('brand', function ($query) use ($vendor_id) {
            $query->whereNot('vendor_id', $vendor_id);
        })->count();
        return $dataTable->render('admin.brands.request', $data);
    }

    /**
     * Brand create
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function create()
    {
        return view('admin.brands.create');
    }

    /**
     * Store Brand
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $response = $this->messageArray(__('Invalid Request'), 'fail');
        if ($request->isMethod('post')) {
            $validator = Brand::storeValidation($request->all());
            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }
            $brandId = (new Brand)->store($request->only('name', 'description', 'status'));

            $response = $this->messageArray(__('The :x has been successfully saved.', ['x' => __('Brand')]), 'success');
        }
        $this->setSessionValue($response);
        return redirect()->route('brands.index');
    }

    /**
     * Edit Brand
     * @param $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit($id)
    {
        $brand = Brand::getAll()->where('id', $id)->first();
        if (empty($brand)) {
            $response = $this->messageArray(__(':x does not exist.', ['x' => __('Brand')]), 'fail');
            $this->setSessionValue($response);
            return redirect()->route('brands.index');
        }
        $data['brands'] = $brand;

        return view('admin.brands.edit', $data);
    }

    public function editVerify(Request $request, $id)
    {
        $brand = Brand::getAll()->where('id', $id)->first();
        if (empty($brand)) {
            $response = $this->messageArray(__(':x does not exist.', ['x' => __('Brand')]), 'fail');
            $this->setSessionValue($response);
            return redirect()->route('brands.index');
        }
        $data['brand_request'] = BrandRequest::where('id', $request->brand_request_id)->first();

        $data['files'] = BrandVerified::where('brand_id', $id)->where('vendor_id', $data['brand_request']->vendor_id)->get();

        $data['brands'] = $brand;

        return view('admin.brands.edit_verify', $data);
    }

    public function editVerifyRequest(Request $request, $id)
    {
        $brand = Brand::getAll()->where('id', $id)->first();
        if (empty($brand)) {
            $response = $this->messageArray(__(':x does not exist.', ['x' => __('Brand')]), 'fail');
            $this->setSessionValue($response);
            return redirect()->route('brands.index');
        }
        $data['brand_request'] = BrandRequest::where('id', $request->brand_request_id)->first();
        $data['files'] = BrandVerified::where('brand_id', $id)->where('vendor_id', $data['brand_request']->vendor_id)->get();
        $data['brands'] = $brand;
        return view('admin.brands.request_verify', $data);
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
        return redirect()->route('brands.index');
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
        return redirect()->route('brands.index');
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
            view('admin.brands.list_pdf', $data),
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

    public function showImage($filename)
    {
        return $this->brandService->showImageService($filename);
    }

    public function showFile($filename)
    {
        return $this->brandService->showFileService($filename);
    }

    public function brandVerify($id)
    {
        try {
            $brand = Brand::findOrFail($id);
            $brand_request = BrandRequest::where('brand_id', $id)
                ->where('vendor_id', $brand->vendor_id)
                ->first();
            if ($brand->verify == 2 ){
                $brand->verify = $brand->verify === 2 ? 1 : 2;
                $brand->status = $brand->status === 'Inactive' ? 'Active' : 'Inactive';
                $brand->save();
            }
            else{
                $brand->verify = $brand->verify === 0 ? 1 : 0;
                $brand->status = $brand->status === 'Inactive' ? 'Active' : 'Inactive';
                $brand->save();
            }
            if ($brand_request->verify == 2 ){
                $brand_request->verify = $brand_request->verify === 2 ? 1 : 2;
                $brand_request->save();
            }
            else{
                $brand_request->verify = $brand_request->verify === 0 ? 1 : 0;
                $brand_request->save();
            }

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function brandNotVerify($id)
    {
        try {
            $brand = Brand::findOrFail($id);
            $brand_request = BrandRequest::where('brand_id', $id)
                ->where('vendor_id', $brand->vendor_id)
                ->first();
            $brand_request->verify = 2;
            $brand->verify = 2;
            $brand->status =  'Inactive';
            $brand->save();
            $brand_request->save();
            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function brandRequestYes(Request $request, $id)
    {
        try {
            $brand = Brand::findOrFail($id);
            $brand_request = BrandRequest::findOrFail($request->brand_request_id);
            $vendor_id = $brand->brandVerified()->first()->vendor_id;
             $brand_vendor = BrandVendor::where('brand_id', $id,)
                 ->where('vendor_id', $vendor_id,)->first();
            $brand_request->verify = 1;
            $brand_vendor->verify = 1;
            $brand_vendor->save();
            $brand_request->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

    public function brandRequestNot(Request $request, $id)
    {
        try {
            $brand = Brand::findOrFail($id);
            $brand_request = BrandRequest::findOrFail($request->brand_request_id);
            $vendor_id = $brand->brandVerified()->first()->vendor_id;
            $brand_vendor = BrandVendor::where('brand_id', $id,)
                ->where('vendor_id', $vendor_id,)->first();
            $brand_vendor->verify = 2;
            $brand_request->verify = 2;
            $brand_request->save();
            $brand_vendor->save();

            return redirect()->back()->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }

//    public function brandRequestNot($id)
//    {
//        if ($this->brandService->handleBrandRequest($id)) {
//            return redirect()->back()->with('success', 'Status changed successfully');
//        } else {
//            return redirect()->back()->with('error', 'Vendor not found');
//        }
//    }

    public function brandRequestDelete($id)
    {
        try {
            $brand = Brand::findOrFail($id);
            $vendor_id = $brand->brandVerified()->first()->vendor_id;
            $brand_vendor = BrandVendor::where('brand_id', $id)
                ->where('vendor_id', $vendor_id)->first();
            if ($brand_vendor) {
                $brand_vendor->delete();
            }
            $brand_verifieds = BrandVerified::where('brand_id', $id)
                ->where('vendor_id',$vendor_id )->get();
            if ($brand_verifieds)
            {
                foreach ($brand_verifieds as $brand_verified)
                {
                    $filePath = 'public/files/' . $brand_verified->file_name;

                    Storage::delete($filePath);
                    $brand_verified->delete();

                }
            }

            return redirect()->route('request.brands.index')->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }
}
