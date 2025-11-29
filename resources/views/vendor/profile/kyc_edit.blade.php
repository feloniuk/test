@extends('vendor.layouts.app')

@section('page_title', __('Gift Wrapping Edit'))
@section('css')
    <link rel="stylesheet" href="{{ asset('css/packaging_create.css') }}">
@endsection

@section('content')
    <div class="col-sm-12 list-container" id="export-container">
        <div class="card">
            <div class="card-header d-md-flex justify-content-between align-items-center">
                <h5>{{ __('Gift Wrapping Edit') }}</h5>
            </div>
            <div class="card-body p-0">
                <div class="card-block px-2">
                    <div class="col-sm-8 ">

                        <form action="{{route('vendor.document.update', $vendor_verified->id)}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $vendor_verified->id }}" name="id" id="token">

                            <div class="mb-3">
                                <div class="form-group">
                                    <div class="input-with-preview">
                                        <input type="file" id="image" name="image" onchange="previewImage(event)">
                                        <div id="imagePreview" class="preview-image"></div>
                                    </div>
                                </div>
                            </div>

                            <a href="{{ route('vendor.packaging.index') }}"
                               class="btn all-cancel-btn custom-btn-cancel">{{ __('Cancel') }}</a>
                            <button type="submit" class="btn btn-primary">Update</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            $('#products').select2({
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
    <script src="{{ asset('dist/js/custom/export.min.js') }}"></script>
@endsection
