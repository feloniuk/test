<?php

namespace App\DataTables;
use App\Models\Order;
use App\Models\OrderDetail;
use Carbon\Carbon;

class VendorOrderDetailDataTable extends DataTable
{
    /*
    * DataTable Ajax
    *
    * @return \Yajra\DataTables\DataTableAbstract|\Yajra\DataTables\DataTables
    */
    public function ajax()
    {
        $orders = $this->query();
        return datatables()
            ->of($orders)

            ->editColumn('customer', function ($orders) {
                if (!is_null(optional($orders->order->user)->id)) {
                    return wrapIt(optional($orders->order->user)->name, 10, ['columns' => 2]);
                }
                return wrapIt(__('Guest'), 10, ['columns' => 2]);
            })
            ->editColumn('price', function ($orders) {
                return  formatNumber($orders->TotalPrice(), optional($orders->order->currency)->symbol) ;
            })->editColumn('quantity', function ($orders) {
                return formatCurrencyAmount($orders->quantity);
            })->editColumn('code_id', function ($orders) {
                return $orders->code_id;
            })->editColumn('status', function ($orders) {
                return optional($orders->orderStatus)->name;
            })->addColumn('created_at', function ($orders) {
                return Carbon::parse($orders->created_at)->format('Y-m-d');
            })->addColumn('payment_status', function ($orders) {
                return statusBadges($orders->order->payment_status);
            })

            ->addColumn('action', function ($orders) {
                $view = '<a title="' . __('Show') . '" href="' . route('vendorOrder.view', ['id' => $orders->order->id, 'orderDetailId' => $orders->id]) . '" class="btn btn-xs btn-outline-dark"><i class="feather icon-eye"></i></a>&nbsp;';

                $str = '';
                if ($this->hasPermission(['App\Http\Controllers\Vendor\VendorOrderController@view'])) {
                    $str .= $view;
                }
                return $str;
            })

            ->rawColumns(['customer', 'payment_status', 'action', 'price'])
            ->make(true);
    }

    /*
    * DataTable Query
    *
    * @return mixed
    */
    public function query()
    {
        $vendorId = session()->get('vendorId');
        $orders = OrderDetail::select('order_details.id', 'product_id', 'order_id', 'vendor_id', 'shop_id', 'price', 'quantity', 'discount_amount', 'discount_type', 'order_status_id', 'code_id','user_id','payment_status','tax_charge','shipping_charge')
            ->where('vendor_id', $vendorId)
            ->with('order:id,user_id,reference,order_date,currency_id,other_discount_amount,other_discount_type,shipping_charge,tax_charge,total,paid,total_quantity,order_status_id,payment_status,created_at', 'user:id,name', 'orderStatus:id,slug,name')
            ->filter();

        return $this->applyScopes($orders);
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
            ->addColumn(['data' => 'code_id', 'name' => 'code_id', 'title' => __('Invoice')])

            ->addColumn(['data' => 'customer', 'name' => 'user.name', 'title' => __('Customer')])

            ->addColumn(['data' => 'quantity', 'name' => 'quantity', 'title' => __('Number of Products'), 'orderable' => false])

            ->addColumn(['data' => 'price', 'name' => 'price', 'title' => __('Total Amount')])

            ->addColumn(['data' => 'status', 'name' => 'orderStatus.name', 'title' => __('Status')])

            ->addColumn(['data' => 'payment_status', 'name' => 'payment_status', 'title' => __('Payment Status')])

            ->addColumn(['data' => 'created_at', 'name' => 'created_at', 'title' => __('Created at')])

            ->addColumn(['data'=> 'action', 'name' => 'action', 'title' => __('Action'), 'width' => '5%',
                'visible' => $this->hasPermission(['App\Http\Controllers\Vendor\VendorOrderController@view']),
                'orderable' => false, 'searchable' => false])

            ->parameters(dataTableOptions());
    }
}
