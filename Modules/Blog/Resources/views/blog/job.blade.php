@extends('admin.layouts.app')
@section('page_title', __('Blogs'))
@section('css')
    <link rel="stylesheet" href="{{ asset('Modules/Blog/Resources/assets/css/blog.min.css') }}">
@endsection
@section('content')

<!-- Main content -->
<div class="col-sm-12 list-container" id="blog-list-container">
  <div class="card">
    <div class="card-header d-md-flex justify-content-between align-items-center">
      <h5><a href="{{ route('blog.index') }}">{{ __('Blogs') }}</a></h5>
        <div class="d-flex mt-2 mt-md-0">
            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#batchDelete" class="btn btn-outline-primary mb-0 custom-btn-small d-none">
                <span class="feather icon-trash-2 {{ languageDirection() == 'ltr' ? 'me-1' : 'ms-1' }}"></span>
                {{ __('Batch Delete') }} (<span class="batch-delete-count">0</span>)
            </a>
        <button class="btn btn-outline-primary custom-btn-small mb-0 {{ languageDirection() == 'ltr' ? 'me-0' : 'ms-0' }} collapsed filterbtn" type="button" data-bs-toggle="collapse" data-bs-target="#filterPanel" aria-expanded="true" aria-controls="filterPanel"><span class="fas fa-filter">&nbsp;</span>{{ __('Filter') }}</button>
    </div>
    </div>

    <div class="card-body px-4 blog-table need-batch-operation"
        data-namespace="App\Models\Job" data-column="id">
      <div class="card-block pt-2 px-0 all-blogs-table">
        <div class="col-sm-12">
          @include('admin.layouts.includes.yajra-data-table')
        </div>
    </div>
      </div>
     </div>
    @include('admin.layouts.includes.delete-modal')
  </div>
</div>
@endsection
@section('js')
    <script src="{{ asset('dist/js/moment.min.js') }}"></script>
    <script src="{{ asset('Modules/Blog/Resources/assets/js/blog.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/yajra-export.min.js') }}"></script>
@endsection
