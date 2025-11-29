<?php

namespace App\DataTables;

use App\Models\{
    Plan,
};
use App\DataTables\DataTable;

class PlansDataTable extends DataTable
{
    public function ajax()
    {
        $plan = $this->query();
        return datatables()->of($plan)
        ->addColumn('action', function ($plan) {
            $edit = '<a title="' . __('Edit') . '" href="'. route('plan-edit',$plan->id) .'" class="btn btn-xs btn-primary"><i class="feather icon-edit neg-transition-scale-svg "></i></a>&nbsp;';

            $delete = '<form method="post" action="' . route('plan-delete',$plan->id) .'" id="delete-faq-' . $plan->id . '" accept-charset="UTF-8" class="display_inline">
                    ' . csrf_field() . '
                    <button title="' . __('Delete') . '" class="btn btn-xs btn-danger confirm-delete" type="button" data-id=' . $plan->id . ' data-delete="faq" data-label="Delete" data-bs-toggle="modal" data-bs-target="#confirmDelete" data-title="' . __('Delete :x', ['x' => __('Faq')]) . '" data-message="' . __('Are you sure to delete this?') . '">
                    <i class="feather icon-trash-2"></i>
                    </button>
                    </form>';
            if($plan->id == 1){
                $str = $edit;
            }else {
                $str = $edit . $delete;
            }


            // if ($this->hasPermission(['App\Http\Controllers\UserController@edit'])) {
            //     $str .= $edit;
            // }
            // if ($this->hasPermission(['App\Http\Controllers\UserController@destroy']) && optional($users->role())->slug <> 'super-admin') {
            //     $str .= $delete;
            // }
            return $str;
        })
        ->make(true);
    }

    public function query()
    {
        $plans = Plan::all();
        return $this->applyScopes($plans);
    }

    /*
    * DataTable HTML
    *
    * @return \Yajra\DataTables\Html\Builder
    */
    public function html()
    {
        return $this->builder()

        ->addColumn(['data' => 'name', 'name' => 'names', 'title' => __('Title')])

        ->addColumn(['data' => 'cost', 'name' => 'cost', 'title' => __('Cost')])

        ->addColumn(['data' => 'team_size', 'name' => 'team_size' , 'title' => __('Team Size')])

        ->addColumn(['data' => 'stock_limit', 'name' => 'stock_limit' , 'title' => __('Stock Limit')])

        ->addColumn([
            'data' => 'action', 'name' => 'action', 'title' => __('Action'), 'width' => '10%',
            'orderable' => false, 'searchable' => false
        ])

        ->parameters(dataTableOptions());
    }
}
