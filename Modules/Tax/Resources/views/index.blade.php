@extends('admin.layouts.app')
@section('page_title', __('Taxes'))

@section('css')
    <link rel="stylesheet" href="{{ asset('Modules/Tax/Resources/assets/css/tax.min.css') }}">
@endsection

@section('content')

    @include('tax::layout.index-all')
    {{-- Add Rate data --}}
    @include('tax::layout.add-data')

    {{-- Add Tax Class --}}
    @include('tax::layout.add-tax-class')

    {{-- Edit Tax Class --}}
    @include('tax::layout.edit-tax-class')

    {{-- Delete modal --}}
    @include('admin.layouts.includes.delete-modal')

@endsection
@section('js')
    <script src="{{ asset('dist/js/condition.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/jquery.blockUI.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/geolocale-suggestion.min.js') }}"></script>
    <script src="{{ asset('Modules/Tax/Resources/assets/js/tax.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/validation.min.js') }}"></script>
@endsection
