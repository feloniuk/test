@extends('.site.layouts.app')
@section('page_title', __('Customers Policies'))
@section('css')
    <link rel="stylesheet" href="{{ asset('datta-able/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/buyer.css') }}">
@endsection
@section('content')
    @php
        $uppercase = $lowercase = $number = $symbol = $length = 0;
        if (env('PASSWORD_STRENGTH') != null && env('PASSWORD_STRENGTH') != '') {
            $length = filter_var(env('PASSWORD_STRENGTH'), FILTER_SANITIZE_NUMBER_INT);
            $conditions = explode('|', env('PASSWORD_STRENGTH'));
            $uppercase = in_array('UPPERCASE', $conditions);
            $lowercase = in_array('LOWERCASE', $conditions);
            $number = in_array('NUMBERS', $conditions);
            $symbol = in_array('SYMBOLS', $conditions);
        }
    @endphp
        {{--  Breadcrumbs--}}
    <div class="ml-12">{{ Breadcrumbs::render('Buyers Policies_all') }}</div>
        <!-- component -->
    <div class="bg-gray-23 lg:bg-cover bg-center">
        <span><img class="3xl:h-full h-36"
                   src="{{ asset('frontend/assets/img/be-seller/registration-header-bg.svg') }}"
                   alt="{{ __('Image') }}"></span>
    </div>
    <div
        class="3xl:mx-470p 2xl:mx-64 xl:mx-32 md:mx-20 mx-5 mb-70p 3xl:-mt-132p -mt-28 relative border border-gray-2 bg-white rounded-lg">
        <p class="lg:mt-2.5 mt-2 text-gray-12 lg:text-28 text-19 dm-bold font-bold uppercase text-center px-5 lg:px-0">
            {{ __('Customers Policies') }}</p>
        <div class="primary-bg-color lg:h-1 h-3p rounded-lg lg:w-93p w-60p mx-auto lg:mt-3.5 mt-3"></div>
        <p class="lg:mt-8 mt-22p roboto-medium font-medium text-gray-10 lg:text-sm text-xs text-center lg:px-52 px-15p">
            {{ __('Your Rights and Obligations as a Customers on Cool Orca') }}
        </p>
        <div class="container">
            <div class="list-group">
                @foreach($policies as $policy)
                    <a href="{{route('policy.site.show', $policy->slug)}}" target="_blank" class="list-group-item list-group-item-action active" aria-current="true">
                        <div class="d-flex w-100 justify-content-between">
                            <strong>
                                <span style="text-decoration: underline;">
                                    <h5 class="mb-1">{{$policy->title}}</h5>
                                </span>
                            </strong>
                        </div>
                        <p class="mb-1">{{$policy->slug}}</p>
                    </a>
                @endforeach
            </div>
        </div>
        <div class="container-paginate" style="text-align: right;">
            <div class="list" style="font-weight: bold; display: inline-block;" id="pagination">
                {{ $policies->links() }}
            </div>
        </div>
        {{--<button onclick="goBack()" style="margin-left: 10px; margin-bottom: 5px;margin-top: 5px;color: white;background-color: #ff8c00;border-radius: 5px;padding: 5px 15px;">Back</button>--}}
    </div>
@endsection

@section('js')
    <script>
        'use strict';
        var uppercase = "{!! $uppercase !!}";
        var lowercase = "{!! $lowercase !!}";
        var number = "{!! $number !!}";
        var symbol = "{!! $symbol !!}";
        var length = "{!! $length !!}";
        var oldCountry = "{!! old('country') ?? 'null' !!}";
        var oldState = "{!! old('state') ?? 'null' !!}";
        var oldCity = "{!! old('city') ?? 'null' !!}";
        $(document).ready(function () {
            $('.planSelect').select2();
        })
        $(document).ready(function () {
            $('.genderSelect').select2();
        })
        function goBack() {
            window.history.back();
        }
    </script>
    <script src="{{ asset('datta-able/plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('/dist/js/custom/site/seller.min.js') }}"></script>
@endsection
