<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\{Packaging, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PackagingController extends Controller
{
    public function index()
    {
        $vendor = Auth::user()->vendors()->first();
        $packagings = Packaging::where('vendor_id', $vendor->id)->paginate(15);
        return view('vendor.packaging.index', compact('packagings'));
    }

    public function create()
    {
        $vendor = Auth::user()->vendors()->first();
        $packaging = new Packaging();
        $products = Product::where('vendor_id',$vendor->id)
            ->where('status', 'Published')
            ->get();

        return view('vendor.packaging.create', compact('packaging', 'products'));
    }

    private function uploadImage(Request $request)
    {

        if (!$request->file('image')) {
            return '';
        }
        $path = $request->file('image')->store('packaging', 'public');
        return Storage::url('app/public/'.$path);
    }

    public function store(Request $request)
    {
        $vendor = Auth::user()->vendors()->first();

        $request->validate([
            'name' => 'required',
            'width' => 'required',
            'height' => 'required',
            'depth' => 'required',
            'price' => 'required',
            'image' => 'required',
            'status' => 'required',
            'description' => 'required',
            'vendor_id' => ['exists:vendors,id'],
        ]);

        $packaging = Packaging::create([
            'name' => $request->get('name'),
            'width' => $request->get('width'),
            'height' => $request->get('height'),
            'depth' => $request->get('depth'),
            'price' => $request->get('price'),
            'status' => $request->get('status'),
            'description' => $request->get('description'),
            'vendor_id' => $vendor->id,
            'image' => $this->uploadImage($request)
        ]);

        $packaging->products()->attach($request->input('products'));

        return redirect()->route('vendor.packaging.create')->with('success', 'Your created it!');
    }

    public function edit($id)
    {
        $vendor = Auth::user()->vendors()->first();

        $packaging = Packaging::find($id);
        $products = Product::where('vendor_id',$vendor->id)
            ->where('status', 'Published')
            ->get();

        return view('vendor.packaging.edit', compact('packaging','products'));
    }

    public function update(Request $request)
    {
        $packaging = Packaging::find($request->input('id'));
        $request->validate([
            'name' => 'required',
            'width' => 'required',
            'height' => 'required',
            'depth' => 'required',
            'price' => 'required',
            'image' => ['image'],
            'status' => 'required',
            'description' => 'required',

        ]);
        $image = $this->uploadImage($request);
        $packaging->update([
            'name' => $request->input('name'),
            'width' => $request->input('width'),
            'height' => $request->input('height'),
            'depth' => $request->input('depth'),
            'price' => $request->input('price'),
            'status' => $request->input('status'),
            'description' => $request->input('description'),
            'image' => empty($image) ? $packaging->image : $image,
        ]);
        $packaging->products()->sync($request->input('products'));

        return redirect()->route('vendor.packaging.index')->with('success', 'Changes saved!');
    }

    public function delete($id)
    {
        $packaging = Packaging::findOrFail($id);
        $packaging->delete();
        return redirect()->back()->with('success', 'Successfully removed!');
    }
}
