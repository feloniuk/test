<!DOCTYPE html>
<html>

<head>
{{--    @if(!empty($meta_tags))--}}
{{--        <title>{{$meta_tags->meta_title}}</title>--}}
{{--    @else--}}
{{--        <title>{{ trimWords(preference('company_name'), 17) }} | @yield('page_title', env('APP_NAME', ''))</title>--}}
{{--    @endif--}}
    @if(!empty($page))
        <title>{{ $page->meta_title ?? $page->title }}</title>
        <meta name="robots" content="index, follow">
        <meta name="title" content="{{ $page->meta_title ?? $page->title }}">
        <meta name="description" content="{{ $page->meta_description }}" />
        <meta name="keywords" content="{{ $page->meta_keywords ?? $page->meta_keywords }}">

        <!-- Schema.org markup for Google+ -->
        <meta itemprop="name" content="{{ $page->meta_title ?? $page->title }}">
        <meta itemprop="description" content="{{ $page->meta_description }}">
        <meta itemprop="image" content="{{ $page->fileUrl() }}">

        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:title" content="{{ $page->meta_title ?? $page->title }}">
        <meta property="og:description" content="{{ $page->meta_description }}">
        <meta property="og:image" content="{{ $page->fileUrl() }}">

        <!-- Twitter -->
        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:url" content="{{ url()->current() }}">
        <meta property="twitter:title" content="{{ $page->meta_title ?? $page->title }}">
        <meta property="twitter:description" content="{{ $page->meta_description }}">
        <meta property="twitter:image" content="{{ $page->fileUrl() }}">
    @else
        <title>{{ trimWords(preference('company_name'), 17) }} | @yield('page_title', env('APP_NAME', ''))</title>
    @endif
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    {{-- <meta name="keywords" content="RoverCRM, perfex, invoice, pos, point of sale, lead, quotation, task, project, support, ticket, crm, hrm, inventory, zohocrm, kanban, customer relationship management, sales, customer, supplier, user, item, variant, laravel, hrsale, woocommerce crm, ecommerce crm, appointment, email template, sms template, url shortner, staff management, timesheet, payroll, project manager, payment, asset management, logistic, human resource, activity">--}}
    <meta name="author" content="{{ request()->getHost() }}">
    @if(!empty($meta_tags))
    <meta name="title" content="{{$meta_tags->meta_title}}">
    <meta name="description" content="{{$meta_tags->meta_description}}">
    @endif
        <meta charset="UTF-8" />
        <meta name="author" content="{{config('coolorca.brand')}}">
        <meta name="publisher" content="{{config('coolorca.company_name')}}" />

        <meta name="viewport" content="width=device-width, initial-scale=1.0" />

        <script type="application/ld+json">
         {
            "@context": "http://schema.org",
            "@type": "WebPage",
            "@id": "http://www.coolorca.review.loc/#webpag",
            "url": "https://www.coolorca.com",
            "inLanguage": "EN",
             "sameAs" : [
                "https://www.wikidata.org/wiki/Q117017223",
                "https://www.facebook.com/CoolOrca",
                "https://www.linkedin.com/company/coolorca-inc",
                "https://twitter.com/coolorca",
                "https://www.youtube.com/channel/UCjo_va9PSG1wRW4XljVDFEw"
            ],
            "author" : {
                "@type": "Corporation",
                "@id": "https://www.coolorca.com/#corporation",
                "url": "https://www.coolorca.com/",
                "logo": "{{ asset('dist/img/logo_180x80.gif') }}",
                "description": "CoolOrca.com, Inc. is an American multinational e-commerce corporation headquartered in Sheridan, Wyoming. Founded by Sergio Rosso in 2020, CoolOrca has become one of the most successful online retailers in the US, offering a wide variety of goods and services for both consumer-to-consumer and business-to-consumer sales. Its unique marketing and advertising strategies, leveraging social media to drive traffic to the site, have contributed to its success. CoolOrca offers free buyer access, while sellers pay fees for listing items after a limited number of free listings and again upon sale. It prioritizes customer service and safety measures to protect against fraudulent activity. CoolOrca plans to expand and offer more services as it continues to evolve, remaining a leader in the e-commerce industry.",
                "foundingDate": "2020-02-03",
                "name": "CoolOrca",
                "legalName": "CoolOrca.com, Inc.",
                "contactPoint" :
            {
                    "@type" : "ContactPoint",
                     "availableLanguage": [
                        {
                            "@type": "Language",
                            "name": "Bulgarian",
                            "alternateName": "bg"
                        },
                        {
                            "@type": "Language",
                            "name": "Croatian",
                            "alternateName": "hr"
                        },
                        {
                            "@type": "Language",
                            "name": "Czech",
                            "alternateName": "cs"
                        },
                        {
                            "@type": "Language",
                            "name": "Danish",
                            "alternateName": "da"
                        },
                        {
                            "@type": "Language",
                            "name": "Dutch",
                            "alternateName": "nl"
                        },
                        {
                            "@type": "Language",
                            "name": "English",
                            "alternateName": "en"
                        },
                        {
                            "@type": "Language",
                            "name": "Estonian",
                            "alternateName": "et"
                        },
                        {
                            "@type": "Language",
                            "name": "Finnish",
                            "alternateName": "fi"
                        },
                        {
                            "@type": "Language",
                            "name": "French",
                            "alternateName": "fr"
                        },
                        {
                            "@type": "Language",
                            "name": "German",
                            "alternateName": "de"
                        },
                        {
                            "@type": "Language",
                            "name": "Greek",
                            "alternateName": "el"
                        },
                        {
                            "@type": "Language",
                            "name": "Hungarian",
                            "alternateName": "hu"
                        },
                        {
                            "@type": "Language",
                            "name": "Irish",
                            "alternateName": "ga"
                        },
                        {
                            "@type": "Language",
                            "name": "Italian",
                            "alternateName": "it"
                        },
                        {
                            "@type": "Language",
                            "name": "Latvian",
                            "alternateName": "lv"
                        },
                        {
                            "@type": "Language",
                            "name": "Lithuanian",
                            "alternateName": "lt"
                        },
                        {
                            "@type": "Language",
                            "name": "Maltese",
                            "alternateName": "mt"
                        },
                        {
                            "@type": "Language",
                            "name": "Polish",
                            "alternateName": "pl"
                        },
                        {
                            "@type": "Language",
                            "name": "Portuguese",
                            "alternateName": "pt"
                        },
                        {
                            "@type": "Language",
                            "name": "Romanian",
                            "alternateName": "ro"
                        },
                        {
                            "@type": "Language",
                            "name": "Slovak",
                            "alternateName": "sk"
                        },
                        {
                            "@type": "Language",
                            "name": "Slovenian",
                            "alternateName": "sl"
                        },
                        {
                            "@type": "Language",
                            "name": "Spanish",
                            "alternateName": "es"
                        },
                        {
                            "@type": "Language",
                            "name": "Swedish",
                            "alternateName": "sv"
                        },
                        {
                            "@type": "Language",
                            "name": "Russian",
                            "alternateName": "ru"
                          },
                        {
                          "@type": "Language",
                          "name": "Ukrainian",
                          "alternateName": "uk"
                        }
                    ],
                    "contactOption": "TollFree",
                    "contactType": "Customer Service",
                    "telephone": "+13074141423"
            }
            }


        }
    </script>
    <!-- Favicon icon -->
    @php
        $favicon = App\Models\Preference::getFavicon()
    @endphp
    @if(!empty($favicon))
        <link rel='shortcut icon' href="{{ $favicon }}" type='image/x-icon' />
    @endif
    <link rel="stylesheet" href="{{ asset('datta-able/fonts/fontawesome/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('datta-able/plugins/animation/css/animate.min.css') }}">

    <link rel="stylesheet" href="{{ asset('datta-able/plugins/bootstrap-v5/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('datta-able/fonts/feather/css/feather.min.css') }}">
    <link rel="stylesheet" href="{{ asset('datta-able/plugins/jquery-scrollbar/css/jquery.scrollbar.min.css') }}">
    <link rel="stylesheet" href="{{ asset('datta-able/fonts/datta/datta-icon.min.css') }}">
    <link rel="stylesheet" href="{{ asset('datta-able/plugins/jquery-scrollbar/css/perfect-scrollbar.min.css') }}">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/tailwind-custom.css') }}" />
        <link rel="stylesheet" href="{{ asset('datta-able/css/style2.css') }}">
        <!-- Custom CSS-->
    <script type="text/javascript">
        'use strict';
        var SITE_URL              = "{{ URL::to('/') }}";
        var currencySymbol        = '{!! currency()->symbol !!}';
        var decimal_digits        = '{!! preference('decimal_digits') !!}';
        var thousand_separator    = '{!! preference('thousand_separator') !!}';
        var symbol_position       = '{!! preference('symbol_position') !!}';
        var dateFormat            = '{!! preference('date_format_type') !!}';
        var token                 = '{!! csrf_token() !!}';
        var app_locale_url        = "{!! url('/resources/lang/' . config('app.locale') . '.json') !!}";
        var row_per_page          = '{!! preference('row_per_page') !!}';
        var txLnSts               = @if(empty($json)) '' @else {!! $json !!} @endif;
        var language_direction    = '{!! \Cache::get(config('cache.prefix') . '-language-direction') !!}';
    </script>
