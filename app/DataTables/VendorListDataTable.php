<?php

namespace App\DataTables;

use Carbon\Carbon;
use App\Models\{Vendor};
use App\DataTables\DataTable;

class VendorListDataTable extends DataTable
{
    /*
    * DataTable Ajax
    *
    * @return \Yajra\DataTables\DataTableAbstract|\Yajra\DataTables\DataTables
    */
    public function ajax()
    {
        $vendors = $this->query();
        return datatables()
            ->of($vendors)
            ->addColumn('logo', function ($vendors) {
                $imageUrl = optional($vendors->logo)->fileUrl() ?? $vendors->fileUrl();
                foreach ($vendors->shops as $shop)
                {
                    return '<a href="' . $shop->website . '" target="_blank"><img src="' . $imageUrl . '" alt="' . __('image') . '" width="50" height="50"></a>';

                }
            })->editColumn('name', function ($vendors) {
                foreach ($vendors->userList as  $user) {
                    $html = '<a href="' . route('users.edit', ['id' => $user->id]) . '">' . wrapIt($user->name, 10) . '</a>';
                    $html .= '<a class="badge badge-info ml-2" href="' . route('impersonator', ['impersonate' => base64_encode($user->id)]) . '" target="_blank">' . __('Login as') . '</a>';
                }
                return $html;
            })->editColumn('email', function ($vendors) {
                $name = '';
                foreach ($vendors->shops as $shop)
                {
                    $name = $shop->name;
                }
                if ($vendors->verifiedVendor()){
                    $verified =  '<span class="badge badge-success" style=" border-radius: 10px;font-size: 10px; ">Verified</span>';
                }
                else{
                    $verified =  '<span class="badge badge-danger" style=" border-radius: 10px;font-size: 10px; ">Unverified</span>';
                }
                return wrapIt($name , 20, ['columns' => 4]) .  ' '  . $verified;
            })
            ->editColumn('plan', function ($vendors) {
                return $vendors->plan_name;
            })->editColumn('user', function ($vendors) {
                $html = '';
                $flag = '';
                foreach ($vendors->shops as  $shop) {
                        $html .= ucfirst($shop->country);
                    $flag .= '<span class="flag-icon flag-icon-' . strtolower($shop->country) . '"></span>';                }
                return $flag . ' ' . $html;
            })->editColumn('status', function ($vendors) {
                return statusBadges(lcfirst($vendors->status));
            })
            ->addColumn('created_at', function (Vendor $vendors){
                return Carbon::parse($vendors->created_at)->format('Y-m-d');
            })->addColumn('action', function ($vendors) {
                $str = '';
                if ($this->hasPermission(['App\Http\Controllers\VendorController@edit'])) {
                    $str .= '<a title="' . __('Edit') . '" href="' . route('vendors.edit', ['id' => $vendors->id]) . '" class="btn btn-xs btn-outline-dark"><i class="feather icon-edit neg-transition-scale-svg "></i></a>&nbsp;';
                }
                if ($this->hasPermission(['App\Http\Controllers\VendorController@destroy'])) {
                    $str .= '<form method="post" action="' . route('vendors.destroy', ['id' => $vendors->id]) . '" id="delete-user-' . $vendors->id . '" accept-charset="UTF-8" class="display_inline">
                        ' . csrf_field() . '
                        <button title="' . __('Delete') . '" class="btn btn-xs btn-danger confirm-delete" type="button" data-id=' . $vendors->id . ' data-delete="user" data-label="Delete" data-bs-toggle="modal" data-bs-target="#confirmDelete" data-title="' . __('Delete :x', ['x' => __('Vendor')]) . '" data-message="' . __('Are you sure to delete this?') . '">
                        <i class="feather icon-trash-2"></i>
                        </button>
                        </form>';
                }
                return $str;
            })
            ->rawColumns(['logo', 'name', 'email', 'plan', 'status', 'action', 'user', 'created_at'])
            ->make(true);
    }

    /*
    * DataTable Query
    *
    * @return mixed
    */
    public function query()
    {
        $vendors = Vendor::select('vendors.id', 'vendors.name', 'vendors.email', 'vendors.phone', 'vendors.created_at', 'vendors.status', 'vendors.plan_name', 'vendors.created_at'
            , 'vendors.id_verified', 'vendors.phone_verified', 'vendors.address_verified', 'vendors.certifikate_l', 'vendors.property_tax_receipt', 'vendors.irs_ein')-> with('userList:id,name')->filter();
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
            ->addColumn(['data' => 'email', 'name' => 'email', 'title' => __('Business Name')])
            ->addColumn(['data' => 'name', 'name' => 'name', 'title' => __('Vendor Name')])
            ->addColumn(['data' => 'plan', 'name' => 'plan', 'title' => __('Plan')])
            ->addColumn(['data' => 'user', 'name' => 'userList.name', 'title' => __('Country')])
            ->addColumn(['data' => 'status', 'name' => 'status', 'title' => __('Status')])
            ->addColumn(['data' => 'created_at', 'name' => 'created_at', 'title' => __('Created'), 'orderable' => false])
            ->addColumn(['data'=> 'action', 'name' => 'action', 'title' => __('Action'), 'width' => '12%',
            'visible' => $this->hasPermission(['App\Http\Controllers\VendorController@edit', 'App\Http\Controllers\VendorController@destroy']),
            'orderable' => false, 'searchable' => false])
            ->parameters(dataTableOptions());
    }
}
