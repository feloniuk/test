<?php

namespace App\DataTables;

use App\Models\{
    User,
    VendorPersonnel,
    VendorUser,
};
use App\DataTables\DataTable;

class PersonnelDataTable extends DataTable
{
    public function ajax()
    {
        $users = $this->query();
        return datatables()->of($users)
            ->addColumn('profile', function ($users) {
            })
            ->addColumn('withdrawal', function ($users) {
            })
            ->addColumn('refund', function ($users) {
            })
            ->addColumn('shipping', function ($users) {
            })
            ->addColumn('orders', function ($users) {
            })
            ->addColumn('products', function ($users) {
            })
            ->addColumn('transactions', function ($users) {
            })
            ->addColumn('coupons', function ($users) {
                $coupons = '<form method="POST" action=" ' . route('update.vendor.id.verify', ['id' => $users->personnels->id]) .'" >
                                                @csrf
                                                    <button type="submit" class="' . $users->personnels->coupons ? 'btn btn-sm btn-success' : 'btn btn-sm btn-danger'. '">' . __('Verify') .'</button>
                                            </form>';
                return $coupons;
            })
        ->addColumn('action', function ($users) {
            $edit = '<a title="' . __('Edit') . '" href="#" class="btn btn-xs btn-primary"><i class="feather icon-edit neg-transition-scale-svg "></i></a>&nbsp;';

            $delete = '<form method="post" action="'. route('vendor.users.delete', $users->id) .'" id="delete-faq-1" accept-charset="UTF-8" class="display_inline">
                    ' . csrf_field() . '
                    <button title="' . __('Delete') . '" class="btn btn-xs btn-danger confirm-delete" type="button" data-id=1 data-delete="faq" data-label="Delete" data-bs-toggle="modal" data-bs-target="#confirmDelete" data-title="' . __('Delete :x', ['x' => __('Faq')]) . '" data-message="' . __('Are you sure to delete this?') . '">
                    <i class="feather icon-trash-2"></i>
                    </button>
                    </form>';

            $str = $edit . $delete;
            // if ($this->hasPermission(['App\Http\Controllers\UserController@edit'])) {
            //     $str .= $edit;
            // }
            // if ($this->hasPermission(['App\Http\Controllers\UserController@destroy']) && optional($users->role())->slug <> 'super-admin') {
            //     $str .= $delete;
            // }
            return $delete;
        })
        ->make(true);
    }

    public function query()
    {

        $auth_user = auth()->user()->id;

        $personnel = new VendorPersonnel();

        $vendor_id = $personnel->getVendorId();

        $users_id = VendorPersonnel::where('vendor_id', $vendor_id)->pluck('user_id');

        $users = User::whereIn('id', $users_id)->whereNot('id', $auth_user);

        return $this->applyScopes($users);
    }

    /*
    * DataTable HTML
    *
    * @return \Yajra\DataTables\Html\Builder
    */
    public function html()
    {
        return $this->builder()

        ->addColumn(['data' => 'name', 'name' => 'name', 'title' => __('Name')])

        ->addColumn(['data' => 'email', 'name' => 'email', 'title' => __('Email')])
            ->addColumn([
                'data' => 'profile', 'name' => 'profile', 'title' => __('Profile'), 'width' => '10%',
                'orderable' => false, 'searchable' => false
            ])
            ->addColumn([
                'data' => 'withdrawal', 'name' => 'withdrawal', 'title' => __('Withdrawal'), 'width' => '10%',
                'orderable' => false, 'searchable' => false
            ])
            ->addColumn([
                'data' => 'refund', 'name' => 'refund', 'title' => __('Refund'), 'width' => '10%',
                'orderable' => false, 'searchable' => false
            ])
            ->addColumn([
                'data' => 'shipping', 'name' => 'shipping', 'title' => __('Shipping'), 'width' => '10%',
                'orderable' => false, 'searchable' => false
            ])
            ->addColumn([
                'data' => 'orders', 'name' => 'orders', 'title' => __('Orders'), 'width' => '10%',
                'orderable' => false, 'searchable' => false
            ])
            ->addColumn([
                'data' => 'products', 'name' => 'products', 'title' => __('Products'), 'width' => '10%',
                'orderable' => false, 'searchable' => false
            ])
            ->addColumn([
                'data' => 'transactions', 'name' => 'transactions', 'title' => __('Transactions'), 'width' => '10%',
                'orderable' => false, 'searchable' => false
            ])
            ->addColumn([
                'data' => 'coupons', 'name' => 'coupons', 'title' => __('Coupons'), 'width' => '10%',
                'orderable' => false, 'searchable' => false
            ])
        ->addColumn([
            'data' => 'action', 'name' => 'action', 'title' => __('Action'), 'width' => '10%',
            'orderable' => false, 'searchable' => false
        ])

        ->parameters(dataTableOptions());
    }
}
