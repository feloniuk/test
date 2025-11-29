<?php

namespace App\DataTables;

use App\DataTables\DataTable;
use Carbon\Carbon;
use App\Models\{
    Vendor
};

class TrashVendorListDataTable extends DataTable
{
    /*
    * DataTable Ajax
    *
    * @return \Yajra\DataTables\DataTableAbstract|\Yajra\DataTables\DataTables
    */
    public function ajax()
    {
        $vendors = $this->query()->onlyTrashed();
        return datatables()
            ->of($vendors)
            ->addColumn('logo', function ($vendors) {
                return '<img src="' . (optional($vendors->logo)->fileUrl() ?? $vendors->fileUrl()) . '" alt="' . __('image') . '" width="50" height="50">';
            })->editColumn('name', function ($vendors) {
                return wrapIt($vendors->name, 10);
            })->editColumn('plan_name', function ($vendors) {
                return $vendors->plan_name;
            })->editColumn('country', function ($vendors) {
                $html = '';
                $flag = '';
                    $html .= ucfirst($vendors->shopTrash->country);
                    $flag .= '<span class="flag-icon flag-icon-' . strtolower($vendors->shopTrash->country) . '"></span>';
                return $flag . ' ' . $html;
            })
            ->editColumn('created_at', function ($vendors) {
                return Carbon::parse($vendors->created_at)->format('Y-m-d');
            })->editColumn('user', function ($vendors) {
                if ($vendors->verifiedVendor()){
                    $verified =  '<span class="badge badge-success" style=" border-radius: 10px;font-size: 10px; ">Verified</span>';
                }
                else{
                    $verified =  '<span class="badge badge-danger" style=" border-radius: 10px;font-size: 10px; ">Unverified</span>';
                }
                return wrapIt($vendors->shopTrash->name , 20, ['columns' => 4]) .  ' '  . $verified;
            })->editColumn('status', function ($vendors) {
                return statusBadges(lcfirst($vendors->status));
            })->addColumn('action', function ($vendors) {
                $str = '';
                $dlt = '';
                    $str = '<form method="post" action="' . route('admin.vendor.restore', ['id' => $vendors->id]) . '">
                    ' . csrf_field() . '
                <button title="' . __('Restore') . '" class="btn btn-xs btn btn-outline-success confirm-restore" type="submit" >
                    <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 448 512" fill="#4CAF50">
                        <path d="M163.8 0H284.2c12.1 0 23.2 6.8 28.6 17.7L320 32h96c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 96 0 81.7 0 64S14.3 32 32 32h96l7.2-14.3C140.6 6.8 151.7 0 163.8 0zM32 128H416L394.8 467c-1.6 25.3-22.6 45-47.9 45H101.1c-25.3 0-46.3-19.7-47.9-45L32 128zm192 64c-6.4 0-12.5 2.5-17 7l-80 80c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l39-39V408c0 13.3 10.7 24 24 24s24-10.7 24-24V273.9l39 39c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-80-80c-4.5-4.5-10.6-7-17-7z"/></svg>
                    </button>
                    </form>';

                $dlt = '<form method="post" action="' . route('vendors.forceDelete', ['id' => $vendors->id]) . '" id="delete-user-' . $vendors->id . '" accept-charset="UTF-8" class="display_inline">
                        ' . csrf_field() . '
                        <button title="' . __('Delete') . '" class="btn btn-xs btn-danger confirm-delete" type="button" data-id=' . $vendors->id . ' data-delete="user" data-label="Delete" data-bs-toggle="modal" data-bs-target="#confirmDelete" data-title="' . __('Delete :x', ['x' => __('Vendor')]) . '" data-message="' . __('Are you sure to delete this?') . '">
                        <i class="feather icon-trash-2"></i>
                        </button>
                        </form>';

                return  $str . $dlt;
            })
            ->rawColumns(['logo', 'name', 'plan_name', 'created_at', 'status', 'action', 'user', 'country'])
            ->make(true);
    }

    /*
    * DataTable Query
    *
    * @return mixed
    */
    public function query()
    {
        $vendors = Vendor::select('vendors.id', 'vendors.name', 'vendors.email', 'vendors.phone', 'vendors.created_at', 'vendors.status', 'vendors.plan_name', 'vendors.created_at',
        'vendors.id_verified', 'vendors.phone_verified', 'vendors.address_verified', 'vendors.certifikate_l', 'vendors.property_tax_receipt', 'vendors.irs_ein')-> with('userList:id,name')->filter();
        return $this->applyScopes($vendors);
    }

    /*
    * DataTable HTML
    *
    * @return \Yajra\DataTables\Html\Builder
    */
    public function html()
    {
        return $this->builder()
            ->addColumn(['data' => 'id', 'name' => 'vendors.id', 'title' => __('Id'), 'visible' => false])
            ->addColumn(['data' => 'logo', 'name' => 'logo', 'title' => __('Logo'), 'orderable' => false, 'searchable' => false])
            ->addColumn(['data' => 'user', 'name' => 'userList.name', 'title' => __('Business Name')])
            ->addColumn(['data' => 'name', 'name' => 'name', 'title' => __('Vendor Name')])
            ->addColumn(['data' => 'plan_name', 'name' => 'plan_name', 'title' => __('Plan')])
            ->addColumn(['data' => 'country', 'name' => 'country', 'title' => __('Country')])
            ->addColumn(['data' => 'created_at', 'name' => 'created_at', 'title' => __('Created')])
            ->addColumn(['data' => 'status', 'name' => 'status', 'title' => __('Status')])
            ->addColumn(['data'=> 'action', 'name' => 'action', 'title' => __('Action'), 'width' => '14%',
                'orderable' => false, 'searchable' => false])
            ->parameters(dataTableOptions());
    }
}
