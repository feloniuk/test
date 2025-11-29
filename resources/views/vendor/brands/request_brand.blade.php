@extends('vendor.layouts.app')
@section('page_title', __('Request :x', ['x' => __('Brand')]))
@section('css')
    <!--custom css-->
    <link rel="stylesheet" href="{{ asset('Modules/MediaManager/Resources/assets/css/media-manager.min.css') }}">
@endsection
@section('content')
    <!-- Main content -->
    <div class="col-sm-12" id="brand-add-container">
        <div class="card">
            <div class="card-header">
                <h5> <a href="{{ route('vendor.brands.index') }}">{{ __('Brands') }} </a>
                    >>{{ __('Request :x', ['x' => __('Brand')]) }}</h5>
            </div>
            <div class="card-block table-border-style">
                <div class="row form-tabs">
                    <form action="{{ route('vendor.brands.uploadFile') }}" method="POST" enctype="multipart/form-data" style="margin-top: 10px">
                        <input type="hidden" value="{{ csrf_token() }}" name="_token" id="token">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active text-uppercase font-bold" id="home-tab" data-bs-toggle="tab"
                                   href="#home" role="tab" aria-controls="home"
                                   aria-selected="true">{{ __('Request Brand')}}</a>
                            </li>
                        </ul>
                        <div class="tab-content form-edit-con" id="myTabContent">
                            <div class="tab-pane fade show active form-con" id="home" role="tabpanel"
                                 aria-labelledby="home-tab">
                                <div class="row">
                                    <div class="col-sm-9">
                                        <div class="form-group row">
                                            <label for="Status" class="control-label {{ languageDirection() == 'ltr' ? 'ps-3' : 'pe-3' }}">{{ __('Brand') }}</label>
                                            <div class="col-sm-12">
                                                <input type="hidden" value="{{'Inactive'}}" name="status" id="status">
                                                <select class="product" id="brand_id" name="brand_id">
                                                    @foreach($brands as $brand)
                                                        <option value="{{ $brand->id ?? old('name')}}">{{ $brand->name }} </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label {{ languageDirection() == 'ltr' ? 'ps-3' : 'pe-3' }}">{{ __('Upload Document (PDF/DOC/JPG/PNG/RTF)') }}</label>

                                            <div class="col-sm-12">
                                                <div class="custom-file" data-val="single" id="image-status">
                                                        @csrf

                                                        <input type="file" name="files[]" multiple required>
                                                </div>
                                            </div>
                                            <div id="img-container">
                                                <!-- img will be shown here -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                    </div>
                                </div>
                            </div>
                            <div class="d-md-flex justify-content-start align-items-center mt-3 mt-md-0 {{ languageDirection() == 'ltr' ? 'ms-0 ms-md-5' : 'me-0 me-md-5' }}">
                                <a href="{{ route('vendor.brands.index') }}"
                                   class="custom-btn-cancel all-cancel-btn {{ languageDirection() == 'ltr' ? 'ms-0 ms-md-2 me-3' : 'me-0 me-md-2 ms-3' }}">{{ __('Cancel') }}</a>
                                <button class="btn custom-btn-submit mb-0 mt-3 mt-md-0" type="submit" id="btnSubmit"><i
                                        class="comment_spinner spinner fa fa-spinner fa-spin custom-btn-small display_none"></i><span
                                        id="spinnerText">{{ __('Create') }}</span></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection
@section('js')
    <script>
        $(document).ready(function() {
            $('#brand_id').select2({
                placeholder:'Select Product'
            });
        });
        function previewImage(event) {
            var imageFile = event.target.files[0];
            var reader = new FileReader();

            reader.onload = function () {
                var imagePreview = document.getElementById('imagePreview');
                imagePreview.innerHTML = '<img src="' + reader.result + '" alt="Preview">';
            }

            if (imageFile) {
                reader.readAsDataURL(imageFile);
            }
        }
    </script>
    <script src="{{ asset('dist/js/custom/common.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/brand.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/validation.min.js') }}"></script>
@endsection
