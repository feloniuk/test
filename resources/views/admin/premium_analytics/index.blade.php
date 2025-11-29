@extends('admin.layouts.app')
@section('page_title', __('Premium Analytics'))
@section('css')
    <link rel="stylesheet" href="{{ asset('dist/css/product.min.css') }}">
@endsection
@section('content')
    <!-- Main content -->
    <div class="col-sm-12 list-container" id="premium-list-container">
        <div class="card">
            <div class="card-header d-md-flex justify-content-between align-items-center">
                <h5> <a href="{{ route('premium_analytics.index') }}">{{ __('Premium Analytics') }}</a> </h5>
            </div>

            <div class="card-body px-4 premium-list-table need-batch-operation"
            data-namespace="\App\Models\Review" data-column="id">
                <div class="card-block pt-2 px-0">
                    <div class="col-sm-12">
                        @include('admin.layouts.includes.yajra-data-table')
                    </div>
                </div>
            </div>
            @include('admin.layouts.includes.delete-modal')
        </div>
    </div>
@endsection
@section('js')
    <script type="text/javascript">
        'use strict';
        var pdf = "{{'0'}}";
        var csv = "{{'0'}}";
        var startDate = "{!! isset($from) ? $from : 'undefined' !!}";
        var endDate   = "{!! isset($to) ? $to : 'undefined' !!}";
    </script>
    <script src="{{ asset('dist/js/custom/permission.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/validation.min.js') }}"></script>
@endsection
