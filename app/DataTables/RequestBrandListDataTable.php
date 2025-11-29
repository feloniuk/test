<?php

namespace App\DataTables;

use App\Models\{BrandRequest, User};

class RequestBrandListDataTable extends DataTable
{
    /*
    * DataTable Ajax
    *
    * @return \Yajra\DataTables\DataTableAbstract|\Yajra\DataTables\DataTables
    */
    public function ajax()
    {
        $brands = $this->query();
        return datatables()
            ->of($brands)

            ->addColumn('image', function ($brands) {
                return '<img src="' . $brands->brand->fileUrl() . '" alt="' . __('image') . '" width="50" height="50">';
            })

            ->editColumn('name', function ($brands) {
                return '<a href="' . route('brands.edit', ['id' => $brands->id]) . '">' . wrapIt($brands->name, 10, ['columns' => 2]) . '</a>';
            })
            ->editColumn('vendor_name', function ($brands) {
                return $brands->vendor->name;
            })
            ->editColumn('status', function ($brands) {
                if ($brands->verify == 1 )
                {
                    return statusBadges(lcfirst('Confirmed'));

                }
                if ($brands->verify == 0)
                {
                    return statusBadges(lcfirst('Pending'));

                }
                if ($brands->verify == 2)
                {
                    return statusBadges(lcfirst('Refusal'));

                }

            })->editColumn('created_at', function ($brands) {
                return $brands->format_created_at;
            })
            ->addColumn('action', function ($brands) {
                $edit = '<a title="' . __('Edit') . '" href="' . route('brands.request.verify', ['id' => $brands->brand->id, 'brand_request_id' => $brands->id]) .'" class="btn btn-xs btn-primary"><i class="feather icon-edit neg-transition-scale-svg "></i></a>&nbsp;';

                $str = '';
                if ($this->hasPermission(['App\Http\Controllers\BrandController@edit'])) {
                    $str .= $edit;
                }
                return $str;
            })

            ->rawColumns(['image', 'name', 'status', 'action', 'vendor_name'])
            ->filter(function ($instance){
                if (in_array(request('status'), getStatus())) {
                    $instance->where('status', request('status'));
                }

                if (isset(request('search')['value'])) {
                    $keyword = xss_clean(request('search')['value']);
                    if (!empty($keyword)) {
                        $instance->where(function ($query) use ($keyword) {
                            $query->WhereLike('name', $keyword)
                                ->OrWhereLike('status', $keyword)
                                ->orwhereHas("vendor", function ($q) use ($keyword) {
                                    $q->whereLike('name', $keyword);
                                });
                        });
                    }
                }
            })
            ->make(true);
    }

    /*
    * DataTable Query
    *
    * @return mixed
    */
    public function query()
    {
        $super_admin = User::whereHas('roles', function ($query) {
            $query->where('slug', 'super-admin');
        })->first();

        $vendor = $super_admin->vendors->first();
        $vendor_id = $vendor->id;

        $brands = BrandRequest::whereHas('brand', function ($query) use ($vendor_id) {
            $query->where('vendor_id', $vendor_id);
        })->orderBy('created_at', 'desc');

        return $this->applyScopes($brands);
    }


    /*
    * DataTable HTML
    *
    * @return \Yajra\DataTables\Html\Builder
    */
    public function html()
    {
        return $this->builder()

            ->addColumn(['data' => 'image', 'name' => 'image', 'title' => __('Image'), 'orderable' => false, 'searchable' => false, 'width' => '7%'])

            ->addColumn(['data' => 'name', 'name' => 'name', 'title' => __('Name'), 'width' => '33%'])

            ->addColumn(['data' => 'vendor_name', 'name' => 'vendor_name', 'title' => __('Vendor Request'), 'width' => '15%'])

            ->addColumn(['data' => 'status', 'name' => 'status', 'title' => __('Status'), 'width' => '15%'])

            ->addColumn(['data' => 'created_at', 'name' => 'created_at', 'title' => __('Created at'), 'width' => '20%'])

            ->addColumn(['data'=> 'action', 'name' => 'action', 'title' => __('Action'), 'width' => '10%',
                'visible' => $this->hasPermission(['App\Http\Controllers\BrandController@edit', 'App\Http\Controllers\BrandController@destroy']),
                'orderable' => false, 'searchable' => false])

            ->parameters(dataTableOptions());
    }

}
