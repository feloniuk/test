@extends('admin.layouts.app')
@section('page_title', __('Premium Tools Create'))
@section('css')
    <link rel="stylesheet" href="{{ asset('Modules/Blog/Resources/assets/css/blog.min.css') }}">
    <link rel="stylesheet" href="{{ asset('datta-able/plugins/summer-note/summernote-lite.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Modules/MediaManager/Resources/assets/css/media-manager.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/findNReplaceSummernote.css') }}">

@endsection
@section('content')
    <div class="col-sm-12" id="page-container">
        <div class="card">
            <div class="card-header">
                <h5><a href="{{ route('admin.premium.tools') }}">{{ __('Premium Tools') }}</a> >> {{ __('Create') }}</h5>
            </div>
            <div class="card-body px-3" id="no_shadow_on_card">
                <div class="col-sm-12 m-t-20 form-tabs">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link font-bold active text-uppercase" id="home-tab" data-bs-toggle="tab"
                               href="#home"
                               role="tab" aria-controls="home"
                               aria-selected="true">{{ __(':x Information', ['x' => __('Premium Tools')]) }}</a>
                        </li>
                    </ul>
                    <div class="col-sm-12 tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <form action="{{ route('admin.premium.tools.store') }}" method="post" class="form-horizontal"
                                  id="blogForm"
                                   onsubmit="return formValidation()" novalidate>
                                <input type="hidden" value="{{ csrf_token() }}" name="_token" id="token">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group row">
                                            <label for="first_name"
                                                   class="col-sm-2 col-form-label require pr-0">{{ __('Name') }}
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="text" placeholder="{{ __('Name') }}"
                                                       class="form-control inputFieldDesign" id="name" name="name"
                                                       value="{{ !empty(old('name')) ? old('name') : '' }}" style="width:400px">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="first_name"
                                                   class="col-sm-2 col-form-label require pr-0">{{ __('Price') }}
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="number" class="form-control" id="price"
                                                       name="price" value="{{ !empty(old('price')) ? old('price') : '' }}" style="width:400px">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="meta_title"
                                                   class="col-sm-2 text-left col-form-label">{{ __('Stock Limit') }}</label>
                                            <div class="col-sm-10">
                                                <input type="number" class="form-control inputFieldDesign" id="stock_limit"
                                                       name="stock_limit" placeholder="{{ __('Stock Limit') }}"
                                                       value="{{ old('stock_limit') }}" style="width:400px">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="first_name"
                                                   class="col-sm-2 col-form-label require pr-0">{{ __('Type') }}
                                            </label>
                                            <div class="col-sm-10" style="width:420px">
                                                <select class="form-control sl_common_bx select2-hide-search" id="type"
                                                        name="type" >
                                                    <option value="">{{ __('Select One') }}</option>
                                                    <option value="{{ \App\Models\PremiumTool::TYPE_GPT_ADD_PRODUCT}}" >{{ __('GPT Chat Create') }}</option>
                                                    <option value="{{\App\Models\PremiumTool::TYPE_PREMIUM_ANALYTIC}}" >{{ __('Premium Analytics') }}</option>
                                                    <option value="{{\App\Models\PremiumTool::TYPE_LISTING}}" >{{ __('Listing Product') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="first_name"
                                                   class="col-sm-2 col-form-label require pr-0">{{ __('Status') }}
                                            </label>
                                            <div class="col-sm-10" style="width:420px">
                                                <select class="form-control sl_common_bx select2-hide-search" id="status"
                                                        name="status" >
                                                    <option value="">{{ __('Select One') }}</option>
                                                    <option value="Active" >{{ __('Active') }}</option>
                                                    <option value="Inactive" >{{ __('Inactive') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="description"
                                                   class="col-sm-2 col-form-label require pr-0">{{ __('Description') }}
                                            </label>
                                            <div class="col-sm-10" style="width:420px">
                                                <textarea class="blog_message form-control" name="description"
                                                          id="summernote">{{ old('description') }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="px-0 pt-4 pb-2">
                                    <a href="{{ route('admin.premium.tools') }}"
                                       class="btn all-cancel-btn custom-btn-cancel">{{ __('Cancel') }}</a>
                                    <button class="btn custom-btn-submit" id="btnSubmit">{{ __('Create') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    @include('mediamanager::image.modal_image')

                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script src="{{ asset('datta-able/plugins/summer-note/summernote-lite.min.js') }}"></script>
        <script src="{{ asset('js/findNReplace.js') }}"></script>
            <script src="lang/en-US.js"></script>
    <script src="{{ asset('dist/js/custom/validation.min.js') }}"></script>
    <script src="{{ asset('js/policy.js') }}"></script>

@endsection
