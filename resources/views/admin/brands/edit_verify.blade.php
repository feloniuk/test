@extends('admin.layouts.app')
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
                <h5> <a href="{{ route('verify.brands.index') }}">{{ __('Brands Verify') }} </a>
                    >>{{ __('Edit :x', ['x' => __('Brand')]) }}</h5>
            </div>
            <div class="card-block table-border-style">
                <div class="row form-tabs">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active text-uppercase fragment-url font-bold" id="home-tab" data-bs-toggle="tab"
                               href="#home" role="tab" aria-controls="home"
                               aria-selected="false">{{ __(':x Information',['x' => __('Brand Verify')]) }}</a>
                        </li>
                    </ul>
                    <div class="col-md-12 tab-content form-edit-con mt-5" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel"
                             aria-labelledby="home-tab">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8">
                                        <form action="{{ route('brands.update', $brands->id) }}" method="post" id="brandAdd"
                                              class="form-horizontal col-md-12" enctype="multipart/form-data">
                                            <input type="hidden" value="{{ csrf_token() }}" name="_token" id="token">
                                            <div class="row">
                                                <div class="col-md-3 col-xl-2 mt-2">
                                                    <div class="form-group">
                                                        <div class="col-md-9">
                                                            <div class="fixSize user-img-con">
                                                                <a class="cursor_pointer" href='{{ $brands->fileUrl() }}'
                                                                   data-lightbox="image-1">
                                                                    <img class="profile-user-img img-responsive fixSize rounded-circle neg-transition-scale" src='{{ $brands->fileUrl() }}' alt="{{ __('Image') }}" class="img-thumbnail img-fluid attachment-styles">
                                                                </a>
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
                                                                   name="name" value="{{ $brands->name }}" required oninv
                                                                   alid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label for="description" class="col-md-3 control-label">{{ __('Description') }}
                                                        </label>
                                                        <div class="col-md-12">
                                                            <textarea name="description" class="form-control form-width">{{ $brands->description }}</textarea>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label for="Status"
                                                               class="col-md-3 control-label">{{ __('Status') }}</label>
                                                        <div class="col-md-12">
                                                            <select class="form-control select2-hide-search inputFieldDesign"
                                                                    name="status" id="status">
                                                                <option value="Active"
                                                                    {{ $brands->status == 'Active' ? 'selected' : '' }}>
                                                                    {{ __('Active') }}</option>
                                                                <option value="Inactive"
                                                                    {{ $brands->status == 'Inactive' ? 'selected' : '' }}>
                                                                    {{ __('Inactive') }}</option>
                                                            </select>
                                                        </div>
                                                    </div>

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

                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-2 control-label"></div>
                                                <div class="col-md-9 btn-con">
                                                    <a href="{{ route('brands.index') }}"
                                                       class="btn custom-btn-cancel all-cancel-btn">{{ __('Cancel') }}</a>
                                                    <button class="btn custom-btn-submit" type="submit" id="btnSubmit"><i
                                                            class="comment_spinner spinner fa fa-spinner fa-spin custom-btn-small display_none"></i><span
                                                            id="spinnerText">{{ __('Update') }}</span></button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-8 form-container">
                                                <div class="form-group row">
                                                    <label for="name" class="control-label  {{ languageDirection() == 'ltr' ? 'pe-3' : 'ps-3' }}">{{ __('Document') }}
                                                    </label>
                                                    <ul>
                                                        @foreach($files as $file)

                                                            <li style="margin-top: 10px">
                                                                <div class="col-md-12">
                                                                    <img src="{{ route('admin.files.show.image', ['filename' => $file->file_name]) }}" alt="{{$file->file_name}}" style="width: 90px; height: 90px; border-radius: 10px;">
                                                                    <a href="{{ route('admin.files.show', ['filename' => $file->file_name]) }}" target="_blank" style="margin-left: 20px">
                                                                        {{ __('View / Download') }}
                                                                    </a><br>
                                                                </div>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-8 btn-con" style="display: flex; justify-content: space-between;">
                                                @if($brand_request->verify == 1)

                                                    <form action="{{ route('admin.brand.notverify', ['id' => $brands->id]) }}" method="POST">
                                                        @csrf
                                                        <button class="btn custom-btn-submit" type="submit" id="btnSubmit" ><i
                                                                class="comment_spinner spinner fa fa-spinner fa-spin custom-btn-small display_none"></i><span
                                                                id="spinnerText">{{ __('Refusal') }}</span></button>
                                                    </form>
                                                    <h5 style="color: #0bbc23; margin-right: 400px; margin-top: 10px">{{ __('Verified') }}</h5>

                                                @else
                                                    <form action="{{ route('admin.brand.notverify', ['id' => $brands->id]) }}" method="POST">
                                                        @csrf
                                                        <button class="btn custom-btn-submit" type="submit" id="btnSubmit" ><i
                                                                class="comment_spinner spinner fa fa-spinner fa-spin custom-btn-small display_none"></i><span
                                                                id="spinnerText">{{ __('Refusal') }}</span></button>
                                                    </form>

                                                    <form action="{{ route('admin.brand.verify', ['id' => $brands->id]) }}" method="POST">
                                                        @csrf
                                                        <button class="btn custom-btn-submit" type="submit" id="btnSubmit" style="margin-right: 400px"><i
                                                                class="comment_spinner spinner fa fa-spinner fa-spin custom-btn-small display_none"></i><span
                                                                id="spinnerText">{{ __('Verify') }}</span></button>
                                                    </form>

                                                @endif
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
    @include('mediamanager::image.modal_image')

@endsection
@section('js')
    <script src="{{ asset('dist/plugins/lightbox/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/brand.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/validation.min.js') }}"></script>
@endsection
