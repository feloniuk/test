<!DOCTYPE html>
<html lang="{{ App::getLocale() }}" dir="{{ isset(languageDirection()) ?? 'ltr' }}">

<head>
    <title>
        @if( isset($seo_meta_title) )
            @if( $seo_meta_title != '' )
                {{ $seo_meta_title }}
            @endif
        @else
            @if( isset( $get_category ) )
                {{ $get_category . ' Wholesale at ' . trimWords(preference('company_name'), 17) }}
            @else
                @yield('page_title', env('APP_NAME', '')) | {{ trimWords(preference('company_name'), 17) }}
            @endif
        @endif
    </title>

    <meta charset="UTF-8" />
    <meta name="author" content="{{config('coolorca.brand')}}">
    <meta name="publisher" content="{{config('coolorca.company_name')}}" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
1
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
    {{--    @yield('get_category')--}}
    @yield('category_meta_data')
    @yield('seo')

    @php
        $themeOption = \Modules\CMS\Http\Models\ThemeOption::getAll();
        $layout = 'default';
        if (!isset($page->layout)) {
            $page = \Modules\CMS\Entities\Page::firstWhere('default', '1');
        }
        $layout = $page->layout;
        $primaryColor = option($layout . '_template_primary_color', '#F37012');

        [$fontFamily, $genericFamily] = explode(',', option($layout . '_template_font_family', 'DM Sans, sans-serif'));

    @endphp
    <style>
        :root{
            --primary-color: {{ $primaryColor }};
            --global-font: {{ $fontFamily . ',' . $genericFamily }};
            --semi-primary-color: {{ $primaryColor . '11' }};
        }
    </style>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}" />
    <link rel="stylesheet" href="{{ mix('css/tailwind-custom.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css') }}" />

    <link rel="preload" href="{{ mix('css/master.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ mix('css/master.min.css') }}"></noscript>







    @php
        $favicon = App\Models\Preference::getFavicon();
    @endphp
    @if (!empty($favicon))
        <link rel='shortcut icon' href="{{ $favicon }}" type='image/x-icon' />
    @endif
    <!--Custom CSS that was written on view-->
    @yield('parent-css')
    <!-- Menubar css -->
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/ionicon.min.css') }}" />
    <!-- Menubar css end-->

    <!-- Custom CSS-->
    <link rel="stylesheet" href="{{ asset('dist/css/site_custom.min.css') }}">

    <!-- User define custom dynamic css file -->
    <link rel="stylesheet" href="{{ asset('Modules/CMS/Resources/assets/css/user-custom.css?v=' . time()) }}">

    <script type="text/javascript">
        'use strict';
        var SITE_URL = "{{ URL::to('/') }}";
        var currencySymbol = '{!! currency()->symbol !!}';
        var decimal_digits = '{!! preference('decimal_digits') !!}';
        var thousand_separator = '{!! preference('thousand_separator') !!}';
        var symbol_position = '{!! preference('symbol_position') !!}';
        var dateFormat = '{!! preference('date_format_type') !!}';
        var token = '{!! csrf_token() !!}';
        var app_locale_url = "{!! url('/resources/lang/' . config('app.locale') . '.json') !!}";
        var row_per_page = '{!! preference('row_per_page') !!}';
        var txLnSts =  @if(empty($json)) '' @else {!! $json !!} @endif;
        var language_direction = '{!! \Cache::get(config('cache.prefix') . '-language-direction') !!}';
        var totalProductPerPage = '{!! totalProductPerPage() !!}';
        var variationId = null;
        var itemType = '{{ \App\Enums\ProductType::$Simple }}';
        var tempItemType = '{{ \App\Enums\ProductType::$Simple }}';
        var isManageStock = null;
        var stockQty = null;
        var variationAttributeIds = [];
        var backOrders = 0;
        var qtyArray = [];
        var isGroupProduct = false;
        var offerTimer = null;
        var offerTimerDetailsPage = null;
        var tempIsGroupProduct = false;
        @auth
        var userLoggedIn = true;
        @else
        var userLoggedIn = false;
        @endauth
    </script>
    <!-- Required Js -->
    <script src="{{ asset('dist/js/jquery.min.js') }}"></script>
