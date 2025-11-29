<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\PolicyShipping;
use Illuminate\Http\Request;

class PolicyShippingController extends Controller
{
    public function edit($id)
    {
        $policy = PolicyShipping::find($id);
        return view('vendor.profile.policy_shipping', compact('policy'));
    }

    public function update(Request $request)
    {
        $policy = PolicyShipping::find($request->input('id'));
        $request->validate([
            'title' => 'required',
            'slug' => 'required',
            'description' => 'required',
        ]);

        $policy->update([
            'title' => $request->input('title'),
            'slug' => $request->input('slug'),
            'description' => $request->input('description'),
        ]);
        return redirect()->route('vendor.profile')->with('success', 'Changes saved!');


    }
}
