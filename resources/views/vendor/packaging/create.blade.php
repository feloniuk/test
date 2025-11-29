@extends('vendor.layouts.app')

@section('page_title', __('Gift Wrapping Create'))
@section('css')
    <link rel="stylesheet" href="{{ asset('css/packaging_create.css') }}">
@endsection

@section('content')
    <div class="col-sm-12 list-container" id="export-container">
        <div class="card">
            <div class="card-header d-md-flex justify-content-between align-items-center">
                <h5>{{ __('Gift Wrapping Create') }}</h5>
            </div>
            <div class="card-body p-0">
                <div class="card-block px-2">
                    <div class="col-sm-8 ">
                        <form action="{{route('vendor.packaging.store')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="input-group">
                                <span class="input-group-text">Name:</span>
                                <input type="text" class="form-control" placeholder="Packaging name" id="name"
                                       name="name" required
                                       aria-label="Dollar amount (with dot and two decimal places)">
                            </div>
                            <div class="input-group">
                                <span class="input-group-text">Width:</span>
                                <input type="number" class="form-control" step="any" placeholder="Packaging width"
                                       id="width" name="width" required
                                       aria-label="Dollar amount (with dot and two decimal places)">
                                <span class="input-group-text">cm</span>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text">Height:</span>
                                <input type="number" class="form-control" step="any" id="height" name="height" required
                                       placeholder="Gift Wrapping height"
                                       aria-label="Dollar amount (with dot and two decimal places)">
                                <span class="input-group-text">cm</span>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text">Depth:</span>
                                <input type="number" class="form-control" step="any" id="depth" name="depth" required
                                       placeholder="Gift Wrapping depth"
                                       aria-label="Dollar amount (with dot and two decimal places)">
                                <span class="input-group-text">cm</span>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text">Price:</span>
                                <input type="number" class="form-control" step="any" id="price" name="price" required
                                       placeholder="Gift Wrapping price"
                                       aria-label="Dollar amount (with dot and two decimal places)">
                                <span class="input-group-text">$</span>
                            </div>
                            <div class="input-group">
                                <label for="description">{{ __('Description') }}</label>
                                                <textarea class="blog_message form-control" name="description"
                                                          id="summernote">{{ old('description') }}</textarea>
                            </div>
                            <label for="status">Status:</label>
                            <select id="status" name="status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            <div class="mb-3">
                                <label for="products" class="form-label">Product:</label>
                                <select class="product" id="products" name="products[]" multiple aria-label="multiple select example">
                                    @foreach($products as $product)
                                        <option value="{{ $product->id ?? old('name')}}">{{ $product->name }} </option>
                                    @endforeach
                                </select>

                            </div>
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
                            <button type="submit" class="btn btn-primary">Submit</button>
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
