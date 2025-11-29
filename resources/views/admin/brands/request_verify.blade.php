@extends('admin.layouts.app')
@section('page_title', __('Request :x', ['x' => __('Brands')]))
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
                <h5> <a href="{{ route('request.brands.index') }}">{{ __('Request Brands') }} </a>
                    >>{{ __('Request :x', ['x' => $brands->name]) }}</h5>
            </div>
            <div class="card-block table-border-style">
                <div class="row form-tabs">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active text-uppercase font-bold" id="home-tab" data-bs-toggle="tab" href="#home"
                                   role="tab" aria-controls="home" aria-selected="true">{{ __('Request Brand') }}</a>
                            </li>
                        </ul>
                        <div class="col-md-12 tab-content form-edit-con mt-5" id="myTabContent">
                            <div class="tab-pane fade show active" id="home" role="tabpanel"
                                 aria-labelledby="home-tab">
                                <div class="row">
                                    <div class="col-md-8 form-container">
                                        <div class="form-group row">
                                            <label for="name" class="control-label require {{ languageDirection() == 'ltr' ? 'pe-3' : 'ps-3' }}">{{ __('Document') }}
                                            </label>
                                            <ul>
                                                @foreach($files as $file)
                                                    <li style="margin-top: 10px">
                                                        <div class="col-md-12">
                                                            <img src="{{ route('admin.files.show.image', ['filename' => $file->file_name]) }}" alt="{{$file->file_name}}" style="width: 200px; height: 150px; border-radius: 10px;">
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
                            </div>
                            <div class="row">
                                <div class="col-md-2 btn-con">
                                    <a href="{{ route('brands.index') }}" class="btn custom-btn-cancel all-cancel-btn">{{ __('Cancel') }}</a>
                                </div>
                                <div class="col-md-8 btn-con" style="display: flex; justify-content: space-between;">
                                    @if($brand_request->verify == 1)

                                        <form action="{{ route('admin.brand.request.not', ['id' => $brands->id, 'brand_request_id' => $brand_request->id]) }}" method="POST">
                                            @csrf
                                            <button class="btn custom-btn-submit" type="submit" id="btnSubmit" ><i
                                                    class="comment_spinner spinner fa fa-spinner fa-spin custom-btn-small display_none"></i><span
                                                    id="spinnerText">{{ __('refusal') }}</span></button>
                                        </form>
                                        <h5 style="color: #0bbc23; margin-right: 400px; margin-top: 10px">{{ __('Verified') }}</h5>

                                    @else
                                        <form action="{{ route('admin.brand.request.not', ['id' => $brands->id, 'brand_request_id' => $brand_request->id]) }}" method="POST">
                                            @csrf
                                            <button class="btn custom-btn-submit" type="submit" id="btnSubmit" ><i
                                                    class="comment_spinner spinner fa fa-spinner fa-spin custom-btn-small display_none"></i><span
                                                    id="spinnerText">{{ __('refusal') }}</span></button>
                                        </form>

                                        <form action="{{ route('admin.brand.request', ['id' => $brands->id, 'brand_request_id' => $brand_request->id]) }}" method="POST">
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
@endsection
@section('js')
    <script src="{{ asset('dist/plugins/lightbox/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/brand.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/validation.min.js') }}"></script>
@endsection
