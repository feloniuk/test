@extends('site.layouts.app')
@section('page_title', trimWords($policy->title, 65))
@section('seo')

        @php
            $seoImage = url( $policy->image );
            $seoTitle = $policy->meta_title;
            $seoDescription = $policy->meta_description;
        @endphp
        <meta property="og:title" content="{{$seoTitle}}">
        <meta property="og:image" content="{{$seoImage}}">
        <meta property="og:description" content="{{$seoDescription}}">
@endsection
@section('content')
    {{--  Breadcrumbs--}}
    <div class="ml-12">{{ Breadcrumbs::render('Third Parties', $policy) }}</div>
    <!-- component -->
    <div class="mx-4 lg:mx-4 xl:mx-32 2xl:mx-64 3xl:mx-92">
        <main>
            {{-- left --}}
            <div class="md:flex justify-between w-full mt-5">
                <div class="md:w-4/6 lg:w-full">

                    {{-- post cards --}}
                    <div>
{{--                        <div class="left-side lg:w-833 w-full h-411p">--}}
{{--                            <img src="{{ url($policy->image ) }}" class="rounded w-full object-cover lg:h-411p h-full" width="100%" />--}}
{{--                        </div>--}}
                        <div class="mb-10 md:mt-3.5 mt-18p">
                            <p class="lg:leading-42p text-gray-12 break-all font-bold dm-bold mt-2.5 md:text-32 text-lg mb-2">
                            <div class="text-center" style="background-image: url({{asset('frontend/assets/img/be-seller/registration-header-bg.svg')}})">
                                <h2 class="policy-title">{{ $policy->title }}</h2>
                                <div class="primary-bg-color lg:h-1 h-3p rounded-lg lg:w-93p w-60p mx-auto lg:mt-3.5 mt-3"></div>
                            </div>
                            </p>
                            <div class="unreset">
                                {!! $policy->description !!}</div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
