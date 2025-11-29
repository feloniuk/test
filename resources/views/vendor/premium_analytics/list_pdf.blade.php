@extends('admin.layouts.list_pdf')

@section('pdf-title')
    <title>{{ __(':x List', ['x' => __('Premium Analytics')]) }}</title>
@endsection

@section('header-info')
    <td colspan="2" class="tbody-td">
        <p class="title">
            <span class="title-text"></span><strong>{{ __(':x Lists', ['x' => __('Premium Analytics')]) }}</strong>
        </p>
        <p class="title">
            <span class="title-text">{{ __('Print Date') }}: </span> {{ formatDate(date('d-m-Y')) }}
        </p>
    </td>
@endsection

@section('list-table')
    <table class="list-table">
        <thead class="list-head">
        <tr>
            <td class="text-center list-th"> {{ __('Product') }} </td>
            <td class="text-center list-th"> {{ __('Price') }} </td>
            <td class="text-center list-th"> {{ __('Vendor Name') }} </td>
            <td class="text-center list-th"> {{ __('Shop Country') }} </td>
            <td class="text-center list-th"> {{ __('Total Sales') }} </td>
        </tr>
        </thead>
        @foreach ($premium_analytics as $key => $premium_analytics)

            <tr>
                <td class="text-center list-td"> {!! isset($premium_analytics->product->name) ? wrapIt($premium_analytics->product->name, 10, ['columns' => 4]) : null !!} </td>
                <td class="text-center list-td"> {{ number_format($premium_analytics->price, 0, '', '') . ' ' . '$' }} </td>
                <td class="text-center list-td"> {!! isset($premium_analytics->vendor->name) ? wrapIt($premium_analytics->vendor->name, 10, ['columns' => 4]) : null !!} </td>
                <td class="text-center list-td"> {{ $premium_analytics->vendor->shop->country }} </td>
                <td class="text-center list-td"> {{ number_format($premium_analytics->quantity, 0, '', '') }} </td>
            </tr>
        @endforeach
    </table>
@endsection
