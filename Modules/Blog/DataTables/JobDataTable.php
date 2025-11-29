<?php

namespace Modules\Blog\DataTables;

use App\DataTables\DataTable;
use Modules\Blog\Http\Models\Blog;
use App\Models\Job;

class JobDataTable extends DataTable
{
    /*
    * DataTable Ajax
    *
    * @return \Yajra\DataTables\DataTableAbstract|\Yajra\DataTables\DataTables
    */
    public function ajax()
    {
        $job = $this->query();
        return datatables()
            ->of($job)
            ->addColumn('id', function ($job) {
                return wrapIt($job->id, 10,  ['columns' => 3,'trim' => true]);
                })
            ->addColumn('queue', function ($job) {
                return wrapIt($job->queue, 10,  ['columns' => 3,'trim' => true]);
                })
            ->addColumn('payload', function ($job) {
                return wrapIt($job->payload, 10,  ['columns' => 3,'trim' => true]);
                })
            ->rawColumns(['id','queue','payload'])
            ->make(true);



    }

    /*
    * DataTable Query
    *
    * @return mixed
    */
    public function query()
    {
        $job = Job::where('queue','create_post')->get();
        return $this->applyScopes($job);
    }

    /*
    * DataTable HTML
    *
    * @return \Yajra\DataTables\Html\Builder
    */
    public function html()
    {
        return $this->builder()
            ->addColumn(['data' => 'id', 'name' => 'id', 'title' => __('Id'), 'orderable' => false, 'searchable' => false])
            ->addColumn(['data' => 'queue', 'name' => 'queue', 'title' => __('Queue'), 'orderable' => false, 'searchable' => false])
            ->addColumn(['data' => 'payload', 'name' => 'payload', 'title' => __('payload'), 'orderable' => false, 'searchable' => false])
            ->parameters(dataTableOptions());
    }
}