</head>

<body class="antialiased min-h-screen" x-data="{ 'layout': 'grid' }">
@php
    if(request()->route()->getName() == 'site.index'){
        $uncategorized = App\Models\Category::parents(9,true);
        $categories = $uncategorized->where('id', '!=', 1);
    }
    $headerLogo = $themeOption
        ->where('name', $layout . '_template_header_logo')
        ->first();
    $headerMobileLogo = $themeOption
        ->where('name', $layout . '_template_header_mobile_logo')
        ->first();

    $header = option($layout . '_template_header', '');
    $footer = option($layout . '_template_footer', '');
    $isEnableProduct = option($layout . '_template_product', '');

    $footerLogo = $themeOption
        ->where('name', $layout . '_template_footer_logo')
        ->first();
    $googlePlay = $themeOption
        ->where('name', $layout . '_template_google_play')
        ->first();
    $appStore = $themeOption
        ->where('name', $layout . '_template_app_store')
        ->first();
    $downloadGooglePlay = $themeOption
        ->where('name', $layout . '_template_download_google_play_logo')
        ->first();
    $downloadAppStore = $themeOption
        ->where('name', $layout . '_template_download_app_store_logo')
        ->first();
    $paymentMethods = $themeOption
        ->where('name', $layout . '_template_payment_methods')
        ->first();
@endphp


<div class="main-body">
    <div class="page-wrapper">
        @yield('parent-content')
    </div>
    <!-- section footer start -->
    <section style="bottom:0;color: {{ isset($footer['bottom']['text_color']) ? $footer['bottom']['text_color'] : '' }}; background: {{ isset($footer['bottom']['bg_color']) ? $footer['bottom']['bg_color'] : '' }}">
        {{--    @dd($footer['bottom']['position'])--}}
        @if ($footer['bottom']['status'])
            <div style="border-top: 1px solid {{ $footer['bottom']['border_top'] }}" class="border-gray-13 mx-4 lg:mx-4 xl:mx-32 2xl:mx-64 3xl:mx-92">
                <div class="md:py-3 py-7 font-medium dm-sans mx-4 text-{{ isset($footer['bottom']['position']) ? $footer['bottom']['position'] : '' }}">
                    <div class="flex w-100 justify-{{ isset($footer['bottom']['position']) ? $footer['bottom']['position'] : '' }}">
                        <span class="copyright mr-2"> {{config('coolorca.setup_company')}} - {{\Carbon\Carbon::now()->format('Y')}} &copy;</span>
                        <div class="footer-content">{!! isset($footer['bottom']['title']) ? $footer['bottom']['title'] : '' !!}</div>
                    </div>
                </div>
            </div>
        @endif
    </section>
    <!-- section footer end -->

</div>


@include('../site/layouts.includes.product_view')


<!-- Defer loading of all stylesheets -->

<script src="{{ asset('dist/js/custom/site/formatting.min.js') }}"></script>
<script src="{{ asset('frontend/assets/swiper/swiper-bundle.min.js') }}"></script>

<!-- Custom Js -->
<script src="{{ asset('js/master.min.js') }}"></script>
{{--
    <script src="{{ asset('dist/js/custom/site/delivery-address.min.js') }}"></script>
--}}
<script>
    let oldCountry = "{!! 'null' !!}";
    let oldState = "{!! 'null' !!}";
    let oldCity = "{!! 'null' !!}";
</script>
<script src="{{ asset('js/geo-location.js') }}"></script>

<script src="{{ asset('js/delivery-address.min.js') }}"></script>


@yield('parent-js')

<!-- User define custom dynamic js file -->
<script src="{{ asset('Modules/CMS/Resources/assets/js/user-custom.js?v=' . time()) }}"></script>
</body>

</html>
