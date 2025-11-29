@extends('admin.layouts.app')
@section('page_title', __('Edit :x', ['x' => __('Premium Tools')]))
@section('css')
    <link rel="stylesheet" href="{{ asset('datta-able/plugins/summer-note/summernote-lite.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Modules/MediaManager/Resources/assets/css/media-manager.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Modules/Blog/Resources/assets/css/blog.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/findNReplaceSummernote.css') }}">
@endsection
@section('content')
    <div class="col-sm-12" id="page-container" data-val="edit">
        <div class="card">
            <div class="card-header">
                <h5><a href="{{ route('admin.premium.tools') }}">{{ __('Premium Tools') }}</a> >> {{ __('Edit') }}</h5>
            </div>
            <div class="card-body px-3" id="no_shadow_on_card">
                <div class="col-sm-12 m-t-20 form-tabs">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link font-bold active text-uppercase" id="home-tab" data-bs-toggle="tab" href="#home"
                               role="tab" aria-controls="home"
                               aria-selected="true">{{ __(':x Information', ['x' => __('Premium Tools')]) }}</a>
                        </li>
                    </ul>
                    <form action='{{ route('admin.premium.tools.update', $premium_tool->id) }}' method="post" class="form-horizontal"
                          id="blogForm" novalidate>
                        <div class="col-sm-12 tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="home" role="tabpanel"
                                 aria-labelledby="home-tab">
                                <input type="hidden" value="{{ csrf_token() }}" name="_token" id="token">
                                <input type="hidden" value="{{ $premium_tool->id }}" name="id" id="token">
                                <div class="row">
                                    <div class="col-sm-9">
                                        <div class="form-group row">
                                            <label for="first_name"
                                                   class="col-sm-2 col-form-label require pe-0">{{ __('Name') }}
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="text" placeholder="{{ __('Name') }}"
                                                       class="form-control inputFieldDesign" id="name" name="name"
                                                       required maxlength="191"
                                                       value="{{ !empty(old('name')) ? old('name') : $premium_tool->name }}"
                                                       oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')" style="width:400px">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="first_name"
                                                   class="col-sm-2 col-form-label require pe-0">{{ __('Price') }}
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="number" placeholder="{{ __('Price') }}"
                                                       class="form-control inputFieldDesign" id="price" name="price"
                                                       required maxlength="191"
                                                       value="{{ !empty(old('price')) ? old('price') : $premium_tool->price }}"
                                                       oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')" style="width:400px">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_title"
                                                   class="col-sm-2 text-left col-form-label">{{ __('Stock Limit') }}</label>
                                            <div class="col-sm-10">
                                                <input type="number" class="form-control inputFieldDesign" name="stock_limit"
                                                       placeholder="{{ __('Stock Limit') }}"
                                                       value="{{ !empty(old('stock_limit')) ? old('stock_limit') : $premium_tool->stock_limit }}" style="width:400px">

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
                                                    <option value="{{ \App\Models\PremiumTool::TYPE_GPT_ADD_PRODUCT}}" {{ old('type', $premium_tool->type) == \App\Models\PremiumTool::TYPE_GPT_ADD_PRODUCT ? 'selected' : ''}}>{{ __('GPT Chat Create') }}</option>
                                                    <option value="{{\App\Models\PremiumTool::TYPE_PREMIUM_ANALYTIC}}" {{ old('type', $premium_tool->type) == \App\Models\PremiumTool::TYPE_PREMIUM_ANALYTIC ? 'selected' : ''}}>{{ __('Premium Analytics') }}</option>
                                                    <option value="{{\App\Models\PremiumTool::TYPE_LISTING}}" {{ old('type', $premium_tool->type) == \App\Models\PremiumTool::TYPE_LISTING ? 'selected' : ''}} >{{ __('Listing Product') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="first_name"
                                                   class="col-sm-2 col-form-label require pe-0">{{ __('Status') }}
                                            </label>
                                            <div class="col-sm-10" style="width:420px">
                                                <select class="form-control sl_common_bx select2-hide-search"
                                                        id="status" name="status" required
                                                        oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                                    <option value="Active" {{ old('status', $premium_tool->status) == 'Active' ? 'selected' : ''}}>{{ __('Active') }}</option>
                                                    <option value="Inactive" {{ old('status', $premium_tool->status) == 'Inactive' ? 'selected' : ''}}>{{ __('Inactive') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="description"
                                                   class="col-sm-2 col-form-label require pe-0">{{ __('Description') }}
                                            </label>
                                            <div class="col-sm-10" style="width:420px">
                                                <textarea class="blog_message form-control" name="description" id="summernote">{{ $premium_tool->description }}</textarea>
                                                <label id="blog_messages-error" class="error"
                                                       for="blog_messages"></label>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 pb-2">
                                <a href="{{ route('admin.premium.tools') }}"
                                   class="btn all-cancel-btn custom-btn-cancel">{{ __('Cancel') }}</a>
                                <button class="btn custom-btn-submit" type="submit"
                                        id="btnSubmit">{{ __('Update') }}</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
    @include('mediamanager::image.modal_image')
@endsection
@section('js')
    <script src="{{ asset('datta-able/plugins/summer-note/summernote-lite.min.js') }}"></script>
            <script src="{{ asset('js/findNReplace.js') }}"></script>
                <script src="lang/en-US.js"></script>
    <script src="{{ asset('dist/js/custom/validation.min.js') }}"></script>
    <script src="{{ asset('js/policy.js') }}"></script>
@endsection
