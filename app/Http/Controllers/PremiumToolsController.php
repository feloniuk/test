<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Policy;
use App\Models\PremiumTool;
use Illuminate\Http\Request;

class PremiumToolsController extends Controller
{
    public function index()
    {
        $premium_tools = PremiumTool::paginate(25);

        return view('admin.premium_tools.index', compact('premium_tools'));
    }

    public function create()
    {
        $premium_tool = new PremiumTool();

        return view('admin.premium_tools.create', compact('premium_tool'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required',
            'status' => 'required',
            'type' => 'required',
        ]);

        PremiumTool::create([
            'name' => $request->get('name'),
            'stock_limit' => $request->get('stock_limit'),
            'description' => $request->get('description'),
            'price' => $request->get('price'),
            'type' => $request->get('type'),
            'status' => $request->get('status'),
        ]);

        return redirect()->route('admin.premium.tools')->with('success', 'Your created it!');
    }

    public function edit($id)
    {
        $premium_tool = PremiumTool::find($id);
        return view('admin.premium_tools.edit', compact('premium_tool'));
    }

    public function update(Request $request)
    {
        $premium_tool = PremiumTool::find($request->input('id'));
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required',
            'status' => 'required',
            'type' => 'required',

        ]);

        $premium_tool->update([
            'name' => $request->input('name'),
            'stock_limit' => $request->input('stock_limit'),
            'price' => $request->input('price'),
            'type' => $request->input('type'),
            'description' => $request->input('description'),
            'status' => $request->input('status'),
        ]);
        return redirect()->route('admin.premium.tools')->with('success', 'Changes saved!');
    }

    public function delete($id)
    {
        $premium_tool = PremiumTool::findOrFail($id);
        $premium_tool->delete();
        return redirect()->back()->with('success', 'Successfully removed!');
    }
}
