@extends('site.layouts.app')
@section('page_title', __('Policies list'))
@section('seo')
    <meta name="robots" content="index, follow">
    <meta name="title" content="{{ preference('company_name').' '.__('Blog List') }}">
    <meta name="keywords" content="{{ preference('company_name').', '.__('eCommerce').', '.__('Multivendor').', '.__('Multivendor eCommerce') }}">
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-sm">
                <a class="btn btn-primary" href="{{route('policy.site.buyers')}}" role="button">Buyers</a>
            </div>
            <div class="col-sm">
                <a class="btn btn-primary" href="{{route('policy.site.sellers')}}" role="button">Sellers</a>

            </div>
            <div class="col-sm">
                <a class="btn btn-primary" href="{{route('policy.site.all')}}" role="button">All the rest</a>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <link rel="stylesheet" href="{{ asset('css/policy.css') }}">
@endsection
