@extends('vendor.layouts.app')
@section('page_title', __('Edit :x', ['x' => __('Brands')]))
@section('css')
    {{-- LightBox  --}}
    <link rel="stylesheet" href="{{ asset('dist/plugins/lightbox/css/lightbox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Modules/MediaManager/Resources/assets/css/media-manager.min.css') }}">
@endsection
@section('content')
    <!-- Main content -->
    <div class="col-md-12" id="brand-edit-container">
        <div class="card">
            <div class="card-header">
                <h5 style=""> <a href="{{ route('vendor.brands.index') }}">{{ __('Brands') }} </a>
                    {{ __('Edit :x', ['x' => __('Brand')]) }}</h5>
            </div>
            <div class="card-block table-border-style">
                <div class="row form-tabs">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active text-uppercase fragment-url font-bold" id="home-tab" data-bs-toggle="tab"
                               href="#home" role="tab" aria-controls="home"
                               aria-selected="false">{{ __(':x Information',['x' => __('Brand')]) }}</a>
                        </li>
                    </ul>
                    <div class="col-md-12 tab-content form-edit-con mt-5" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel"
                             aria-labelledby="home-tab">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8">
                            <form action="{{ route('vendor.brands.update', $brands->id) }}" method="post" id="brandAdd"
                                  class="form-horizontal col-md-12" enctype="multipart/form-data">
                                <input type="hidden" value="{{ csrf_token() }}" name="_token" id="token">
                                <div class="row">
                                    <div class="col-md-2 col-xl-2 mt-2">
                                        <div class="form-group">
                                            <div class="col-md-9">
                                                <div class="fixSize user-img-con">
                                                    <a class="cursor_pointer" href='{{ $brands->fileUrl() }}'
                                                       data-lightbox="image-1">
                                                        <img class="profile-user-img img-responsive fixSize rounded-circle neg-transition-scale" src='{{ $brands->fileUrl() }}' alt="{{ __('Image') }}" class="img-thumbnail img-fluid attachment-styles">
                                                    </a>
                                                </div>
                                                <div>
                                                    @if($brands->verify == 0)
                                                    <h5 style="margin-top: 10px; color: darkred">
                                                        {{ __('Brand Not Verified') }}
                                                    </h5>
                                                    @endif

                                                @if($brands->verify == 1)
                                                            <h5 style="margin-top: 10px; color: green">
                                                            {{ __('Brand Verified') }}
                                                        </h5>
                                                    @endif

                                                    @if($brands->verify == 2)
                                                            <h5 style="margin-top: 10px; color: darkred">
                                                                {{ __('Refusal Of Verification') }}
                                                            </h5>
                                                        @endif
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-md-8 form-container">
                                        <div class="form-group row">
                                            <label for="name" class="control-label require {{ languageDirection() == 'ltr' ? 'pe-3' : 'ps-3' }}">{{ __('Name') }}
                                            </label>
                                            <div class="col-md-12">
                                                <input type="text" placeholder="{{ __('Name') }}"
                                                       class="form-control form-width inputFieldDesign" id="name"
                                                       @if($vendor->id != $brands->vendor_id)
                                                           disabled
                                                           @endif
                                                       name="name" value="{{ $brands->name }}" required oninv
                                                       alid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="description" class="col-md-3 control-label">{{ __('Description') }}
                                            </label>
                                            <div class="col-md-12">
                                                <textarea name="description" @if($vendor->id != $brands->vendor_id)
                                                disabled
                                                          @endif class="form-control form-width">{{ $brands->description }}</textarea>
                                            </div>
                                        </div>
                                        @if($brands->verify == 0 || $brands->verify == 2 )
                                        <div class="form-group row">
                                            <label for="Status"
                                                   class="col-md-3 control-label">{{ __('Status') }}</label>
                                            <div class="col-md-12">
                                                <input type="hidden" value="{{'Inactive'}}" name="status" id="status">

                                                <select class="form-control select2-hide-search inputFieldDesign"
                                                        name="" id="" disabled>
                                                    <option value="Active"
                                                        {{ $brands->status == 'Active' ? 'selected' : '' }}>
                                                        {{ __('Active') }}</option>
                                                    <option value="Inactive"
                                                        {{ $brands->status == 'Inactive' ? 'selected' : '' }}>
                                                        {{ __('Inactive') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                                @else
                                                    <div class="form-group row">
                                                        <label for="Status"
                                                               class="col-md-3 control-label">{{ __('Status') }}</label>
                                                        <div class="col-md-12">
                                                    <select class="form-control select2-hide-search inputFieldDesign"
                                                            name="status" id="status" >
                                                        <option value="Active"
                                                            {{ $brands->status == 'Active' ? 'selected' : '' }}>
                                                            {{ __('Active') }}</option>
                                                        <option value="Inactive"
                                                            {{ $brands->status == 'Inactive' ? 'selected' : '' }}>
                                                            {{ __('Inactive') }}</option>
                                                    </select>
                                                        </div>
                                                    </div>
                                                @endif
                                        @if($brands->vendor_id == $vendor->id)
                                        <div class="form-group row">
                                            <label class="col-sm-3 control-label">{{ __('Upload Image') }}</label>
                                            <div class="col-sm-12">
                                                <div class="custom-file" data-val="single" id="image-status">
                                                    <input class="form-control up-images attachment d-none inputFieldDesign"
                                                           name="attachment" id="validatedCustomFile" accept="image/*">
                                                    <label class="custom-file-label overflow_hidden position-relative d-flex align-items-center"
                                                           for="validatedCustomFile">{{ __('Upload image') }}</label>
                                                </div>

                                                <div id="img-container">
                                                    <div class="d-flex flex-wrap mt-2">
                                                        @if(!empty($brands->objectFile->file_id))
                                                            <div class="position-relative border boder-1 p-1 {{ languageDirection() == 'ltr' ? 'ms-2' : 'me-2' }} rounded mt-2">
                                                                <div
                                                                    class="position-absolute rounded-circle text-center img-remove-icon">
                                                                    <i class="fa fa-times"></i>
                                                                </div>
                                                                <input type="hidden" name="file_id[]" value="{{ optional($brands->objectFile)->file_id }}">
                                                                <img class="upl-img neg-transition-scale" class="p-1"
                                                                     src="{{ $brands->fileUrl() }}" alt="{{ __('Image') }}">
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2 control-label"></div>
                                    <div class="col-md-9 btn-con">
                                        <a href="{{ route('vendor.brands.index') }}"
                                           class="btn custom-btn-cancel all-cancel-btn">{{ __('Cancel') }}</a>
                                        @if($brands->vendor_id == $vendor->id)
                                        <button class="btn custom-btn-submit" type="submit" id="btnSubmit"><i
                                                class="comment_spinner spinner fa fa-spinner fa-spin custom-btn-small display_none"></i><span
                                                id="spinnerText">{{ __('Update') }}</span>
                                        @endif

                                    </div>
                                </div>
                            </form>
                        </div>
                                    @if($vendor->id !== $vendor_admin_id)
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-8 form-container">
                                                <div class="form-group row">
                                                    <label for="name" class="control-label  {{ languageDirection() == 'ltr' ? 'pe-3' : 'ps-3' }}">{{ __('Document') }}
                                                    </label>
                                                    <ul style="display: flex; list-style: none; flex-wrap: wrap;">
                                                        @foreach($files as $file)
                                                            <li style="margin-top: 10px; margin-right: 10px;">
                                                                <div class="col-md-12">
                                                                    <img src="{{ route('vendor.files.show.image', ['filename' => $file->file_name]) }}" alt="{{$file->file_name}}" style="width: 90px; height: 90px; border-radius: 10px;">
                                                                    <a href="{{ route('vendor.files.show', ['filename' => $file->file_name]) }}" target="_blank" style="margin-left: 20px">
                                                                        {{ __('View / Download') }}
                                                                    </a><br>
                                                                    <form action="{{ route('vendor.delete.file', ['filename' => $file->file_name]) }}" method="POST" style="margin-top: 10px">
                                                                        @csrf
                                                                        <button type="submit">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 384 512">
                                                                                <path d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z" fill="red" />
                                                                            </svg>
                                                                        </button>
                                                                    </form>
                                                                </div>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @if($brands->verify !== 1)
                                                        <form action="@if($brand_request){{ route('vendor.brands.uploadFile.edit') }}@else{{ route('vendor.brands.uploadFile') }} @endif" method="POST" enctype="multipart/form-data" style="margin-top: 10px">
                                                            @csrf
                                                            <input type="hidden" name="brand_id" id="brand_id"
                                                                   value="{{ $brands->id }}">
                                                            <input type="file" name="files[]" multiple required>
                                                            <button type="submit" class="btn custom-btn-submit" style="margin-top: 15px">{{ __('Save Files') }}</button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                        @endif
                        </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('mediamanager::image.modal_image')

@endsection
@section('js')
    <script src="{{ asset('dist/plugins/lightbox/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/brand.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/validation.min.js') }}"></script>
@endsection

