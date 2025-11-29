@extends('vendor.layouts.app')
@section('page_title', __('VendorPersonnel'))
@section('css')
    <link rel="stylesheet" href="{{ asset('dist/css/product.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/vendor-responsiveness.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/css/font-awesome.min.css') }}">
@endsection
@section('content')
    @php
        $isAdmin = false;
    @endphp
    <!-- Main content -->
    <div id="vendor-item-list-container">
        <div class="card" style="overflow: auto">
            <div class="card-header d-md-flex justify-content-between align-items-center">
                <h5>{{ __('VendorPersonnel') }}</h5>
                <div class="mt-md-0 mt-2">
                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#batchDelete" class="btn btn-outline-primary mb-0 custom-btn-small d-none">
                        <span class="feather icon-trash-2 {{ languageDirection() == 'ltr' ? 'me-1' : 'ms-1' }}"></span>
                        {{ __('Batch Delete') }} (<span class="batch-delete-count">0</span>)
                    </a>
                    <a href="{{ route('vendor.users.create') }}" class="btn btn-outline-primary custom-btn-small mb-0">
                        <span class="fa fa-plus"> &nbsp;</span>{{ __('Add user to personnel') }}
                    </a>
                </div>
            </div>
            <div class="card-body px-4 table-field exportButton need-batch-operation"
                data-namespace="\App\Models\Product" data-column="code">
                <div class="card-block pt-2 px-0">
                    <div class="col-sm-12 vendor-product-table">
{{--                        @include('vendor.layouts.includes.yajra-data-table')--}}
                        <table class="table">
                            <thead>
                            <tr>
                                <th scope="col">{{ __('Name') }}</th>
                                <th scope="col">{{ __('Email') }}</th>
                                <th scope="col">{{ __('Profile') }}</th>
                                <th scope="col">{{ __('Withdrawal') }}</th>
                                <th scope="col">{{ __('Refund') }}</th>
                                <th scope="col">{{ __('Shipping') }}</th>
                                <th scope="col">{{ __('Order') }}</th>
                                <th scope="col">{{ __('Product') }}</th>
                                <th scope="col">{{ __('Transaction') }}</th>
                                <th scope="col">{{ __('Coupon') }}</th>
                                <th scope="col">{{ __('Personnel') }}</th>
                                <th scope="col">{{ __('Action') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($personnels as $personnel)
                                <tr>

                                    <td>{{$personnel->name}}</td>
                                    <td>{{ $personnel->email }}</td>
                                    <td>
                                        <form action="{{ route('update.vendor.profile.permission', ['id' => $personnel->id]) }}" method="POST">
                                            @csrf
                                            <div class="switch switch-warning d-inline m-r-10">
                                                <input type="checkbox" name="sidebox_show" id="sw_profile_permission" class="sw-permission" value="1" {{ $personnel->profile ? 'checked' : 'unchecked'}}>
                                                <label for="sw_profile_permission" class="cr"></label>
                                            </div>
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{ route('update.vendor.withdrawal.permission', ['id' => $personnel->id]) }}" method="POST">
                                            @csrf
                                            <div class="switch switch-warning d-inline m-r-10">
                                                <input type="checkbox" name="sidebox_show" id="sw_withdrawal_permission" class="sw-permission" value="1" {{ $personnel->withdrawal ? 'checked' : 'unchecked'}}>
                                                <label for="sw_withdrawal_permission" class="cr"></label>
                                            </div>
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{ route('update.vendor.refund.permission', ['id' => $personnel->id]) }}" method="POST">
                                            @csrf
                                            <div class="switch switch-warning d-inline m-r-10">
                                                <input type="checkbox" name="sidebox_show" id="sw_refund_permission" class="sw-permission" value="1" {{ $personnel->refund ? 'checked' : 'unchecked'}}>
                                                <label for="sw_refund_permission" class="cr"></label>
                                            </div>
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{ route('update.vendor.shipping.permission', ['id' => $personnel->id]) }}" method="POST">
                                            @csrf
                                            <div class="switch switch-warning d-inline m-r-10">
                                                <input type="checkbox" name="sidebox_show" id="sw_shipping_permission" class="sw-permission" value="1" {{ $personnel->shipping ? 'checked' : 'unchecked'}}>
                                                <label for="sw_shipping_permission" class="cr"></label>
                                            </div>
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{ route('update.vendor.orders.permission', ['id' => $personnel->id]) }}" method="POST">
                                            @csrf
                                            <div class="switch switch-warning d-inline m-r-10">
                                                <input type="checkbox" name="sidebox_show" id="sw_orders_permission" class="sw-permission" value="1" {{ $personnel->orders ? 'checked' : 'unchecked'}}>
                                                <label for="sw_orders_permission" class="cr"></label>
                                            </div>
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{ route('update.vendor.products.permission', ['id' => $personnel->id]) }}" method="POST">
                                            @csrf
                                            <div class="switch switch-warning d-inline m-r-10">
                                                <input type="checkbox" name="sidebox_show" id="sw_products_permission" class="sw-permission" value="1" {{ $personnel->products ? 'checked' : 'unchecked'}}>
                                                <label for="sw_products_permission" class="cr"></label>
                                            </div>
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{ route('update.vendor.transactions.permission', ['id' => $personnel->id]) }}" method="POST">
                                            @csrf
                                            <div class="switch switch-warning d-inline m-r-10">
                                                <input type="checkbox" name="sidebox_show" id="sw_transactions_permission" class="sw-permission" value="1" {{ $personnel->transactions ? 'checked' : 'unchecked'}}>
                                                <label for="sw_transactions_permission" class="cr"></label>
                                            </div>
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{ route('update.vendor.coupons.permission', ['id' => $personnel->id]) }}" method="POST">
                                            @csrf
                                            <div class="switch switch-warning d-inline m-r-10">
                                                <input type="checkbox" name="sidebox_show" id="sw_coupons_permission" class="sw-permission" value="1" {{ $personnel->coupons ? 'checked' : 'unchecked'}}>
                                                <label for="sw_coupons_permission" class="cr"></label>
                                            </div>
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{ route('update.vendor.personnel.permission', ['id' => $personnel->id]) }}" method="POST">
                                            @csrf
                                            <div class="switch switch-warning d-inline m-r-10">
                                                <input type="checkbox" name="sidebox_show" id="sw_personnel_permission" class="sw-permission" value="1" {{ $personnel->personnel ? 'checked' : 'unchecked'}}>
                                                <label for="sw_personnel_permission" class="cr"></label>
                                            </div>
                                        </form>
                                    </td>
                                    <td>
                                        <form method="post" action="{{route('vendor.users.delete', $personnel->user->id)}}  " id="delete-faq-1" accept-charset="UTF-8" class="display_inline">
                                            @csrf
                                            <button title="{{__('Delete')}} " class="btn btn-xs btn-danger confirm-delete" type="button" data-id=1 data-delete="faq" data-label="Delete" data-bs-toggle="modal" data-bs-target="#confirmDelete" data-title="{{__('Delete :x', ['x' => __('Faq')]) }} " data-message="'{{ __('Are you sure to delete this?')}}  ">
                                                <i class="mx-auto feather icon-trash-2"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{ $personnels->links() }}

                    </div>
                </div>
            </div>
            @include('vendor.layouts.includes.delete-modal')
        </div>
    </div>
@endsection

@section('js')
    <script type="text/javascript">
        'use strict';
        var pdf = "{{ in_array('App\Http\Controllers\Vendor\ProductController@pdf', $prms ?? []) ? '1' : '0' }}";
        var csv = "{{ in_array('App\Http\Controllers\Vendor\ProductController@csv', $prms ?? []) ? '1' : '0' }}";

        const permissionButtons = document.querySelectorAll('.sw-permission');
        permissionButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                const permissionForm = this.form

                if (permissionForm) {
                    permissionForm.submit();
                }
            });
        });
    </script>
    <script src="{{ asset('dist/js/custom/permission.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/product_list.min.js') }}"></script>
@endsection
