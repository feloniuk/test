@extends('vendor.layouts.app')
@section('page_title', __('Premium Tools'))
@section('css')
    <link rel="stylesheet" href="{{ asset('datta-able/fonts/material/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/plugins/Responsive-2.2.5/css/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/plugins/bootstrap-daterangepicker/daterangepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/custom.min.css') }}">
@endsection

@section('content')
@php
    $vendorPremiumToolIds = $vendor->activePremiumToolTransactions->pluck('premium_tool_id')->all();
@endphp
    <!-- Main content -->
    <div class="row" id="vendor_dashboard_container">
        {{-- Wallet --}}
        @foreach($premium_tools as $premium_tool)
            <div class="col-sm-4">
{{--                <a href="{{ route('vendorTransaction.index') }}" target="_blank">--}}
                    <div class="card">
                        <div class="card-block">
                            <div class="row d-flex align-items-center">
                                <div class="col-auto">
                                    <span class="wallet-symbol f-30 text-c-yellow neg-transition-scale-svg ">
                                        {{$premium_tool->stock_limit}}
                                    </span>
                                </div>
                                <div class="col">
                                    <h5 class="font-weight-500">
                                        {{$premium_tool->name }}
                                    </h5>
                                    <span class="d-block text-uppercase font-weight-600 c-gray-5" style="color:#f4812f; font-size: 14px;">
                                        {{currency()->symbol . convertPrice(number_format($premium_tool->price, 2))}}
                                        @if($premium_tool->stock_limit == NULL)
                                        <span class='pricing-period'>{{ __('/month') }}</span>
                                        @endif
                                    </span>
                                    <span class="d-block font-weight-400 c-black-5" style="font-size: 11px">
                                       {!! $premium_tool->description !!}
                                    </span>
                                </div>
                                <div class="col-auto">
                                    @if($premium_tool->type == \App\Models\PremiumTool::TYPE_PREMIUM_ANALYTIC && $vendor->plan->name == env('PLAN_PROFESSIONAL'))
                                        {{ __('purchased') }}
                                    @else
                                    @if(in_array($premium_tool->id, $vendorPremiumToolIds))
                                        {{ __('purchased') }}
                                    @else
                                        <span class="wallet-symbol f-30 text-c-yellow neg-transition-scale-svg ">
                                        <form action="{{ route('store.vendor.premium.tool', $vendor->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="premium_tool_id" value="{{ $premium_tool->id }}">
                                            <button type="submit" class="btn btn-outline-primary" style="border-radius: 10px">{{ __('Buy') }}</button>
                                        </form>
                                    </span>
                                    @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
{{--                </a>--}}
            </div>
        @endforeach
    </div>
@endsection
@section('js')
    <script src="{{ asset('dist/plugins/DataTables-1.10.21/js/jquery.dataTablesCus.min.js') }}"></script>
    <script src="{{ asset('dist/plugins/Responsive-2.2.5/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('dist/js/moment.min.js') }}"></script>
    <script src="{{ asset('dist/plugins/bootstrap-daterangepicker/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('datta-able/plugins/chart-chartjs/js/Chart-2019.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/dashboard.min.js') }}"></script>
@endsection
