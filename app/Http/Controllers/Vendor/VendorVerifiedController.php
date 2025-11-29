<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Storage;
use App\Models\{ VendorVerified};
use Excel, DB;

class VendorVerifiedController extends Controller

 {
     public function verify(Request $request)
     {
         $vendor = Auth::user()->vendors()->first();

         $request->validate([
             'image' => 'required',
             'vendor_id' => ['exists:vendors,id'],
         ]);

          VendorVerified::create([
              'image' => $this->uploadImage($request),
              'vendor_id' => $vendor->id,
         ]);

         return redirect()->route('vendor.profile')->with('success', 'Documents have been sent successfully.');
     }

    public function edit($id)
    {

        $vendor_verified = VendorVerified::find($id);

        return view('vendor.profile.kyc_edit', compact('vendor_verified'));
    }

    public function update(Request $request)
    {
        $vendor_verified = VendorVerified::find($request->input('id'));
        $request->validate([
            'image' => 'required',
        ]);
        $image = $this->uploadImage($request);
        $vendor_verified->update([
            'image' => empty($image) ? $vendor_verified->image : $image,
        ]);

        return redirect()->route('vendor.profile')->with('success', 'Changes saved!');
    }

    private function uploadImage(Request $request)
    {

        if (!$request->file('image')) {
            return '';
        }
        $path = $request->file('image')->store('vendor_verified', 'public');
        return Storage::url('app/public/'.$path);
    }

 }
