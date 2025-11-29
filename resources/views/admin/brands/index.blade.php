@extends('admin.layouts.app')
@section('page_title', __('Brands'))
@section('css')
    <link rel="stylesheet" href="{{ asset('dist/css/product.min.css') }}">
@endsection
@section('content')
    <!-- Main content -->
    <div class="col-sm-12 list-container" id="brand-list-container">
        <div class="card">
            <div class="card-header d-md-flex justify-content-between align-items-center">
                <h5> <a href="{{ route('brands.index') }}">{{ __('Brands') }}</a> </h5>
                <div class="d-md-flex justify-content-end align-items-center">
                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#batchDelete" class="btn btn-outline-primary mb-0 custom-btn-small d-none">
                        <span class="feather icon-trash-2 {{ languageDirection() == 'ltr' ? 'me-1' : 'ms-1' }}"></span>
                        {{ __('Batch Delete') }} (<span class="batch-delete-count">0</span>)
                    </a>
                    <a href="{{ route('request.brands.index') }}" class="btn btn-outline-primary mb-0 custom-btn-small">
                        <span style="color: #0ad028">{{$count_brand_request}} &nbsp;</span>{{ __('Request Brand') }}
                    </a>
                    <a href="{{ route('verify.brands.index') }}" class="btn btn-outline-primary mb-0 custom-btn-small">
                        <span style="color: #0ad028"> {{$count_brand_verify}}&nbsp;</span>{{ __('Verify Brand') }}
                    </a>
                    @if (in_array('App\Http\Controllers\BrandController@create', $prms ?? []))
                        <a href="{{ route('brands.create') }}" class="btn btn-outline-primary mb-0 custom-btn-small">
                            <span class="fa fa-plus"> &nbsp;</span>{{ __('Add Brand') }}
                        </a>
                    @endif
                    <button class="btn btn-outline-primary custom-btn-small mb-0 {{ languageDirection() == 'ltr' ? 'me-0' : 'ms-0' }} collapsed filterbtn" type="button" data-bs-toggle="collapse" data-bs-target="#filterPanel" aria-expanded="true" aria-controls="filterPanel"><span class="fas fa-filter">&nbsp;</span>{{ __('Filter') }}</button>
                </div>
            </div>
            <div class="card-header p-0 collapse" id="filterPanel">
                <div class="row mx-2 my-3">
                    <div class="col-md-3">
                        <select class="select2-hide-search filter" name="status">
                            <option>{{ __('All Status') }}</option>
                            <option value="Active">{{ __('Active') }}</option>
                            <option value="Inactive">{{ __('Inactive') }}</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="card-body product-table px-4 need-batch-operation"
                data-namespace="\App\Models\Brand" data-column="id">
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
        var pdf = "{{ (in_array('App\Http\Controllers\BrandController@pdf', $prms ?? [])) ? '1' : '0' }}";
        var csv = "{{ (in_array('App\Http\Controllers\BrandController@csv', $prms ?? [])) ? '1' : '0' }}";
    </script>
    <script src="{{ asset('dist/js/custom/permission.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/brand.min.js') }}"></script>
@endsection
