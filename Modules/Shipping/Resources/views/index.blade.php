@extends('admin.layouts.app')
@section('page_title', __('Shipping'))

@section('css')
    <link rel="stylesheet" href="{{ asset('Modules/Shipping/Resources/assets/css/shipping.min.css') }}">
@endsection

@section('content')

    @include('shipping::layout.index-all')

    {{-- Add new location --}}
    @include('shipping::layout.add-new-location')

    {{-- Add new zone --}}
    @include('shipping::layout.add-new-zone')

    {{-- Add new class --}}
    @include('shipping::layout.add-new-class')

    {{-- Delete modal --}}
    @include('admin.layouts.includes.delete-modal')

@endsection
@section('js')
    <script>
        var currencySymbol = "{!! preg_replace('/[0-9\.]+/', '', formatNumber('')) !!}"
    </script>
    <script src="{{ asset('dist/js/condition.min.js') }}"></script>
    <script src="{{ asset('dist/js/xss.min.js') }}"></script>
    <script src="{{ asset('Modules/Shipping/Resources/assets/js/shipping.min.js') }}"></script>
@endsection