</head>
<body>
    <div class="auth-wrapper">
        <div id="admin-login-container" class="admin-login-container">
            <div class="card">
                <span class="multi-logo">
                    <a href="{{route('site.index')}}">
                    @php
                        $logo = App\Models\Preference::getLogo('company_logo');
                    @endphp
                    <img class="admin-login-logo img-fluid mx-auto" src="{{ $logo }}" alt="{{ trimWords(preference('company_name'), 17)}}">
                    </a>
                </span>
                <div class="card-body text-center admin-login">
                    <h1 id="login-text" class="login-text">
                            @yield('page_title')
                    </h1>
                    <h3 class="mb-4"><b>{{!empty($companyData) ? $companyData : '' }}</b></h3>
{{--                    <div class="alert-reset-container">--}}
{{--                        @if (count($errors) > 0)--}}
{{--                            <div class="alert alert-danger">--}}
{{--                                <ul>--}}
{{--                                    @foreach ($errors->all() as $error)--}}
{{--                                        <li class="reset-error-msg">{{ $error }}</li>--}}
{{--                                    @endforeach--}}
{{--                                </ul>--}}
{{--                            </div>--}}
{{--                        @endif--}}

{{--                        @if(session('success'))--}}
{{--                            <div class="d-flex justify-content-between align-items-center alert-success alert">--}}
{{--                                <strong class="success-msg">{{ session('success')}}</strong>--}}
{{--                                <!-- <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button> -->--}}
{{--                            </div>--}}
{{--                        @endif--}}

