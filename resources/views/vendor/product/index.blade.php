@extends('vendor.layouts.app')
@section('page_title', __('Products'))
@section('css')
<link rel="stylesheet" href="{{ asset('dist/css/product.min.css') }}">
<link rel="stylesheet" href="{{ asset('dist/css/vendor-responsiveness.min.css') }}">
<link rel="stylesheet" href="{{ asset('dist/css/custom-category.min.css') }}">
@endsection
@section('content')
    @php
        $isAdmin = false;
        $vendor = Auth()->user()->vendor()->vendor;
        $vendor_role = auth()->user()->roles->first();
        $catId = 0;
        $specificCat = 0;
        $specificSubCat = 1;
    @endphp

<!-- Main content -->
<!-- GPT chat -->
@if($vendor_role->slug == 'super-admin' ||
(isset($gpt_chat) && $gpt_chat->payment_status == 'Paid' &&
\Carbon\Carbon::parse($gpt_chat->trial_period)->isFuture()) && $openai_status)

<div id="home" class="card section">
    <div class="table-border-style blockable pb-11p">
        <div class="row form-tabs pb-20-res">
            <div class="col-md-12 mt-7p" id="myTabContent">
                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                    <div class="row">
                        <div class="col-md-9 p-1">
                            <div class="card-border">
                                <div class="card-body px-3-res px-32p">
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <button class="btn btn-outline-primary-cool mb-0 custom-btn-small update-productы- rounded-3" id="update-products-category">
                                                <span class="fa fa-plus"> &nbsp;</span>{{ __(':x', ['x' => __('AI assistant')]) }}</button>
                                        </div>
                                        <div class="col-sm-9" >

                                            <input class="form-control inputFieldDesign" id="custom-show"
                                                   placeholder="{{ __('Select Category') }}"
                                                   value="{{ $parentCategory ?? null }}" autocomplete="off">

                                            <div class="Content">
                                                <div class="d-flex">
                                                    <div class="drop-main custom-scroll shadow-sm" id="myDIV">
                                                        <ul class="Menu -vertical">
                                                            <div class="input-group p-2">
                                                                <input
                                                                    class="form-control border m-border input-height category-search {{ languageDirection() == 'ltr' ? 'border-end-0' : 'border-start-0' }}"
                                                                    type="search"
                                                                    placeholder="{{ __('Search') }}"
                                                                    data-seId={{ $catId }}>
                                                                <span class="input-group-append input-height">
                                                                    <button
                                                                        class="btn text-secondary bg-white border input-height {{ languageDirection() == 'ltr' ? ' border-start-0 rounded-end' : 'border-end-0 rounded-start' }}"
                                                                        type="button">
                                                                        <div class="icon-height">
                                                                            <i class="fa fa-search"></i>
                                                                        </div>
                                                                    </button>
                                                                </span>
                                                            </div>
                                                            <div class="custom-overflow" id="categorySearchDiv-{{ $catId++ }}">
                                                                @foreach ($categories as $category)
                                                                    @if (count($category->childrenCategories))
                                                                <li class="-hasSubmenu category-list categorySearchDiv-{{ $specificCat }}"
                                                                    id="list-{{ $category->id }}"
                                                                    data-catId="{{ $category->id }}"
                                                                    data-name="{{ $category->name }}">
                                                                    <a
                                                                        href="javascript:void(0)">{{ wrapIt($category->name, 20, ['columns' => 3, 'trim' => true, 'trimLength' => 25]) }}</a>
                                                                    <ul>
                                                                        <div class="input-group p-2">
                                                                            <input
                                                                                class="form-control {{ languageDirection() == 'ltr' ? 'border-end-0' : 'border-start-0' }} border m-border input-height category-search"
                                                                                type="search"
                                                                                placeholder="{{ __('Search') }}"
                                                                                data-seId={{ $catId }}>
                                                                            <span
                                                                                class="input-group-append input-height">
                                                                                <button
                                                                                    class="btn text-secondary bg-white {{ languageDirection() == 'ltr' ? ' border-start-0 rounded-end' : 'border-end-0 rounded-start' }} input-height border ms-n5"
                                                                                    type="button">
                                                                                    <div
                                                                                        class="icon-height">
                                                                                        <i
                                                                                            class="fa fa-search"></i>
                                                                                    </div>
                                                                                </button>
                                                                            </span>
                                                                        </div>
                                                                        <div class="custom-overflow" id="categorySearchDiv-{{ $catId++ }}">

                                                                        </div>
                                                                    </ul>
                                                                </li>
                                                                        @else
                                                                <li class="category-list clicked categorySearchDiv-{{ $specificCat }}"
                                                                    id="list-{{ $category->id }}"
                                                                    data-catId="{{ $category->id }}"
                                                                    data-name="{{ $category->name }}">
                                                                    <a
                                                                        href="javascript:void(0)">{{ wrapIt($category->name, 20, ['columns' => 3, 'trim' => true, 'trimLength' => 25]) }}</a>
                                                                </li>
                                                                    @endif
                                                                @endforeach
                                                            </div>
                                                        </ul>

                                                        <nav aria-label="breadcrumb"
                                                             class="mt-2 current-section">
                                                            <ol class="breadcrumb custom-breadcrumb text-sm">
                                                                <span
                                                                    class="inline-block {{ languageDirection() == 'ltr' ? 'me-2' : 'ms-2' }}">{{ __('Current section') }}:
                                                                </span>
                                                            </ol>
                                                        </nav>

                                                        <div class="d-flx align-items-center">
                                                            <a class="btn-confirms h-33p w-88p" disabled
                                                               id="categorySubmit">{{ __('Confirm') }}</a>
                                                            <a class="btn-add"
                                                               id="categoryCancel">{{ __('Cancel') }}</a>
                                                            <a class="f-14 color-2c {{ languageDirection() == 'ltr' ? 'ms-2' : 'me-2' }} text-black cursor-pointer font-weight-500"
                                                               id="categoryClear">{{ __('Clear') }}</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" name="category_id" id="category_id"
       value="{{ isset($product) ? optional($product->productCategory)->category_id ?? 1 : 1 }}">
