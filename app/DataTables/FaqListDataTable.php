<?php

namespace App\DataTables;

use App\Models\{
    Faq,
    FaqTopics,
};
use App\DataTables\DataTable;

class FaqListDataTable extends DataTable
{
    public function ajax()
    {
        $faq = $this->query();
        return datatables()->of($faq)
        ->addColumn('action', function ($faq) {
            $view = '<a title="' . __('Show') . '" href="' . route('site.seller.beASeller') . '" class="btn btn-xs btn-outline-dark me-1" target="_blank"><i class="feather icon-eye"></i></a>&nbsp;';


            $edit = '<a title="' . __('Edit') . '" href="'. route('faq-edit', $faq->id).'" class="btn btn-xs btn-primary"><i class="feather icon-edit neg-transition-scale-svg "></i></a>&nbsp;';

            $delete = '<form method="post" action="' . route('faq-delete',$faq->id) .'" id="delete-faq-' . $faq->id . '" accept-charset="UTF-8" class="display_inline">
                    ' . csrf_field() . '
                    <button title="' . __('Delete') . '" class="btn btn-xs btn-danger confirm-delete" type="button" data-id=' . $faq->id . ' data-delete="faq" data-label="Delete" data-bs-toggle="modal" data-bs-target="#confirmDelete" data-title="' . __('Delete :x', ['x' => __('Faq')]) . '" data-message="' . __('Are you sure to delete this?') . '">
                    <i class="feather icon-trash-2"></i>
                    </button>
                    </form>';

            $str = $view . $edit . $delete ;
            // if ($this->hasPermission(['App\Http\Controllers\UserController@edit'])) {
            //     $str .= $edit;
            // }
            // if ($this->hasPermission(['App\Http\Controllers\UserController@destroy']) && optional($users->role())->slug <> 'super-admin') {
            //     $str .= $delete;
            // }
            return $str;
        })
        ->editColumn('topics_id', function($faq){
            return FaqTopics::where('id', $faq->topics_id)->value('title');
        })
        ->make(true);
    }

    public function query()
    {
        $faq = Faq::all();
        return $this->applyScopes($faq);
    }

    /*
    * DataTable HTML
    *
    * @return \Yajra\DataTables\Html\Builder
    */
    public function html()
    {
        return $this->builder()

        ->addColumn(['data' => 'title', 'name' => 'title', 'title' => __('Title')])

        ->addColumn(['data' => 'description', 'name' => 'description', 'title' => __('Description')])

        ->addColumn(['data' => 'topics_id', 'name' => 'topics_id' , 'title' => __('Topics')])

        ->addColumn([
            'data' => 'action', 'name' => 'action', 'title' => __('Action'), 'width' => '12%',
            'orderable' => false, 'searchable' => false
        ])

        ->parameters(dataTableOptions());
    }
}