{{--                    </div>--}}
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    @php
        $year = date("Y");
    @endphp
    <section style="bottom:0;color: #ffffff; background: #2c2c2c">
        <div style="border-top: 1px solid #ff9d00" class="border-gray-13 mx-4 lg:mx-4 xl:mx-32 2xl:mx-64 3xl:mx-92">
            <div class="md:py-3 py-7 font-medium dm-sans mx-4 text-left">
                <div class="flex w-100">
                    <span class="copyright mr-2"> 2020 - {{$year}} ©</span>
                    <div class="footer-content">
                        Cool Orca|Coolorca.com, Inc. Coolorca LTD or its affiliates: LLC FoxNetStore |
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
            var loginNeeded = false;
    </script>
    @yield('js')
    <script src="{{ asset('datta-able/plugins/bootstrap-v5/js/popper.min.js') }}"></script>
    <script src="{{ asset('datta-able/plugins/bootstrap-v5/js/jquery.min.js') }}"></script>
    <script src="{{ asset('datta-able/plugins/bootstrap-v5/js/slim.min.js') }}"></script>
    <script src="{{ asset('datta-able/plugins/bootstrap-v5/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('datta-able/js/pcoded.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/site/login.min.js')}}"></script>
    <script src="{{ asset('dist/js/custom/site/be-seller.min.js')}}"></script>
</body>
</html>
