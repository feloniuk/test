<?php

namespace App\Services\Brand;

use App\Models\Brand;
use App\Models\BrandRequest;
use App\Models\BrandVendor;
use App\Models\BrandVerified;
use Illuminate\Support\Facades\Storage;

class BrandService
{
    public function handleBrandRequest($id)
    {
        try {
            $brand = Brand::findOrFail($id);
            $vendor_id = $brand->brandVerified()->first()->vendor_id;
            $brand_vendor = BrandVendor::where('brand_id', $id)
                ->where('vendor_id', $vendor_id)->first();
            if ($brand_vendor) {
                $brand_vendor->delete();
            }

            return true;
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return false;
        }
    }

    public function showImageService($filename)
    {
        $file = BrandVerified::where('file_name', $filename)->first();

        if (!$file) {
            abort(404, 'Файл не найден');
        }

        $filePath = storage_path('app/public/files/' . $filename);

        if (!Storage::exists('public/files/' . $filename)) {
            abort(404, 'Файл не найден');
        }

        return response()->file($filePath, ['Content-Type' => 'image/jpeg/rtf/pdf']);
    }

    public function showFileService($filename)
    {
        $file = BrandVerified::where('file_name', $filename)->first();

        if (!$file) {
            abort(404, 'Файл не найден');
        }

        $filePath = storage_path('app/public/files/' . $filename);

        if (!Storage::exists('public/files/' . $filename)) {
            abort(404, 'Файл не найден');
        }

        $mimeType = Storage::mimeType('public/files/' . $filename);

        return response()->file($filePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    public function brandRequestDeleteService($id)
    {
        $vendor = auth()->user()->vendors->first();

        try {
//            $brand = Brand::findOrFail($id);
            $brand_request = BrandRequest::where('brand_id', $id)
                ->where('vendor_id', $vendor->id)->first();
            $brand_vendor = BrandVendor::where('brand_id', $id)
                ->where('vendor_id', $vendor->id)->first();
            if ($brand_vendor) {
                $brand_vendor->delete();
            }
            $brand_verifieds = BrandVerified::where('brand_id', $id)
                ->where('vendor_id',$vendor->id )->get();
            if ($brand_verifieds)
            {
                foreach ($brand_verifieds as $brand_verified)
                {
                    $filePath = 'public/files/' . $brand_verified->file_name;

                    Storage::delete($filePath);
                    $brand_verified->delete();

                }
            }
            $brand_request->delete();
            return redirect()->route('request.brands.index')->with('success', 'Status changed successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Vendor not found');
        }
    }
}
