<?php

namespace App\DataTables;

use App\DataTables\DataTable;
use App\Models\{Brand, BrandRequest, BrandVendor, User};

class VendorBrandListDataTable extends DataTable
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
                return '<img src="' . $brands->fileUrl() . '" alt="' . __('image') . '" width="50" height="50">';
            })

            ->editColumn('name', function ($brands) {
                return '<a href="' . route('brands.edit', ['id' => $brands->id]) . '">' . wrapIt($brands->name, 10, ['columns' => 2]) . '</a>';
            })
            ->editColumn('verify', function ($brands) {
                $super_admin = User::whereHas('roles', function ($query) {
                    $query->where('slug', 'super-admin');
                })->first();
                $vendor = $super_admin->vendors->first();
                $vendor_id = $vendor->id;
                $vendor = auth()->user()->vendors->first();
                $brand_request = BrandRequest::where('brand_id', $brands->id)
                    ->where('vendor_id', $vendor->id)->first();
                if ($brands->vendor_id == $vendor_id )
                {
                    if ($brand_request)
                    {
                        if ($brand_request->verify == 1)
                        {
                            return statusBadges(lcfirst('Confirmed'));
                        }
                        if ($brand_request->verify == 0)
                        {
                            return statusBadges(lcfirst('Pending'));
                        }
                        if ($brand_request->verify == 2)
                        {
                            return statusBadges(lcfirst('Cancel'));
                        }

                    }


                }else
                {
                    if ($brands->verify == 1)
                    {
                        return statusBadges(lcfirst('Verified'));
                    }else
                    {
                        return statusBadges(lcfirst('Not Verified'));
                    }
                }
            })
            ->editColumn('status', function ($brands) {
                return statusBadges(lcfirst($brands->status));
            })->editColumn('created_at', function ($brands) {
                return $brands->format_created_at;
            })
            ->addColumn('action', function ($brands) {
                $edit = '<a title="' . __('Edit') . '" href="' . route('vendor.brands.edit', ['id' => $brands->id]) .'" class="btn btn-xs btn-primary"><i class="feather icon-edit neg-transition-scale-svg "></i></a>&nbsp;';

                $delete = '<form method="post" action="' . route('vendor.brands.destroy', ['id' => $brands->id]) .'" id="delete-user-'. $brands->id . '" accept-charset="UTF-8" class="display_inline">
                        ' . csrf_field() . '
                        <button title="' . __('Delete') . '" class="btn btn-xs btn-danger confirm-delete" type="button" data-id=' . $brands->id . ' data-delete="user" data-label="Delete" data-bs-toggle="modal" data-bs-target="#confirmDelete" data-title="' . __('Delete :x', ['x' => __('Brand')]) . '" data-message="' . __('Are you sure to delete this?') . '">
                        <i class="feather icon-trash-2"></i>
                        </button>
                        </form>';
                $delete_request = '<form method="post" action="' . route('vendor.brand.request.delete.all', ['id' => $brands->id]) .'" id="delete-user-'. $brands->id . '" accept-charset="UTF-8" class="display_inline">
                        ' . csrf_field() . '
                        <button title="' . __('Delete') . '" class="btn btn-xs btn-danger confirm-delete" type="button" data-id=' . $brands->id . ' data-delete="user" data-label="Delete" data-bs-toggle="modal" data-bs-target="#confirmDelete" data-title="' . __('Delete :x', ['x' => __('Brand')]) . '" data-message="' . __('Are you sure to delete this?') . '">
                        <i class="feather icon-trash-2"></i>
                        </button>
                        </form>';
                $str = '';
                if ($brands->vendor_id == auth()->user()->vendors->first()->id) {
                    $str .= $edit;
                    $str .= $delete;
                }
                else
                {
                    $str .= $edit;

                    $str .= $delete_request;

                }

                return $str;
            })

            ->rawColumns(['image', 'name', 'status', 'action', 'verify'])
            ->filter(function ($instance){
                if (in_array(request('status'), getStatus())) {
                    $instance->where('status', request('status'));
                }

                if (isset(request('search')['value'])) {
                    $keyword = xss_clean(request('search')['value']);
                    if (!empty($keyword)) {
                        $instance->where(function ($query) use ($keyword) {
                            $query->WhereLike('name', $keyword)
                                ->OrWhereLike('status', $keyword);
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
        $vendor = auth()->user()->vendors->first();
        $brand_vendors = BrandVendor::where('vendor_id', $vendor->id)->get();
        $brand_ids = $brand_vendors->pluck('brand_id')->toArray();
        $brands = Brand::query()
            ->where('vendor_id', $vendor->id)
            ->orWhereIn('id', $brand_ids)
            ->withCount('product')->orderBy('created_at', 'desc');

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

            ->addColumn(['data' => 'verify', 'name' => 'verify', 'title' => __('Verified'), 'width' => '15%'])

            ->addColumn(['data' => 'status', 'name' => 'status', 'title' => __('Status'), 'width' => '15%'])

            ->addColumn(['data' => 'created_at', 'name' => 'created_at', 'title' => __('Created at'), 'width' => '20%'])

            ->addColumn(['data'=> 'action', 'name' => 'action', 'title' => __('Action'), 'width' => '10%',

                'orderable' => false, 'searchable' => false])

            ->parameters(dataTableOptions());
    }

}
