@extends('admin.layouts.app')
@section('page_title', __('Policy'))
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
                <h5><a href="{{ route('policy.index') }}">{{ __('Policy') }}</a> >> {{ __('Create') }}</h5>
            </div>
            <div class="card-body px-3" id="no_shadow_on_card">
                <div class="col-sm-12 m-t-20 form-tabs">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link font-bold active text-uppercase" id="home-tab" data-bs-toggle="tab"
                               href="#home"
                               role="tab" aria-controls="home"
                               aria-selected="true">{{ __(':x Information', ['x' => __('Policy')]) }}</a>
                        </li>
                    </ul>
                    <div class="col-sm-12 tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <form action="{{ route('policy.store') }}" method="post" class="form-horizontal"
                                  id="blogForm"
                                  enctype="multipart/form-data" onsubmit="return formValidation()" novalidate>
                                <input type="hidden" value="{{ csrf_token() }}" name="_token" id="token">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group row">
                                            <label for="first_name"
                                                   class="col-sm-2 col-form-label require pr-0">{{ __('Role') }}
                                            </label>
                                            @php
                                                $roles = \App\Models\RolePolicy::all();
                                            @endphp
                                            <div class="col-sm-10">
                                                <select class="form-control sl_common_bx select2-hide-search" id="role"
                                                        name="role">
                                                    <option value="">{{ __('Select One') }}</option>
                                                    @foreach ($roles as $role)
                                                        <option value="{{ $role->title }}"
                                                            {{ $role->title == old('role') ? 'selected' : '' }}>
                                                            {{ $role->title }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="first_name"
                                                   class="col-sm-2 col-form-label require pr-0">{{ __('Title') }}
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="text" placeholder="{{ __('Title') }}"
                                                       class="form-control inputFieldDesign" id="title" name="title"
                                                       value="{{ !empty(old('title')) ? old('title') : '' }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="first_name"
                                                   class="col-sm-2 col-form-label require pr-0">{{ __('Slug') }}
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" id="slug"
                                                       name="slug" value="{{ !empty(old('slug')) ? old('slug') : '' }}">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-group">
                                                <input type="file" id="image" name="image">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="meta_title"
                                                   class="col-sm-2 text-left col-form-label">{{ __('Meta Title') }}</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control inputFieldDesign" id="title"
                                                       name="meta_title" placeholder="{{ __('Meta Title') }}"
                                                       value="{{ old('title') }}">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="meta_description"
                                                   class="col-sm-2 text-left col-form-label">{{ __('Meta Description') }}</label>
                                            <div class="col-sm-10">
                                                <textarea class="form-control" name="meta_description"> </textarea>
                                            </div>
                                        </div>
                                        {{--                                                                                <div class="form-group row">--}}
                                        {{--                                                                                    <label class="col-sm-2 control-label">{{ __('Featured Image') }}</label>--}}
                                        {{--                                                                                    <div class="col-sm-10">--}}
                                        {{--                                                                                        <div class="custom-file has-media-manager has-thumbnail" data-val="single"--}}
                                        {{--                                                                                             id="image-status">--}}
                                        {{--                                                                                            <input class="form-control up-images attachment d-none" name="attachment"--}}
                                        {{--                                                                                                   id="validatedCustomFile" accept="image/*">--}}
                                        {{--                                                                                            <label class="custom-file-label overflow_hidden position-relative d-flex align-items-center"--}}
                                        {{--                                                                                                   for="validatedCustomFile">{{ __('Upload image') }}</label>--}}
                                        {{--                                                                                        </div>--}}
                                        {{--                                                                                        <div class="d-flex" id="blog-image">--}}
                                        {{--                                                                                            <!-- img will be shown here -->--}}

                                        {{--                                                                                        </div>--}}
                                        {{--                                                                                    </div>--}}
                                        {{--                                                                                </div>--}}
                                        <div class="form-group row">
                                            <label for="description"
                                                   class="col-sm-2 col-form-label require pr-0">{{ __('Description') }}
                                            </label>
                                            <div class="col-sm-10">
                                                <textarea class="blog_message form-control" name="description"
                                                          id="summernote">{{ old('description') }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="px-0 pt-4 pb-2">
                                    <a href="{{ route('policy.index') }}"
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
