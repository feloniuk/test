@extends('vendor.layouts.app')
@section('page_title', __('Edit :x', ['x' => __('Policy Shipping')]))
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
                <h5>{{ __('Policy Shipping') }}</h5>
            </div>
            <div class="card-body px-3" id="no_shadow_on_card">
                <div class="col-sm-12 m-t-20 form-tabs">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link font-bold active text-uppercase" id="home-tab" data-bs-toggle="tab" href="#home"
                               role="tab" aria-controls="home"
                               aria-selected="true">{{ __(':x Information', ['x' => __('Policy Shipping')]) }}</a>
                        </li>
                    </ul>
                    <form action='{{ route('vendor.policy.update', $policy->id) }}' method="post" class="form-horizontal"
                          id="blogForm" enctype="multipart/form-data" novalidate>
                        <div class="col-sm-12 tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="home" role="tabpanel"
                                 aria-labelledby="home-tab">
                                <input type="hidden" value="{{ csrf_token() }}" name="_token" id="token">
                                <input type="hidden" value="{{ $policy->id }}" name="id" id="token">
                                <div class="row">
                                    <div class="col-sm-9">
                                        <div class="form-group row">
                                            <label for="first_name"
                                                   class="col-sm-2 col-form-label require pe-0">{{ __('Title') }}
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="text" placeholder="{{ __('Title') }}"
                                                       class="form-control inputFieldDesign" id="title" name="title"
                                                       required maxlength="191"
                                                       value="{{ !empty(old('title')) ? old('title') : $policy->title }}"
                                                       oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="first_name"
                                                   class="col-sm-2 col-form-label require pe-0">{{ __('Slug') }}
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="text" placeholder="{{ __('Slug') }}"
                                                       class="form-control inputFieldDesign" id="slug" name="slug"
                                                       required maxlength="191"
                                                       value="{{ !empty(old('slug')) ? old('slug') : $policy->slug }}"
                                                       oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="description"
                                                   class="col-sm-2 col-form-label require pe-0">{{ __('Description') }}
                                            </label>
                                            <div class="col-sm-10">
                                                <textarea class="blog_message form-control" name="description" id="summernote">{{ $policy->description }}</textarea>
                                                <label id="blog_messages-error" class="error"
                                                       for="blog_messages"></label>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 pb-2">
                                <a href="{{ route('vendor.profile') }}"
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
