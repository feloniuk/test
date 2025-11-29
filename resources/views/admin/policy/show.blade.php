@extends('site.layouts.app')
@section('page_title', trimWords($policy->title, 65))
@section('seo')

@endsection
@section('content')
    <!-- component -->
    <div class="mx-4 lg:mx-4 xl:mx-32 2xl:mx-64 3xl:mx-92">
        <main>
            {{-- left --}}
            <div class="md:flex justify-between w-full mt-5">
                <div class="md:w-4/6 lg:w-full md:mr-8">
                    {{-- post cards --}}
                    <div>
                        <div class="mb-10 md:mt-3.5 mt-18p">
                            <div class="text-center">
                            <p class="lg:leading-42p text-gray-12 break-all font-bold dm-bold mt-2.5 md:text-32 text-lg mb-2">
                                {{ $policy->title }}
                                <div class="primary-bg-color lg:h-1 h-3p rounded-lg lg:w-93p w-60p mx-auto lg:mt-3.5 mt-3"></div>
                                </p>
                            </div>
                            <div class="unreset">
                                {!! $policy->description !!}</div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

    </div>
@endsection