</div>
    @endif
<!-- End GPT chat -->
<div class="card">
    <div class="card-header d-md-flex justify-content-between align-items-center">
        <h5>{{ __('Products') }}</h5>
        <div class="mt-md-0 mt-2">
            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#batchDelete" class="btn btn-outline-primary mb-0 custom-btn-small d-none">
                <span class="feather icon-trash-2 {{ languageDirection() == 'ltr' ? 'me-1' : 'ms-1' }}"></span>
                        {{ __('Batch Delete') }} (<span class="batch-delete-count">0</span>)
            </a>
                    @if($vendor_role->slug == 'super-admin'  || $vendor->plan->name == env('PLAN_PROFESSIONAL') || (isset($premium_analytic) && $premium_analytic->payment_status == 'Paid' && \Carbon\Carbon::parse($premium_analytic->trial_period)->isFuture()) )
            <a href="{{ route('vendor.premium_analytics.index') }}" class="btn btn-outline-primary-cool custom-btn-small mb-0">
                        {{ __('Premium Analytics') }}
            </a>
                    @endif
            <a href="{{ route('vendor.product.create') }}" class="btn btn-outline-primary custom-btn-small mb-0">
                <span class="fa fa-plus"> &nbsp;</span>{{ __('Add Product') }}
            </a>
            <button class="btn btn-outline-primary custom-btn-small collapsed filterbtn mb-0 me-0" type="button"
                    data-bs-toggle="collapse" data-bs-target="#filterPanel" aria-expanded="true"
                    aria-controls="filterPanel"><span class="fas fa-filter">&nbsp;</span>{{ __('Filter') }}</button>
        </div>
    </div>

    <div class="card-header p-0 collapse" id="filterPanel">
        <div class="row mx-2 my-3">
            <div class="col-md-3">
                <select class="select2default filter filter-drop-down" name="brand">
                    <option value="">{{ __('All Brands') }}</option>
                            @foreach ($productBrands as $brand)
                    <option value="{{ $brand->id }}">
                                    {{ $brand->name }}</option>
                            @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <select class="select2default filter filter-drop-down" name="category">
                    <option value="">{{ __('All Categories') }}</option>
                            @foreach ($productCategories as $category)
                    <option value="{{ $category->id }}">
                                    {{ $category->name }}</option>
                            @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <select class="select2-hide-search filter filter-drop-down" name="stock">
                    <option>{{ __('All Stock Status') }}</option>
                    <option value="instock">{{ __('In Stock') }}</option>
                    <option value="backorder">{{ __('On Backorder') }}</option>
                    <option value="outofstock">{{ __('Out Of Stock') }}</option>
                </select>
            </div>

            <div class="col-md-3">
                <select class="select2-hide-search filter" name="status">
                    <option>{{ __('All Status') }}</option>
                    <option value="Published">{{ __('Published') }}</option>
                    <option value="Draft">{{ __('Draft') }}</option>
                    <option value="Pending Review">{{ __('Pending Review') }}</option>
                </select>
            </div>

            <div class="col-md-3 margin-top-1p">
                <select class="select2-hide-search filter product_type" name="type">
                    <option value="">{{ __('All Products') }}</option>
                    <option value="{{ \App\Enums\ProductType::$Simple }}">{{ \App\Enums\ProductType::$Simple }}</option>
                    <option value="{{ \App\Enums\ProductType::$Variable }}">{{ \App\Enums\ProductType::$Variable }}</option>
                    <option value="{{ \App\Enums\ProductType::$Grouped }}">{{ \App\Enums\ProductType::$Grouped }}</option>
                    <option value="{{ \App\Enums\ProductType::$External }}">{{ \App\Enums\ProductType::$External }}</option>
                </select>
            </div>

            <div class="col-md-3 margin-top-1p display_none sub_type">
                <select class="select2-hide-search filter" name="sub_type">
                    <option value="">{{ __('All Types') }}</option>
                    <option value="meta_downloadable">{{ __('Downloadable') }}</option>
                    <option value="meta_virtual">{{ __('Virtual') }}</option>
                            @includeIf('b2b::admin.b2b-option')
                </select>
            </div>

        </div>
    </div>
    <div class="card-body px-4 table-field exportButton need-batch-operation"
         data-namespace="\App\Models\Product" data-column="code">
        <div class="card-block pt-2 px-0">
            <div class="col-sm-12 vendor-product-table">
                        @include('vendor.layouts.includes.yajra-data-table')
            </div>
        </div>
    </div>
            @include('vendor.layouts.includes.delete-modal')
