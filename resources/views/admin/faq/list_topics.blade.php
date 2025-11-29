@extends('admin.layouts.app')
@section('page_title', __('Topics'))

@section('content')
    <!-- Main content -->
    <div class="col-sm-12 list-container" id="faq-list-container">
        <div class="card">
            <div class="card-header d-md-flex justify-content-between align-items-center">
                <h5> <a href="{{route('faq-list')}}">FAQ</a>>>Topics</h5>
                <div class="d-md-flex mt-2 mt-md-0 justify-content-end align-items-center">
                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#batchDelete" class="btn btn-outline-primary mb-0 custom-btn-small d-none">
                        <span class="feather icon-trash-2 {{ languageDirection() == 'ltr' ? 'me-1' : 'ms-1' }}"></span>
                        {{ __('Batch Delete') }} (<span class="batch-delete-count">0</span>)
                    </a>
                        <a href="{{ route('create_topic') }}" class="btn btn-outline-primary mb-0 custom-btn-small">
                            <span class="fa fa-plus"> &nbsp;</span>{{ __('Add Topics') }}
                        </a>
                    <a href="{{ route('faq-list') }}" class="btn btn-outline-primary mb-0 custom-btn-small">
                         &nbsp;</span>{{ __('FAQ') }}
                    </a>
                </div>
            </div>
            <div class="card-body p-0 faq-list-processing-message need-batch-operation" data-namespace="\App\Models\FaqTopics" data-column="id">
                <div class="card-block pt-2 px-2">
                    <div class="card-block pt-2 px-2">
                        <div class="col-sm-12 form-tabs px-3">
                             @include('admin.layouts.includes.yajra-data-table')
                        </div>
                    </div>
                    @include('admin.layouts.includes.delete-modal')
                </div>
            </div>
        </div>
    </div>
    <script>

    </script>
@endsection
@section('js')
    <script type="text/javascript">
        'use strict';
        var pdf = "{{ 0 ? '1' : '0' }}";
        var csv = "{{ 0 ? '1' : '0' }}";
    </script>
    <script src="{{ asset('dist/js/custom/permission.min.js') }}"></script>
@endsection
