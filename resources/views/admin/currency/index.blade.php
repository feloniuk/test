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
                            @if(in_array('App\Http\Controllers\CurrencyController@store', $prms ?? [] ))
                                <div class="card-header-right">
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#add-currency" class="btn btn-outline-primary custom-btn-small"><span class="fa fa-plus"> &nbsp;</span>{{ __('New Currency') }}</a>
                                </div>
                            @endif
                        </div>
                    </span>
                    <div class="card-body">
                        <div class="row p-l-15">
                            <div class="table-responsive">
                                <table id="dataTableBuilder" class="table table-bordered table-hover table-striped dt-responsive">
                                    <thead>
                                    <tr>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Symbol') }}</th>
                                        <th>{{ __('Is Base') }}</th>
                                        <th>{{ __('Seller') }}</th>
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
                                    @foreach ($currencyData as $currency)
                                        <tr>
                                            <td>{{ $currency->name }}</td>
                                            <td>{{ $currency->symbol }}</td>
                                            <td>
                                                {!! $currency->is_base ? '<i class="fas fa-check text-success p-icon p-prms" id="p_icon_3_434"></i>' : '<i class="fas fa-times text-danger p-icon p-prms" id="p_icon_4_435"></i>' !!}
                                            </td>
                                            <td>
                                                {!! $currency->for_seller ? '<i class="fas fa-check text-success p-icon p-prms" id="p_icon_3_434"></i>' : '<i class="fas fa-times text-danger p-icon p-prms" id="p_icon_4_435"></i>' !!}
                                            </td>
                                            @if (array_intersect(['App\Http\Controllers\CurrencyController@edit',
                                                    'App\Http\Controllers\CurrencyController@destroy'
                                                ], $prms ?? [] )
                                            )
                                                <td>
                                                    @if (in_array('App\Http\Controllers\CurrencyController@edit', $prms ?? [] ))
                                                        <a title="{{ __('Edit Currency') }}" href="javascript:void(0)"  class="btn btn-xs btn-primary edit_currency" data-bs-toggle="modal" data-bs-target="#edit-currency" id="{{ $currency->id }}" ><span class="feather icon-edit"></span></a> &nbsp;

                                                    @endif

                                                    @if (in_array('App\Http\Controllers\CurrencyController@destroy', $prms ?? [] ))
                                                        <form method="POST" action="{{ route('currency.delete', $currency->id) }}" accept-charset="UTF-8" id="delete-currency-{{ $currency->id }}" class="display_inline">
                                                            {!! csrf_field() !!}
                                                            <input type="hidden" name="id" value="{{ $currency->id }}">
                                                            <button title="{{ __('Delete') }}"  class="btn btn-xs btn-danger" data-id="{{ $currency->id }}" type="button" data-bs-toggle="modal" data-bs-target="#confirmDelete" data-label = "Delete" data-title="{{ __('Delete Currency') }}" data-message="{{ __('Are you sure to delete this Currency?') }}">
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
        <div id="add-currency" class="modal fade display_none" role="dialog">
            <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ __('Add New') }} &nbsp; </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('currency.store') }}" method="post" id="addCurrency" class="form-horizontal">
                        {!! csrf_field() !!}
                        <div class="modal-body">
                            <div class="form-group row">
                                <label class="col-sm-3 control-label require" for="inputEmail3">{{ __('Name') }}</label>

                                <div class="col-sm-6">
                                    <input type="text" placeholder="{{ __('Name') }}" class="form-control name" name="name" required oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-3 control-label require" for="inputEmail3">{{ __('Symbol') }}</label>

                                <div class="col-sm-6">
                                    <input type="text" placeholder="{{ __('Symbol') }}" class="form-control" name="symbol" required oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-3 control-label">{{ __('Is base') }}</div>
                                <div class="switch switch-bg d-inline m-r-10">
                                    <input type="checkbox" name="is_base" class="checkActivity" id="is_base" value="1">
                                    <label for="is_base" class="cr"></label>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-3 control-label">{{ __('Seller') }}</div>
                                <div class="switch switch-bg d-inline m-r-10">
                                    <input type="checkbox" name="for_seller" class="checkActivity" id="for_seller" value="1">
                                    <label for="for_seller" class="cr"></label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer py-0">
                            <div class="form-group row">
                                <label for="btn_save" class="col-sm-3 control-label"></label>
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-primary custom-btn-small float-right">{{ __('Submit') }}</button>
                                    <button type="button" class="btn btn-secondary custom-btn-small float-right" data-bs-dismiss="modal">{{ __('Close') }}</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>

        <div id="edit-currency" class="modal fade" role="dialog">
            <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ __('Edit Currency') }} &nbsp;</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('currency.update') }}" method="post" id="editCurrency" class="form-horizontal">
                        {!! csrf_field() !!}
                        <div class="modal-body">
                            <input type="hidden" name="curr_id" id="curr_id">

                            <div class="form-group row">
                                <label class="col-sm-3 control-label require" for="curr_name">{{ __('Name') }}</label>

                                <div class="col-sm-6">
                                    <input type="text" class="form-control" placeholder="{{ __('Name') }}" id="curr_name" name="name" required oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-3 control-label require" for="curr_symbol">{{ __('Symbol') }}</label>

                                <div class="col-sm-6">
                                    <input type="text" class="form-control" placeholder="{{ __('Symbol') }}" id="curr_symbol" name="symbol" required oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-3 control-label">{{ __('Is base') }}</div>
                                <div class="switch switch-bg d-inline m-r-10">
                                    <input type="checkbox" name="is_base" class="checkActivity" id="is_base_edit" value="1">
                                    <label for="is_base_edit" class="cr"></label>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-3 control-label">{{ __('Seller') }}</div>
                                <div class="switch switch-bg d-inline m-r-10">
                                    <input type="checkbox" name="for_seller" class="checkActivity" id="for_seller_edit" value="1">
                                    <label for="for_seller_edit" class="cr"></label>
                                </div>
                            </div>

                        </div>

                        <div class="modal-footer py-0">
                            <label for="btn_save" class="col-sm-3 control-label"></label>
                            <div class="col-sm-12">
                                <button type="submit" class="btn btn-primary custom-btn-small float-right">{{ __('Submit') }}</button>
                                <button type="button" class="btn btn-secondary custom-btn-small float-right" data-bs-dismiss="modal">{{ __('Close') }}</button>
                            </div>
                        </div>
                    </form>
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



