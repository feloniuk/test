<!DOCTYPE html>
<html lang="{{ App::getLocale() }}" dir="{{ languageDirection() ?? 'ltr' }}">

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
                @yield('page_title', env('APP_NAME', ''))
            @endif
        @endif
    </title>

    <meta charset="UTF-8" />
    <meta name="author" content="{{config('coolorca.brand')}}">
    <meta name="publisher" content="{{config('coolorca.company_name')}}" />
    <link rel="canonical" href="{{ config('app.url') . (empty(request()->path()) || request()->path() == '/'  ? '' : '/' . request()->path()) }}" />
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

            ::-webkit-scrollbar {
                width: 5px;
                height: 5px;
                border-radius: 5px;
            }

            ::-webkit-scrollbar-track {
                background-color: rgba(211, 211, 211, 0.2);
                box-shadow: 0 0 2px 2px rgba(211, 211, 211, 0.7);
                border-radius: 5px;
            }

            ::-webkit-scrollbar-thumb {
                background-color: rgba(211, 211, 211, 1);
                       border-radius: 5px;
            }

            scrollbar-color: {{ $primaryColor }} rgba(0, 0, 0, 0.2);

            -ms-overflow-style: scrollbar;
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
//        $uncategorized = App\Models\Category::parents(9,true);
//        $uncategorized = App\Models\Category::parents(5, false, 'web');
//        $categories = $uncategorized->where('id', '!=', 1);
        $categories = App\Models\Category::getParentCategory(0, false);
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

    @if (!empty($header['top']['show_header']))
        @include('../site/layouts.includes.top_nav')
    @endif

    <!-- header section start -->
    @include('../site/layouts.includes.header')
    <!-- header section end -->

    <!-- Bottom nav section start-->
    @include('../site/layouts.includes.bottom_nav')
    <!-- Bottom nav section End-->

    <div class="main-body">
        <div class="page-wrapper">
            {{-- container classes: flex justify-between lg:mx-4 xl:mx-32 2xl:mx-64 3xl:mx-92 --}}
            @if(str_contains(request()->getUri(), 'user') || str_contains(request()->getUri(), 'chat'))

                <div class="flex justify-between">
                    <div class="flex md:justify-between w-full grid-admin__container">
                        <div class="col hidden md:block  mt-12 rounded-lg bg-white w-4/12 ml-7 lg:w-max">

                            <!-- Sidebar -->
                            @include('site.layouts.user_panel.includes.sidebar')
                        </div>
                        <div class="col w-full lg:w-10/12">
                            <!-- Main content -->
                            @yield('parent-content')

                        </div>
                    </div>
                </div>
            @else
                <!-- Main content -->
                @yield('parent-content')

            @endif

        </div>
        <!-- section footer start -->
        @include('../site/layouts.includes.footer')
        <!-- section footer end -->

    </div>


    @include('../site/layouts.includes.product_view')


    <!-- Defer loading of all stylesheets -->

    <script src="{{ asset('dist/js/custom/site/formatting.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/swiper/swiper-bundle.min.js') }}"></script>

    <!-- Custom Js -->
    <script src="{{ asset('js/master.min.js') }}"></script>

    @include('scripts.currency')

{{--
    <script src="{{ asset('dist/js/custom/site/delivery-address.min.js') }}"></script>
--}}
    <script>
        let oldCountry = "{!! 'null' !!}";
        let oldState = "{!! 'null' !!}";
        let oldCity = "{!! 'null' !!}";
    </script>
    <script src="{{ asset('js/geo-location.js') }}"></script>

    <!-- поменять на min js и путь убрать!-->
    <script src="{{ asset('dist/js/custom/site/delivery-address.js') }}"></script>


    @yield('parent-js')

    <!-- User define custom dynamic js file -->
    <script src="{{ asset('Modules/CMS/Resources/assets/js/user-custom.js?v=' . time()) }}"></script>
<script>
    $('.page-wrapper').on('click',function(){
        if($('#mainMenuDropdown').hasClass('show')){
            $('#mainMenuDropdown').removeClass('show');
        }
    });

</script>
<script>
    var ratingValue = 0;
    var amount = [];
    var rateClickEnable = false;

    var defaultPrice = $("#item_price").text();
    var selectedIds = [];
    var outOfStockVisible = 0;
    // possbileVariations = JSON.parse(possbileVariations);
    // defaultAttributes = JSON.parse(defaultAttributes);
    // if (itemType != 'Variable Product') {
    //     getCountDown(formatedSaleTo, offerFlag);
    // }
    var actualArray = [];
    // defaultSelect();
    var discountInPercent = 0;


    </script>
    <script src="{{ asset('dist/js/custom/site/review.js') }}"></script>

</body>

</html>
