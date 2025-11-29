<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;

use App\DataTables\{
    PlansDataTable,
};

use App\Models\{Category, Plan, PlanCategory, UserPlan};

use DB;


class PlanController extends Controller
{
    public function all(PlansDataTable $dataTable)
    {
        return $dataTable->render('admin.plans.index');
    }


    public function create()
    {
        $categories = Category::all();
        return view('admin.plans.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = ['status' => 'fail', 'message' => __('Invalid Request')];

        $validated = $request->validate([
            'name' => 'required|unique:plans|max:255',
            'cost' => 'required|numeric',
            'team_size' => 'required|integer',
            'stock_limit' => 'required|integer',
        ]);

        try {
            $plan = new Plan;
            $plan->name = $request->name;
            $plan->cost = $request->cost;
            $plan->team_size = $request->team_size;
            $plan->stock_limit = $request->stock_limit;
            $plan->save();
            $plan->categories()->attach($request->input('categories'));
            $data['status'] = 'success';
            $data['message'] = __('The plan has been successfully saved.');
        } catch (Exception $e) {
            $data['message'] = $e->getMessage();
        }

        $this->setSessionValue($data);
        return redirect()->route('plan-all');
    }

    public function delete(Request $request, $id = null)
    {

        $response = ['status' => 'fail', 'message' => __('Invalid Request')];

        if(UserPlan::where('plan_id', $id)->exists())
        {
            $response['message'] = __('This plan cannot be deleted because it has active subscribers.');

            $this->setSessionValue($response);
            return redirect()->route('plan-all');
        }

        if ($request->isMethod('post')) {
            $result = $this->checkExistence($id, 'plans');
            if ($result['status'] === true) {
                Plan::where('id', $id)->delete();
                $response['status'] = 'success';
                $response['message'] = __('The plan has been successfully deleted.');
            } else {
                $response['message'] = $result['message'];
            }
        }

        $this->setSessionValue($response);
        return redirect()->route('plan-all');

    }

    public function edit($id)
    {
        $plan = Plan::where('id', $id)->first();
        $categories = Category::all();
        return view('admin.plans.edit', ['plan' => $plan, 'categories' => $categories]);

    }

    public function update(Request $request)
    {
        $response = ['status' => 'fail', 'message' => __('Invalid Request')];
        $plan= Plan::find($request->input('id'));
        $validated = $request->validate([
            'name' =>  ['required', 'string','max:255', Rule::unique('plans')->ignore($request->id)],
            'cost' => 'required|numeric',
            'team_size' => 'required|integer',
            'stock_limit' => 'required|integer',
        ]);

        try {

            $plan->update([
                'name' => $request->input('name'),
                'cost' => $request->input('cost'),
                'team_size'=> $request->input('team_size'),
                'stock_limit'=> $request->input('stock_limit'),
            ]);
            $plan->categories()->sync($request->input('categories'));

            $response['status'] = 'success';
            $response['message'] = __('The plan has been successfully updated.');
        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
        }

        $this->setSessionValue($response);
        return redirect()->route('plan-all');
    }
}
