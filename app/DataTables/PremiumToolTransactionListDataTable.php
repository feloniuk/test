<?php

namespace App\DataTables;

use App\DataTables\DataTable;
use App\Models\{PremiumToolTransaction, Transaction};

class PremiumToolTransactionListDataTable extends DataTable
{
    /*
    * DataTable Ajax
    *
    * @return \Yajra\DataTables\DataTableAbstract|\Yajra\DataTables\DataTables
    */
    public function ajax()
    {
        $transactions = $this->query();
        return datatables()
            ->of($transactions)
            ->editColumn('vendor.name', function ($transactions) {
                return optional($transactions->vendors)->name;
            })->editColumn('currency.name', function ($transactions) {
                return formatCurrencyAmount($transactions->commission);
            })->editColumn('user.name', function ($transactions) {
                return optional($transactions->vendors)->name;
            })->editColumn('withdrawal_method.method_name', function ($transactions) {
                return formatCurrencyAmount($transactions->paid);
            })->editColumn('amount', function ($transactions) {
                return formatCurrencyAmount($transactions->total);
            })->editColumn('total_amount', function ($transactions) {
                return $transactions->created_at;
            })
            ->editColumn('status', function ($transactions) {
                return statusBadges($transactions->payment_status);
            })
            ->editColumn('order.reference', function ($transactions) {
                return optional($transactions->premiumTool)->name;
            })
            ->rawColumns(['order.reference', 'vendor.name', 'withdrawal_method.name', 'currency_id', 'withdrawal_method_id', 'amount', 'charge_amount', 'commission_amount', 'discount_amount', 'total_amount',  'user.name', 'status'])
            ->make(true);
    }

    /*
    * DataTable Query
    *
    * @return mixed
    */
    public function query()
    {
        $transactions = PremiumToolTransaction::all()->filter();
        return $this->applyScopes($transactions);
    }

    /*
    * DataTable HTML
    *
    * @return \Yajra\DataTables\Html\Builder
    */
    public function html()
    {
        return $this->builder()
            ->addColumn(['data' => 'id', 'name' => 'id', 'title' => __('Id'), 'visible' => false])
            ->addColumn(['data' => 'order.reference', 'name' => 'order.reference', 'title' => __('Name')])
            ->addColumn(['data' => 'user.name', 'name' => 'user.name', 'title' => __('Vendor')])
            ->addColumn(['data' => 'vendor.name', 'name' => 'vendor.name', 'title' => __('Total')])
            ->addColumn(['data' => 'currency.name', 'name' => 'currency.name', 'title' => __('Commission')])
            ->addColumn(['data' => 'withdrawal_method.method_name', 'name' => 'withdrawalMethod.method_name', 'title' => __('Paid')])
            ->addColumn(['data' => 'amount', 'name' => 'amount', 'title' => __('Total')])
            ->addColumn(['data' => 'status', 'name' => 'status', 'title' => __('Payment Status')])
            ->addColumn(['data' => 'total_amount', 'name' => 'total_amount', 'title' => __('Created At')])
            ->parameters(dataTableOptions());
    }
}
