@extends('admin.layouts.app')
@section('page_title', __('Currency'))
@section('currencies_scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.min.js"></script>
@endsection
@section('css')
    {{-- Bootstrap CSS --}}

    {{-- Data table --}}
    <link rel="stylesheet" href="{{ asset('dist/plugins/Responsive-2.2.5/css/responsive.dataTables.min.css') }}">
    {{-- Select2  --}}
    <link rel="stylesheet" href="{{ asset('datta-able/plugins/select2/css/select2.min.css') }}">

@endsection

@section('content')
    <a href="{{ route('currency.get.data') }}" class="btn btn-secondary">Update Currencies Now Force</a>

    <!-- Main content -->
    <div class="col-sm-12" id="currency-settings-container">
        <div class="row">
            <div class="col-md-3">
                @include('admin.layouts.includes.finance_menu')
            </div>
            <div class="col-md-9">
                <div class="card card-info">
                    @if(session('errorMgs'))
                        <div class="alert alert-warning fade in alert-dismissable">
                            <strong>{{ __('Warning') }}!</strong> {{ session('errorMgs') }}. <a class="close" href="#" data-dismiss="alert" aria-label="close" title="close">×</a>
                        </div>
                    @endif
                    <span id="smtp_head">
                        <div class="card-header">
                            <h5><a href="{{ route('currency.index') }}">{{ __('Finance') }} </a> >> {{ __('Currencies') }}</h5>
                        </div>
                    </span>
                    <div class="card-body">
                        <div class="row p-l-15">
                            <div class="table-responsive">
                                <table id="dataTableBuilder" class="table table-bordered table-hover table-striped dt-responsive">
                                    <thead>
                                    <tr>
                                        <th>{{ __('Base currency') }}</th>
                                        <th>{{ __('Converted currency') }}</th>
                                        <th>{{ __('Rate') }}</th>
                                        @if (array_intersect(['App\Http\Controllers\CurrencyController@edit',
                                                'App\Http\Controllers\CurrencyController@update',
                                                'App\Http\Controllers\CurrencyController@destroy'
                                            ], $prms ?? [] )
                                        )
                                            <th width="5%">{{ __('Action') }}</th>
                                        @endif
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($currencyData as $currencyCourse)
                                        <tr>
                                            <td>{{ $currencyCourse->baseCurrency->name }}</td>
                                            <td>{{ $currencyCourse->convertedCurrency->name }}</td>
                                            <td>
                                                {{$currencyCourse->exchange_rate}}
                                            </td>
                                            @if (array_intersect(['App\Http\Controllers\CurrencyController@edit',
                                                    'App\Http\Controllers\CurrencyController@destroy'
                                                ], $prms ?? [] )
                                            )
                                                <td>
                                                    @if (in_array('App\Http\Controllers\CurrencyController@destroy', $prms ?? [] ))
                                                        <form method="POST" action="{{ route('currency.course.delete', $currencyCourse->id) }}" accept-charset="UTF-8" id="delete-currency-{{ $currencyCourse->id }}" class="display_inline">
                                                            {!! csrf_field() !!}
                                                            <input type="hidden" name="id" value="{{ $currencyCourse->id }}">
                                                            <button title="{{ __('Delete') }}"  class="btn btn-xs btn-danger" data-id="{{ $currencyCourse->id }}" type="button" data-bs-toggle="modal" data-bs-target="#confirmDelete" data-label = "Delete" data-title="{{ __('Delete Currency Course') }}" data-message="{{ __('Are you sure to delete this Currency Course?') }}">
                                                                <i class="feather icon-trash-2"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="modal fade" id="confirmDelete" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmDeleteLabel"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary custom-btn-small" data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <button type="button" id="confirmDeleteSubmitBtn" data-task="" class="btn btn-danger custom-btn-small">{{ __('Submit') }}</button>
                        <span class="ajax-loading"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')

    <script src="{{ asset('dist/plugins/DataTables-1.10.21/js/jquery.dataTablesCus.min.js') }}"></script>
    <script src="{{ asset('dist/plugins/Responsive-2.2.5/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('datta-able/plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/common.min.js') }}"></script>
    {{--    <script src="{{ asset('dist/js/custom/finance.min.js') }}"></script>--}}
    <script src="{{ asset('dist/js/custom/finance.js') }}"></script>

    <script src="{{ asset('dist/js/custom/validation.min.js') }}"></script>
@endsection



