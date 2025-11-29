<?php

namespace App\Http\Controllers;

use App\Models\Policy;
use App\Models\RolePolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PolicyController extends Controller
{
    public function index()
    {
        $policies = Policy::paginate(25);

        return view('admin.policy.index', compact('policies'));
    }

    public function create()
    {
        $policy = new Policy();

        return view('admin.policy.create', compact('policy'));
    }

    public function role()
    {
        $roles = RolePolicy::all();
        return view('admin.policy.create', compact('roles'));
    }

    public function show($id)
    {
        $policy = Policy::findOrFail($id);
        return view('admin.policy.show', compact('policy'));
    }

    private function uploadImage(Request $request)
    {

        if (!$request->file('image')) {
            return '';
        }
        $path = $request->file('image')->store('policy', 'public');
        return Storage::url('app/public/'.$path);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:policies',
            'description' => 'required',
            'role' => 'required',
            'image' => ['image'],
            'meta_title' => 'max:85',
            'meta_description' => 'max:300',
        ]);

        Policy::create([
            'title' => $request->get('title'),
            'slug' => $request->get('slug'),
            'meta_title' => $request->get('meta_title'),
            'meta_description' => $request->get('meta_description'),
            'description' => $request->input('description'),
            'role' => $request->get('role'),
            'image' => $this->uploadImage($request)
        ]);

        return redirect()->route('policy.index')->with('success', 'Your created it!');
    }

    public function edit($id)
    {
        $policy = Policy::find($id);
        return view('admin.policy.edit', compact('policy'));
    }

    public function update(Request $request)
    {
        $policy = Policy::find($request->input('id'));
        $request->validate([
            'title' => 'required',
            'slug' => 'required',
            'description' => 'required',
            'meta_title' => 'max:85',
            'meta_description' => 'max:300',
//             'role' => 'required',
            'image' => ['image']
        ]);

        $policy->update([
            'title' => $request->input('title'),
            'slug' => $request->input('slug'),
            'meta_title' => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
            'description' => $request->input('description'),
            'role' => $request->input('role') ? $request->input('role') : $policy->role,
            'image' => $this->uploadImage($request)
        ]);
        return redirect()->route('policy.index')->with('success', 'Changes saved!');
    }

    public function delete($id)
    {
        $policy = Policy::findOrFail($id);
        $policy->delete();
        return redirect()->back()->with('success', 'Successfully removed!');
    }
}