</div>
@endsection

@section('js')
<script type="text/javascript">
    'use strict';
    var pdf = "{{ in_array('App\Http\Controllers\Vendor\ProductController@pdf', $prms ?? []) ? '1' : '0' }}";
    var csv = "{{ in_array('App\Http\Controllers\Vendor\ProductController@csv', $prms ?? []) ? '1' : '0' }}";
</script>
<script src="{{ asset('dist/js/custom/permission.min.js') }}"></script>
<script src="{{ asset('dist/js/custom/product_list.min.js') }}"></script>
<script src="{{ asset('dist/js/custom/custom-category.min.js') }}"></script>

<script>
    var parentCategoryId = {{ isset($product) ? json_encode($parentCategoryId) : json_encode([]) }};
    var buttonIsDisable = parentCategoryId !== '';
    loadListProduct(buttonIsDisable);
    var confirmTextCurrentSection = '';

    $(document).ready(function() {
        $('#update-products-category').on('click', function() {

             if(!{{$gpt_chat}}) {
                 showNotification('danger', jsLang('Premium plan is not activated'));
                 return;
              }

            var categoryId = $('#category_id').val();

            if ($('#custom-show').val()) {

                var token = $('input[name="_token"]').val();

                $.ajax({
                    url: SITE_URL + '/products/updateAi',
                    method: 'POST',
                    data: {
                        _token: token,
                        category_id: categoryId
                    },
                    success: function(response) {
                        handleSuccessResponse(response.response);
                    },
                    error: function(xhr, status, error) {
                        handleErrorResponse(xhr.responseJSON.message);
                    }
                });
            } else {
                showNotification('danger', jsLang('No category selected'));
            }
        });
    });

    function handleSuccessResponse(response) {

        if (response.status && response.status.code == '200') {
            showNotification('success', response.status.message);
        } else {
            showNotification('danger', response.status.message);
        }
    }

    function handleErrorResponse(error) {
        showNotification('danger',error);
    }

    function showNotification(type, message) {
        $('.top-notification').removeClass('d-none').find('.alert').addClass(`alert-${type}`)
                .removeClass(`alert-${type === 'success' ? 'danger' : 'success'}`).find('.alertText').text(message);
        $('.top-notification').siblings('.noti-alert').remove();
    }
</script>
    @if (!empty($parentCategory))
        @foreach (explode(' / ', $parentCategory) as $key => $parent)
<script>
    confirmTextCurrentSection +=
        `<li class="breadcrumb-item" data-catId = {{ $parentCategoryId[$key] ?? null }}><a class="custom-a" href="javascript:void(0)">{{ $parent }}</a></li>`;
</script>
        @endforeach
    @endif
@endsection
