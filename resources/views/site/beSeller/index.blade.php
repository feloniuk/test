@php
    $page = \Modules\CMS\Entities\Page::firstWhere('slug', 'be-a-seller');
@endphp
@extends('.site.layouts.app')
@section('page_title', $page->meta_title ?? $page->title)
@section('css')
    <link rel="stylesheet" href="{{ asset('bootstrap/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/be_seller.css') }}">
@endsection
@section('seo')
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
@endsection

@section('content')
    @php
    $currentCurrency = \App\Models\Currency::getCurrentCurrency();
 @endphp
    <div class="bg-image md:bg-cover">
        <div
            class=" main-content__block lg:mx-4 2xl:mx-64 xl:mx-32 mx-5 {{ languageDirection() == 'ltr' ? '3xl:mr-36 3xl:ml-92 md:text-left' : '3xl:ml-36 3xl:mr-92 md:text-right' }} md:flex md:justify-between md:items-start items-center text-center justify-center">
            <div class=" main-content xl:pt-135p lg:pt-28 lg:2/5 md:w-1/2 pt-52p text-gray-12">
                <p class="mt-1 dm-sans font-medium lg:text-xl md:text-lg text-15">{{ __('Want your shop to go online?') }}</p>
                <h1 class="dm-bold lg:mt-2 seller-title leading-60p uppercase mt-2.5 lg:text-46 md:text-40 text-3xl font-bold">{{ __('Become a seller') }}</h1>
                <p class="font-normal dm-regular lg:mt-5p mt-2 lg:mx-0 lg:px-0 mx-auto text-26 md:text-base xs:text-lg text-base">{{ __('And millions of shoppers can’t wait to') }}</p>
                <p class="font-normal dm-regular lg:mt-3.5 lg:mx-0 lg:px-0 mx-auto lg:text-26 md:text-base xs:text-lg text-base">{{ __('See what you have in store!') }}</p>
                <div class="md:justify-start justify-center flex">
                    <a class="sign-in-btn animated-button seller__link"
                       href="{{ route('site.signUpSellerView') }}">{{ __('Sign Up') }}
                        <svg
                            class="{{ languageDirection() == 'ltr' ? 'ml-1.5' : 'mr-1.5' }} relative neg-transition-scale"
                            xmlns="http://www.w3.org/2000/svg" width="13" height="8" viewBox="0 0 13 8" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M8.92948 0L7.75346 1.20177L9.66016 3.15022H1.68894C1.22968 3.15022 0.857371 3.53068 0.857371 4C0.857371 4.46932 1.22968 4.84978 1.68894 4.84978H9.66016L7.75346 6.79823L8.92948 8L12.8438 4L8.92948 0Z"
                                  fill="rgb(243, 112, 18)"/>
                        </svg>
                    </a>
                    <a class="sign-in-btn animated-button seller__link"
                       href="{{ route('site.signInSellerView') }}" style="margin-left: 20px">{{ __('Sign In') }}
                        <svg
                            class="{{ languageDirection() == 'ltr' ? 'ml-1.5' : 'mr-1.5' }} relative neg-transition-scale"
                            xmlns="http://www.w3.org/2000/svg" width="13" height="8" viewBox="0 0 13 8" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M8.92948 0L7.75346 1.20177L9.66016 3.15022H1.68894C1.22968 3.15022 0.857371 3.53068 0.857371 4C0.857371 4.46932 1.22968 4.84978 1.68894 4.84978H9.66016L7.75346 6.79823L8.92948 8L12.8438 4L8.92948 0Z"
                                  fill="rgb(243, 112, 18)"/>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="main-content__img">
                <img class="2xl:w-850p md:h-521 md:w-532p 2xl:mt-0 xs:w-322p xs:h-52 mx-auto md:mt-16 mt-9"
                     src="{{ asset('frontend/assets/img/be-seller/header_image.svg')}}" alt="{{ __('Image') }}">
            </div>
        </div>
    </div>
    <div class="container-info">
        <span>Global registration allows you to create a Cool Оrca trading account worldwide with a single merchant seller account.</span>
        <span>This unifies your sales experience across Cool Orca International and makes it easier to manage and scale your business.</span>
        <span>By using a single seller account, you will have access to a single view of sales, orders, and customer messages from all countries where you sell.</span>
        <span>You can also access tools previously restricted to certain countries and get a discount on the monthly fee for the Enterprise Sales Plan.</span>
        <span>When you register to sell on Cool Orca, you will have merged accounts in a global network, including North America (USA, Canada, and Mexico), European stores (UK, Germany, France, Italy, Netherlands, Poland, Sweden, and Spain), Japan, Australia, and all other countries.</span>
    </div>

    <div class="mt-10">
        <div class="container-tab">
            <ul>
                <li class="">
                    <button id="button1" class="tab-btn" onclick="showPage(1)" aria-expanded="false">{{ __('Benefits') }}</button>
                </li>
                <li class="">
                    <button id="button2" class="tab-btn"
                            onclick="showPage(2)" aria-expanded="false">{{ __('How It Works') }}</button>
                </li>
                <li class="">
                    <button id="button3" class="tab-btn" onclick="showPage(3)" aria-expanded="false">{{ __('Pricing') }}</button>
                </li>
                <li class="">
                    <button id="button4" class="tab-btn" onclick="showPage(4)" aria-expanded="false">{{ __('FAQ') }}</button>
                </li>

            </ul>
        </div>

        <div class="page" id="page1">
            <div class="mt-8">
                <div class="head-container">
                    <div class="text-center">
                        <h2 class="page-title">{{ __('Benefits') }}</h2>
                        <h3 class="page-subtitle">{{ __('Selling online has never been easier.') }}</h3>
                    </div>
                </div>
                <ul class="tab-content__list">
                    <li class="tab-content__item">
                        <div class="tab-content__block">
                            <span class="fa-stack fa-4x tab-icon">
            <i class="fa fa-circle fa-stack-2x text-orange-5"></i>
            <i class="fa fa-rocket fa-stack-1x fa-inverse"></i>
        </span>
                            <div class="tab-content__text-wrapper">
                                <h4 class="tab-content__title">{{ __('Start Selling in Minutes') }}</h4>
                                <p class="tab-content__description">{{ __('Get straight to growing your business. We handle everything to sell online. So you can focus on your business rather managing the infrastructure.') }}</p>
                            </div>
                        </div>
                    </li>
                    <li class="tab-content__item">
                        <div class="tab-content__block">
                            <span class="fa-stack fa-4x tab-icon">
            <i class="fa fa-circle fa-stack-2x text-orange-5"></i>
            <i class="fa fa-tablet fa-stack-1x fa-inverse"></i>
        </span>
                            <div class="tab-content__text-wrapper">
                                <h4 class="tab-content__title">{{ __('Comprehensive Dashboard') }}</h4>
                                <p class="tab-content__description">{{ 'Get a holistic and detailed view of your business to better understand sales, orders, and customers to better tailor your products.'  }}</p>
                            </div>
                        </div>
                    </li>
                    <li class="tab-content__item">
                        <div class="tab-content__block">
                            <span class="fa-stack fa-4x tab-icon">
            <i class="fa fa-circle fa-stack-2x text-orange-5"></i>
            <i class="fa fa-credit-card fa-stack-1x fa-inverse"></i>
        </span>
                            <div class="tab-content__text-wrapper">
                                <h4 class="tab-content__title">{{ __('Get paid instantly after the order is completed') }}</h4>
                                <p class="tab-content__description">{!! __('CoolOrca accept Mastercard, Visa, American Express, Maestro and others payments.
                                                                            We offer three Seller profile plans, each has its benefits.
                                                                            All our payments are secured and are completely safe.') !!}</p>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        <div class="page" id="page2">
            <div class="mt-8">
                <div class="head-container">
                    <div class="md:w-full text-center">
                        <h2 class="page-title">{{ __('How It Works') }}</h2>
                        <h3 class="page-subtitle text-muted">{{ __('It is Good To Know How The System Works, Before You Register') }}</h3>
                    </div>
                </div>
                <ul class="tab-content__list">
                    <li class="tab-content__item">
                        <div class="tab-content__block">
                            <div class="tab-content__img-container">
                                <img class="tab-content__img"
                                     src="{{ asset('images/seller-register/step_1.webp') }}" alt="Register as merchant">
                            </div>
                            <div class="tab-content__text-wrapper">
                                <h4 class="tab-content__title">{{ __('Register as Merchant') }}</h4>
                                <p class="tab-content__description">{!! __('Creating an account is very simple,
                                    Your merchant dashboard will be ready as soon as your are registered.
                                    You can manage everything that belongs to your store and running the business.') !!}</p>
                            </div>
                        </div>
                    </li>
                    <li class="tab-content__item">
                        <div class="tab-content__block">
                            <div class="tab-content__img-container">
                                <img class="tab-content__img"
                                     src="{{ asset('images/seller-register/step_2.webp') }}" alt="List Your Items">
                            </div>
                            <div class="tab-content__text-wrapper">
                                <h4 class="tab-content__title">{{ __('List Your Items') }}</h4>
                                <p class="tab-content__description">{!! __('Listing your products is really simple through our easy to use the self-serve portal.
                                        Upload including high-quality product images and additional details.') !!}</p>
                            </div>
                        </div>
                    </li>
                    <li class="tab-content__item">
                        <div class="tab-content__block">
                            <div class="tab-content__img-container">
                                <img class="tab-content__img"
                                     src="{{ asset('images/seller-register/step_3.webp') }}" alt="Sell & Fulfill Orders">
                            </div>
                            <div class="tab-content__text-wrapper">
                                <h4 class="tab-content__title">{{ __('Sell & Fulfill Orders') }}</h4>
                                <p class="tab-content__description">{!! __('After you list your offers, customers can visit them on the Marketplace. We will notify you when customers place an order. Fulfill the order on promised time is very important.') !!}</p>
                            </div>
                        </div>
                    </li>
                    {{--
                                        <li class="tab-content__item tab-content-5">
                                            <div class="timeline-image">
                                                <h4>{!! __('Be Part Of Our Story') !!}</h4>
                                            </div>
                                        </li>
                    --}}
                </ul>
            </div>
        </div>
        <div class="page" id="page3">
            <div class="mt-8">
                <div class="head-container">
                    <div class="md:w-full text-center">
                        <h2 class="page-title">{{ __('Pricing') }}</h2>
                        <h3 class="page-subtitle">{{ __('Choose a subscription that best fit your need.')}}</h3>
                    </div>
                </div>
                <div class="row">
                    @if(!$plans->isEmpty())
                        <ul class='tab-content__list tab-content__list-price'>
                            @foreach ($plans as $plan)
                                @if($plan->id != 1)
                                    <li class="tab-content__item tab-content__item-price {{$plan->name == 'Business' ? 'popular' : ''}}">
                                        <div class="tab-content__block">
                                            <div class="pricing-head__wrapper">
                                                <h3 class="pricing-head__title">{{ $plan->name }}</h3>
                                                @if (strtoupper($plan->name) == "PROFESSIONAL")
                                                    <svg xmlns="http://www.w3.org/2000/svg" version="1.0" width="50px" height="50px" viewBox="0 0 512.000000 512.000000" preserveAspectRatio="xMidYMid meet">

                                                        <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)" fill="lime">
                                                            <path d="M2405 5109 c-995 -75 -1775 -921 -1775 -1924 0 -639 322 -1238 860 -1599 85 -57 332 -186 357 -186 11 0 13 -125 13 -669 0 -661 0 -669 21 -695 13 -17 30 -26 49 -26 18 0 134 61 326 171 256 146 301 169 320 160 12 -5 149 -82 303 -170 183 -105 291 -161 309 -161 17 0 37 9 48 21 18 20 19 49 22 693 l3 671 90 39 c388 167 739 503 936 897 572 1144 -117 2517 -1382 2754 -78 14 -317 36 -370 33 -11 0 -69 -5 -130 -9z m310 -149 c227 -22 407 -72 612 -170 562 -269 934 -797 1002 -1422 89 -811 -419 -1598 -1199 -1859 -509 -170 -1040 -111 -1497 166 -580 352 -915 1026 -842 1693 98 904 834 1579 1744 1600 39 1 120 -3 180 -8z m-550 -3655 c185 -38 358 -49 531 -36 122 9 347 48 399 68 13 4 15 -68 15 -562 0 -312 -4 -565 -8 -563 -5 1 -124 69 -264 150 -141 82 -266 148 -279 148 -14 0 -139 -66 -283 -150 -142 -82 -260 -150 -262 -150 -2 0 -4 255 -4 566 0 521 1 566 16 560 9 -4 72 -18 139 -31z"/>
                                                            <path d="M3242 4573 c-12 -10 -25 -32 -28 -50 -8 -40 11 -59 144 -145 361 -233 603 -652 630 -1092 7 -100 12 -129 27 -146 25 -27 78 -27 106 1 21 21 21 29 16 138 -6 132 -35 286 -77 411 -115 345 -366 662 -673 849 -85 52 -115 59 -145 34z"/>
                                                            <path d="M1479 3641 l-24 -19 0 -432 0 -432 24 -19 c22 -18 42 -19 285 -19 253 0 263 1 312 24 155 72 203 276 98 414 l-26 33 20 22 c36 38 62 108 62 168 0 112 -55 205 -152 253 -52 26 -52 26 -314 26 -243 0 -263 -1 -285 -19z m541 -146 c87 -45 74 -190 -20 -222 -22 -7 -102 -12 -212 -12 l-178 -1 0 125 0 125 190 0 c151 0 197 -3 220 -15z m-20 -388 c41 -14 80 -68 80 -109 0 -44 -29 -97 -61 -113 -22 -12 -71 -15 -219 -15 l-190 0 0 125 0 125 178 -1 c110 0 190 -5 212 -12z"/>
                                                            <path d="M2910 3640 c-19 -19 -20 -33 -20 -450 0 -417 1 -431 20 -450 19 -19 33 -20 283 -20 253 0 264 1 312 24 91 42 145 123 153 228 5 77 -13 138 -55 189 l-26 30 21 22 c58 61 78 177 46 269 -21 63 -78 126 -138 154 -49 23 -59 24 -313 24 -250 0 -264 -1 -283 -20z m540 -145 c63 -33 79 -138 29 -191 -34 -37 -78 -44 -266 -44 l-173 0 0 125 0 125 190 0 c151 0 197 -3 220 -15z m-20 -388 c67 -23 99 -111 65 -177 -28 -54 -54 -60 -265 -60 l-190 0 0 125 0 125 178 -1 c110 0 190 -5 212 -12z"/>
                                                            <path d="M2480 3301 c-74 -23 -117 -61 -149 -131 -41 -90 -18 -164 52 -164 45 0 65 17 73 63 9 51 19 67 52 80 41 17 99 -7 108 -44 11 -43 -10 -71 -113 -146 -140 -103 -163 -126 -163 -166 0 -20 8 -41 20 -53 19 -19 33 -20 213 -20 189 0 194 1 215 23 13 13 22 36 22 54 0 45 -30 66 -101 71 l-61 5 46 46 c54 55 76 104 76 168 0 140 -156 255 -290 214z"/>
                                                            <path d="M1007 3249 c-32 -19 -37 -53 -27 -179 39 -478 273 -895 658 -1169 163 -117 224 -134 257 -71 28 53 13 73 -114 157 -384 254 -621 658 -650 1110 -8 114 -11 129 -31 145 -25 20 -65 23 -93 7z"/>
                                                        </g>
                                                    </svg>
                                                @elseif (strtoupper($plan->name) == "BUSINESS")
                                                    <svg xmlns="http://www.w3.org/2000/svg" version="1.0" width="50px" height="50px" viewBox="0 0 512.000000 512.000000" preserveAspectRatio="xMidYMid meet">

                                                        <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)" fill="lime">
                                                            <path d="M2355 5110 c-713 -81 -1322 -543 -1587 -1203 -92 -229 -128 -404 -135 -667 -6 -211 9 -347 57 -536 117 -454 400 -851 792 -1115 93 -63 255 -151 336 -182 l42 -17 0 -674 0 -675 26 -20 c15 -12 36 -21 48 -21 11 0 157 79 323 174 l302 174 303 -174 c167 -96 312 -174 324 -174 12 0 32 9 45 19 l24 19 5 677 5 677 80 36 c218 99 378 208 548 372 393 378 597 853 597 1388 0 507 -183 963 -534 1329 -298 311 -649 500 -1065 574 -133 23 -410 33 -536 19z m549 -180 c375 -81 674 -245 931 -512 138 -142 226 -266 309 -433 77 -153 115 -259 150 -416 149 -670 -107 -1367 -659 -1790 -207 -159 -453 -269 -736 -331 -91 -19 -133 -22 -334 -23 -205 0 -243 3 -345 24 -472 98 -872 363 -1132 750 -362 540 -404 1203 -113 1786 135 271 349 511 609 686 205 136 454 232 715 274 132 22 476 13 605 -15z m-739 -3628 c273 -57 578 -54 833 8 46 11 90 20 98 20 12 0 14 -79 14 -556 0 -494 -2 -555 -15 -550 -9 3 -121 67 -250 141 -129 75 -246 140 -260 145 -35 13 -51 6 -315 -148 -124 -72 -233 -134 -243 -137 -16 -7 -17 24 -17 550 l0 557 28 -4 c15 -3 72 -15 127 -26z"/>
                                                            <path d="M3231 4564 c-26 -33 -27 -79 -3 -100 9 -8 67 -47 127 -87 362 -234 609 -661 631 -1092 3 -55 10 -112 16 -127 12 -33 55 -52 89 -39 45 17 51 34 50 133 -8 511 -319 1036 -769 1299 -79 46 -112 49 -141 13z"/>
                                                            <path d="M1589 3641 l-29 -29 0 -416 c0 -283 4 -423 11 -439 19 -43 45 -47 298 -47 272 0 316 8 382 67 58 53 90 113 96 182 8 81 -2 121 -42 182 l-35 51 24 29 c42 49 59 111 54 188 -6 82 -36 141 -100 195 -69 59 -109 66 -386 66 l-244 0 -29 -29z m552 -148 c74 -44 70 -176 -7 -211 -16 -8 -94 -12 -219 -12 l-195 0 0 120 0 120 196 0 c166 0 200 -3 225 -17z m14 -416 c41 -41 52 -90 32 -140 -28 -66 -47 -72 -269 -75 l-198 -4 0 126 0 126 201 0 201 0 33 -33z"/>
                                                            <path d="M3307 3660 c-230 -58 -355 -340 -281 -634 33 -130 106 -226 210 -277 56 -28 78 -33 162 -37 88 -4 99 -2 125 18 21 17 27 30 27 60 0 54 -25 69 -127 74 -101 6 -139 22 -187 77 -123 145 -90 469 57 546 19 9 71 19 125 24 109 8 132 22 132 79 0 59 -26 75 -124 77 -44 1 -98 -2 -119 -7z"/>
                                                            <path d="M2581 3297 c-50 -19 -106 -71 -130 -120 -28 -57 -28 -130 -1 -157 44 -44 130 -11 130 50 0 70 91 109 140 60 26 -26 26 -70 0 -98 -11 -12 -71 -60 -134 -106 -62 -47 -116 -93 -120 -102 -12 -32 -5 -66 19 -90 l25 -25 196 3 c192 3 196 3 215 27 26 32 24 73 -6 101 -19 18 -36 23 -84 24 l-59 1 52 55 c62 65 81 113 72 183 -13 113 -105 199 -220 204 -33 1 -76 -3 -95 -10z"/>
                                                            <path d="M990 3233 c-21 -26 -22 -35 -15 -133 33 -523 314 -993 756 -1265 84 -52 119 -56 154 -20 46 45 28 94 -52 141 -221 127 -433 355 -551 590 -89 177 -152 422 -152 589 0 92 -21 125 -80 125 -30 0 -43 -6 -60 -27z"/>
                                                        </g>
                                                    </svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" version="1.0" width="50px" height="50px" viewBox="0 0 512.000000 512.000000" preserveAspectRatio="xMidYMid meet">
                                                        <g transform="translate(100.000000,400.000000) scale(0.070000,-0.070000)" fill="lime">
                                                            <path d="M1290 4938 c-49 -25 -90 -89 -90 -140 0 -15 82 -191 190 -408 105 -209 190 -383 190 -385 0 -3 -37 -5 -83 -5 -108 0 -162 -25 -194 -90 -22 -42 -23 -55 -23 -297 l0 -253 -333 0 c-196 0 -358 -4 -393 -11 -190 -35 -348 -193 -383 -383 -15 -83 -15 -2329 0 -2412 35 -190 193 -348 383 -383 42 -8 653 -11 2015 -11 2124 0 2018 -2 2130 54 67 34 149 113 191 182 72 120 69 54 69 1364 0 1310 3 1244 -69 1364 -42 69 -124 148 -191 182 -96 48 -147 54 -516 54 l-343 0 0 253 c0 242 -1 255 -23 297 -32 64 -72 84 -183 90 l-91 5 189 385 c103 211 188 396 188 410 0 49 -42 113 -90 138 -44 22 -45 22 -550 22 -619 0 -565 13 -654 -158 -32 -62 -63 -111 -68 -110 -6 2 -36 53 -67 113 -86 168 -33 155 -651 155 -505 0 -506 0 -550 -22z m1090 -618 l160 -320 -303 0 -302 0 -158 315 c-86 173 -157 317 -157 320 0 3 135 5 300 5 l300 0 160 -320z m960 0 l-160 -320 -140 0 -140 0 -80 160 -80 160 80 160 80 160 300 0 300 0 -160 -320z m180 -800 l0 -160 -960 0 -960 0 0 160 0 160 960 0 960 0 0 -160z m1046 -506 c15 -11 37 -33 48 -48 21 -27 21 -31 21 -1206 0 -1175 0 -1179 -21 -1206 -11 -15 -33 -37 -48 -48 l-27 -21 -1973 -3 -1973 -2 -34 23 c-18 12 -44 38 -56 56 l-23 34 0 1167 0 1167 23 34 c12 18 38 44 56 56 l34 23 1973 -2 1973 -3 27 -21z"></path>
                                                            <path d="M2863 2705 c-154 -42 -261 -155 -293 -311 -7 -33 -10 -261 -8 -665 l3 -614 23 -58 c44 -108 121 -184 233 -230 53 -22 64 -22 584 -25 566 -3 609 -1 698 45 60 30 138 106 166 161 50 98 51 115 51 752 0 637 -1 654 -51 752 -47 92 -158 174 -267 197 -84 18 -1071 14 -1139 -4z m1112 -330 l25 -24 0 -591 0 -591 -25 -24 -24 -25 -511 0 -511 0 -24 25 -25 24 0 591 0 591 25 24 24 25 511 0 511 0 24 -25z"></path>
                                                            <path d="M3040 2000 l0 -160 400 0 400 0 0 160 0 160 -400 0 -400 0 0 -160z"></path>
                                                            <path d="M3040 1520 l0 -160 400 0 400 0 0 160 0 160 -400 0 -400 0 0 -160z"></path>
                                                            <path d="M1425 2548 c-227 -43 -408 -284 -380 -506 8 -61 38 -154 61 -190 9 -13 14 -25 12 -26 -124 -85 -194 -161 -247 -270 -54 -111 -66 -170 -66 -316 1 -106 4 -134 23 -180 33 -81 85 -146 152 -189 100 -65 110 -66 545 -66 350 0 395 2 441 18 114 39 203 125 245 234 30 81 37 223 15 334 -37 183 -130 316 -304 435 -2 1 3 13 12 26 23 36 53 129 61 190 16 125 -40 274 -139 374 -116 115 -270 163 -431 132z m175 -330 c57 -39 75 -72 75 -138 0 -97 -58 -155 -155 -155 -66 0 -99 18 -137 75 -89 131 86 306 217 218z m114 -638 c72 -27 139 -88 173 -158 23 -47 28 -72 31 -153 4 -94 3 -99 -21 -123 l-26 -26 -351 0 -351 0 -24 25 c-23 22 -25 32 -25 109 0 115 26 183 94 252 78 77 128 93 303 93 119 1 151 -2 197 -19z"></path>
                                                        </g>
                                                    </svg>
                                                @endif
                                            </div>

                                            <ul class="pricing-feature__list">
                                                <li class='pricing-feature__item'>
                                                    <div class="pricing-feature__wrapper">
                                                        <div class="pricing-feature__item-icon">
                                                            <svg fill="#000000" version="1.1" id="staff-icon"
                                                                 xmlns="http://www.w3.org/2000/svg"
                                                                 xmlns:xlink="http://www.w3.org/1999/xlink" width="25px"
                                                                 height="25px" viewBox="0 0 39.66 39.66"
                                                                 xml:space="preserve"><g id="SVGRepo_bgCarrier"
                                                                                         stroke-width="0"></g>
                                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                                   stroke-linejoin="round"></g>
                                                                <g id="SVGRepo_iconCarrier">
                                                                    <g>
                                                                        <g id="_x31__143_">
                                                                            <g>
                                                                                <path
                                                                                    d="M4.619,15.479c0.888,3.39,3.752,6.513,7.382,6.513c3.684,0,6.594-3.109,7.504-6.49c0.346-0.039,0.632-0.303,0.663-0.663 l0.115-1.336c0.029-0.348-0.189-0.646-0.506-0.756c-0.006-0.08-0.008-0.161-0.017-0.24c-0.068-3.062-0.6-5.534-3.01-6.556 c-2.544-1.078-4.786-1.093-6.432-0.453C10.21,5.541,9.931,5.912,9.822,5.979C9.713,6.046,9.136,5.856,8.917,5.907 c-3.61,0.516-4.801,3.917-4.538,6.569C4.371,12.55,4.366,12.625,4.36,12.7c-0.349,0.087-0.599,0.404-0.567,0.774l0.114,1.336 C3.94,15.188,4.25,15.462,4.619,15.479z M5.388,12.833c1.581-0.579,4.622-1.79,4.952-2.426c1.383,1.437,6.267,2.244,8.411,2.513 c0.009,0.139,0.021,0.274,0.021,0.414c0,3.525-2.958,7.623-6.771,7.623c-3.799,0-6.638-4.024-6.638-7.623 C5.362,13.165,5.375,13,5.388,12.833z"></path>
                                                                                <path
                                                                                    d="M17.818,20.777c-0.19-0.029-0.376,0.014-0.498,0.063l-3.041,4.113l-2.307-1.84l-0.014,0.012v0.013l-0.003-0.003 l-2.307,1.84l-3.041-4.113c-0.121-0.05-0.308-0.093-0.498-0.064C0.364,21.608,0,34.584,0,34.584l11.969,0.008v-0.021 l11.958-0.008C23.928,34.563,23.562,21.587,17.818,20.777z"></path>
                                                                                <path
                                                                                    d="M23.997,15.302c0.72,2.75,3.044,5.281,5.987,5.281c2.988,0,5.349-2.521,6.087-5.264c0.28-0.032,0.513-0.245,0.538-0.537 l0.093-1.083c0.024-0.283-0.154-0.525-0.411-0.614c-0.004-0.063-0.007-0.13-0.014-0.193c-0.055-2.483-0.486-4.49-2.44-5.318 c-2.063-0.874-3.882-0.887-5.217-0.368c-0.087,0.035-0.313,0.336-0.401,0.392c-0.09,0.055-0.557-0.101-0.734-0.059 c-2.928,0.418-3.895,3.177-3.682,5.328c-0.007,0.061-0.01,0.121-0.015,0.182c-0.283,0.071-0.485,0.328-0.459,0.627l0.092,1.083 C23.446,15.065,23.698,15.288,23.997,15.302z M24.62,13.155c1.282-0.47,3.75-1.452,4.017-1.968 c1.123,1.164,5.084,1.818,6.822,2.039c0.008,0.11,0.018,0.222,0.018,0.335c0,2.858-2.398,6.183-5.492,6.183 c-3.082,0-5.385-3.264-5.385-6.183C24.6,13.425,24.609,13.29,24.62,13.155z"></path>
                                                                                <path
                                                                                    d="M34.703,19.6c-0.154-0.024-0.305,0.011-0.402,0.05l-2.468,3.337l-1.871-1.492l-0.011,0.009v0.011l-0.003-0.002 l-1.871,1.492l-2.468-3.337c-0.098-0.04-0.25-0.073-0.402-0.05c-1.521,0.214-2.574,1.482-3.307,3.089 c0.433,0.669,1.043,1.736,1.56,3.14c0.515,1.395,0.856,3.295,1.078,4.958l5.422,0.003v-0.018l9.7-0.006 C39.659,30.781,39.363,20.254,34.703,19.6z"></path>
                                                                            </g>
                                                                        </g>
                                                                    </g>
                                                                </g></svg>
                                                        </div>
                                                        <div class="pricing-feature__item-text">
                                                            {{ __(':size Staff Users', ['size' => $plan->team_size]) }}
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class='pricing-feature__item'>
                                                    <div class="pricing-feature__wrapper">
                                                        <div class="pricing-feature__item-icon">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="25px" height="25px" viewBox="0 0 24 24">
                                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M12.4856 1.12584C12.1836 0.958052 11.8164 0.958052 11.5144 1.12584L2.51436 6.12584L2.5073 6.13784L2.49287 6.13802C2.18749 6.3177 2 6.64568 2 7V16.9999C2 17.3631 2.19689 17.6977 2.51436 17.874L11.5022 22.8673C11.8059 23.0416 12.1791 23.0445 12.4856 22.8742L21.4856 17.8742C21.8031 17.6978 22 17.3632 22 17V7C22 6.64568 21.8125 6.31781 21.5071 6.13813C21.4996 6.13372 21.4921 6.12942 21.4845 6.12522L12.4856 1.12584ZM5.05923 6.99995L12.0001 10.856L14.4855 9.47519L7.74296 5.50898L5.05923 6.99995ZM16.5142 8.34816L18.9409 7L12 3.14396L9.77162 4.38195L16.5142 8.34816ZM4 16.4115V8.69951L11 12.5884V20.3004L4 16.4115ZM13 20.3005V12.5884L20 8.69951V16.4116L13 20.3005Z"/>
                                                            </svg>
                                                        </div>
                                                        <div class="pricing-feature__item-text">
                                                            {{ __(':limit Items', ['limit' => $plan->stock_limit]) }}
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class='pricing-feature__item'>
                                                    <div class="pricing-feature__wrapper">
                                                        <div class="pricing-feature__item-icon">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="#000000" width="25px" height="25px" viewBox="0 0 24 24"><path d="M20 2H8c-1.103 0-2 .897-2 2v12c0 1.103.897 2 2 2h12c1.103 0 2-.897 2-2V4c0-1.103-.897-2-2-2zM8 16V4h12l.002 12H8z"/><path d="M4 8H2v12c0 1.103.897 2 2 2h12v-2H4V8zm11-2h-2v3h-3v2h3v3h2v-3h3V9h-3z"/></svg>
                                                        </div>
                                                        <div class="pricing-feature__item-text">
                                                            {!! currency()->symbol !!}(0.99) {{ __('Extra listing') }}
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class='pricing-feature__item'>
                                                    <div class="pricing-feature__wrapper">
                                                        <div class="pricing-feature__item-icon">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="25px" height="25px" viewBox="0 0 48 48"><path d="M44,7.1V14a2,2,0,0,1-2,2H35a2,2,0,0,1-2-2.3A2.1,2.1,0,0,1,35.1,12h2.3A18,18,0,0,0,6.1,22.2a2,2,0,0,1-2,1.8h0a2,2,0,0,1-2-2.2A22,22,0,0,1,40,8.9V7a2,2,0,0,1,2.3-2A2.1,2.1,0,0,1,44,7.1Z"/><path d="M4,40.9V34a2,2,0,0,1,2-2h7a2,2,0,0,1,2,2.3A2.1,2.1,0,0,1,12.9,36H10.6A18,18,0,0,0,41.9,25.8a2,2,0,0,1,2-1.8h0a2,2,0,0,1,2,2.2A22,22,0,0,1,8,39.1V41a2,2,0,0,1-2.3,2A2.1,2.1,0,0,1,4,40.9Z"/><path d="M24.7,22c-3.5-.7-3.5-1.3-3.5-1.8s.2-.6.5-.9a3.4,3.4,0,0,1,1.8-.4,6.3,6.3,0,0,1,3.3.9,1.8,1.8,0,0,0,2.7-.5,1.9,1.9,0,0,0-.4-2.8A9.1,9.1,0,0,0,26,15.3V13a2,2,0,0,0-4,0v2.2c-3,.5-5,2.5-5,5.2s3.3,4.9,6.5,5.5,3.3,1.3,3.3,1.8-1.1,1.4-2.5,1.4h0a6.7,6.7,0,0,1-4.1-1.3,2,2,0,0,0-2.8.6,1.8,1.8,0,0,0,.3,2.6A10.9,10.9,0,0,0,22,32.8V35a2,2,0,0,0,4,0V32.8a6.3,6.3,0,0,0,3-1.3,4.9,4.9,0,0,0,2-4h0C31,23.8,27.6,22.6,24.7,22Z"/></svg>
                                                        </div>
                                                        <div class="pricing-feature__item-text">
                                                            @if ($plan->cost == 0)
                                                                {{ __('Up to €10000') }}
                                                                @else
                                                                {{ __('Unlimited') }}
                                                            @endif
                                                        </div>
                                                        @if ($plan->cost == 0)
                                                            <a href="https://www.coolorca.com/Taxes%20and%20regulations/policies">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                                    <g clip-path="url(#clip0_429_11086)">
                                                                        <circle cx="12" cy="11.9999" r="9" stroke="#292929" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                        <rect x="12" y="16" width="0.01" height="0.01" stroke="#292929" stroke-width="3.75" stroke-linejoin="round"/>
                                                                        <path d="M12 12L12 8" stroke="#292929" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    </g>
                                                                    <defs>
                                                                        <clipPath id="clip0_429_11086">
                                                                            <rect width="24" height="24" fill="white"/>
                                                                        </clipPath>
                                                                    </defs>
                                                                </svg>
                                                            </a>

                                                        @endif
                                                    </div>
                                                </li>
                                                <li class='pricing-feature__item'>
                                                    <div class="pricing-feature__wrapper">
                                                        <div class="pricing-feature__item-icon">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="25px" height="25px" viewBox="0 0 1024 1024"><path d="M320 288v-22.336C320 154.688 405.504 64 512 64s192 90.688 192 201.664v22.4h131.072a32 32 0 0 1 31.808 28.8l57.6 576a32 32 0 0 1-31.808 35.2H131.328a32 32 0 0 1-31.808-35.2l57.6-576a32 32 0 0 1 31.808-28.8H320zm64 0h256v-22.336C640 189.248 582.272 128 512 128c-70.272 0-128 61.248-128 137.664v22.4zm-64 64H217.92l-51.2 512h690.56l-51.264-512H704v96a32 32 0 1 1-64 0v-96H384v96a32 32 0 0 1-64 0v-96z"/></svg>
                                                        </div>
                                                        <div class="pricing-feature__item-text">

                                                            @if (strtoupper($plan->name) == "PROFESSIONAL")
                                                                {{ __('All') }}
                                                            @else
                                                                {{ __('Excl. restricted items') }}
                                                            @endif
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class='pricing-feature__item'>
                                                    <div class="pricing-feature__wrapper">
                                                        <div class="pricing-feature__item-icon">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="#000000" width="25px" height="25px" viewBox="0 0 24 24"><path d="M20 2H8c-1.103 0-2 .897-2 2v12c0 1.103.897 2 2 2h12c1.103 0 2-.897 2-2V4c0-1.103-.897-2-2-2zM8 16V4h12l.002 12H8z"/><path d="M4 8H2v12c0 1.103.897 2 2 2h12v-2H4V8zm11-2h-2v3h-3v2h3v3h2v-3h3V9h-3z"/></svg>
                                                        </div>
                                                        <div class="pricing-feature__item-text">
                                                            {{ __('Payout fee up to ' . $commission->amount . '% +' . currency()->symbol . '0.45') }}
                                                        </div>
                                                    </div>
                                                </li>

                                            </ul>
                                            @if ($plan->cost == 0)
                                                <div class='pricing-price'><span
                                                        class='pricing-period uppercase'>{{ __('Free') }}</span></div>
                                            @else
                                                <div class='pricing-price'>
                                                    <span
                                                        class='pricing-currency'>{{ currency()->symbol }}</span>{{ $currentCurrency->name == 'USD' ? $plan->cost : convertPrice($plan->cost )  }}<small style="font-size: 18px">/Mo</small>{{--<span class='pricing-period'>{{ __('/month') }}</span>--}}
                                                </div>
                                            @endif
                                            @if (strtoupper($plan->name) == "PROFESSIONAL")
                                                <div class="question-icon" onclick="showModal(3)"><svg xmlns="http://www.w3.org/2000/svg" fill="#000000" width="20px" height="20px" viewBox="0 0 1920 1920">
                                                        <path d="M960 1807.059c-467.125 0-847.059-379.934-847.059-847.059 0-467.125 379.934-847.059 847.059-847.059 467.125 0 847.059 379.934 847.059 847.059 0 467.125-379.934 847.059-847.059 847.059M960 0C430.645 0 0 430.645 0 960s430.645 960 960 960 960-430.645 960-960S1489.355 0 960 0m.056 1355.181 56.471.113h-56.47v-.113ZM752.64 409.65c83.69-64.715 191.661-86.4 296.696-59.294 114.862 29.703 208.264 123.106 237.968 237.967 23.378 90.466 10.729 183.303-35.464 261.459-45.515 77.026-121.186 133.948-207.586 156.084-13.779 3.502-27.783 14.796-27.783 31.85v91.708H903.529v-91.708c0-66.07 46.306-124.123 112.716-141.29 57.6-14.682 107.971-52.63 138.353-104.018 30.833-52.292 39.19-114.749 23.378-175.85-19.651-75.67-81.204-137.223-156.875-156.875-70.927-18.184-143.548-3.953-199.341 39.303-55.68 43.144-87.642 108.311-87.642 178.673H621.176c0-105.6 47.888-203.294 131.464-268.01Zm207.416 832.704c-62.343 0-112.94 50.71-112.94 112.941 0 62.23 50.597 112.941 112.94 112.941 62.231 0 112.942-50.71 112.942-112.94 0-62.231-50.71-112.942-112.942-112.942Z" fill-rule="evenodd"/>
                                                    </svg></div>
                                            @elseif (strtoupper($plan->name) == "BUSINESS")
                                                <div class="question-icon" onclick="showModal(2)"><svg xmlns="http://www.w3.org/2000/svg" fill="#000000" width="20px" height="20px" viewBox="0 0 1920 1920">
                                                        <path d="M960 1807.059c-467.125 0-847.059-379.934-847.059-847.059 0-467.125 379.934-847.059 847.059-847.059 467.125 0 847.059 379.934 847.059 847.059 0 467.125-379.934 847.059-847.059 847.059M960 0C430.645 0 0 430.645 0 960s430.645 960 960 960 960-430.645 960-960S1489.355 0 960 0m.056 1355.181 56.471.113h-56.47v-.113ZM752.64 409.65c83.69-64.715 191.661-86.4 296.696-59.294 114.862 29.703 208.264 123.106 237.968 237.967 23.378 90.466 10.729 183.303-35.464 261.459-45.515 77.026-121.186 133.948-207.586 156.084-13.779 3.502-27.783 14.796-27.783 31.85v91.708H903.529v-91.708c0-66.07 46.306-124.123 112.716-141.29 57.6-14.682 107.971-52.63 138.353-104.018 30.833-52.292 39.19-114.749 23.378-175.85-19.651-75.67-81.204-137.223-156.875-156.875-70.927-18.184-143.548-3.953-199.341 39.303-55.68 43.144-87.642 108.311-87.642 178.673H621.176c0-105.6 47.888-203.294 131.464-268.01Zm207.416 832.704c-62.343 0-112.94 50.71-112.94 112.941 0 62.23 50.597 112.941 112.94 112.941 62.231 0 112.942-50.71 112.942-112.94 0-62.231-50.71-112.942-112.942-112.942Z" fill-rule="evenodd"/>
                                                    </svg></div>
                                            @else
                                                <div class="question-icon" onclick="showModal(1)"><svg xmlns="http://www.w3.org/2000/svg" fill="#000000" width="20px" height="20px" viewBox="0 0 1920 1920">
                                                        <path d="M960 1807.059c-467.125 0-847.059-379.934-847.059-847.059 0-467.125 379.934-847.059 847.059-847.059 467.125 0 847.059 379.934 847.059 847.059 0 467.125-379.934 847.059-847.059 847.059M960 0C430.645 0 0 430.645 0 960s430.645 960 960 960 960-430.645 960-960S1489.355 0 960 0m.056 1355.181 56.471.113h-56.47v-.113ZM752.64 409.65c83.69-64.715 191.661-86.4 296.696-59.294 114.862 29.703 208.264 123.106 237.968 237.967 23.378 90.466 10.729 183.303-35.464 261.459-45.515 77.026-121.186 133.948-207.586 156.084-13.779 3.502-27.783 14.796-27.783 31.85v91.708H903.529v-91.708c0-66.07 46.306-124.123 112.716-141.29 57.6-14.682 107.971-52.63 138.353-104.018 30.833-52.292 39.19-114.749 23.378-175.85-19.651-75.67-81.204-137.223-156.875-156.875-70.927-18.184-143.548-3.953-199.341 39.303-55.68 43.144-87.642 108.311-87.642 178.673H621.176c0-105.6 47.888-203.294 131.464-268.01Zm207.416 832.704c-62.343 0-112.94 50.71-112.94 112.941 0 62.23 50.597 112.941 112.94 112.941 62.231 0 112.942-50.71 112.942-112.94 0-62.231-50.71-112.942-112.942-112.942Z" fill-rule="evenodd"/>
                                                    </svg></div>
                                            @endif
                                            <a class="pricing-sign__up animated-button"
                                               href="{{ route('site.signUpSellerView',['plan' => $plan->id]) }}">{{ __('Sign Up') }}</a>
                                        </div>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                        <div id="modal1" class="modal" onclick="closeModal(1)">
                            <div class="modal-content">
                                <div class="modal-header">INDIVIDUAL</div>
                                <div class="modal-text">
                                    <p>This account is ideal for startups and artisan craftsmen.</p>
                                    <p>Try it if you are new to the industry or if selling on Cool orca is your part-time job.</p>
                                    <p><b>You can:</b> Register as an individual seller, no business entity required;</p>
                                    <p>Sell most goods, including hand-made merchandise;</p>
                                    <p>Sell up to €10000 worth of goods per fiscal year. After that you need to go to a new level - Professional or Enterprise</p>
                                    <p><b>You can’t:</b>Sell any restricted goods (please see the list of restricted goods <a href="https://www.coolorca.com/prohibited%20goods%20policy/policies" style="text-decoration:underline">here</a>);</p>
                                </div>
                            </div>
                        </div>

                        <div id="modal2" class="modal" onclick="closeModal(2)">
                            <div class="modal-content">
                                <div class="modal-header">BUSINESS</div>
                                <div class="modal-text">
                                    <p>This account is designed for large-scale sellers. Choose it if you have regular sales and want to save time and running costs.</p>
                                    <p><b>You must:</b> Register as a business company;</p>
                                    <p>Sell must goods, including goods restricted for distribution and requiring additional documentation (please see the list of restricted goods <a href="https://www.coolorca.com/prohibited%20goods%20policy/policies" style="text-decoration:underline">here</a>);</p>
                                    <p>Generate unlimited revenue during a fiscal year;</p>
                                    <p>Use our integrated fee and delivery calculator.</p>
                                    <p><b>You can’t:</b> Participate in sales days and access advanced user tools.</p>
                                </div>
                            </div>
                        </div>

                        <div id="modal3" class="modal" onclick="closeModal(3)">
                            <div class="modal-content">
                                <div class="modal-header">PROFESSIONAL</div>
                                <div class="modal-text">
                                    <p>This account is designed for established businesses. Choose it if you have a reliable supply chain and regular sales.</p>
                                    <p><b>You must:</b> Register as a business company;</p>
                                    <p><b>You can</b> Sell all goods, including goods restricted for distribution and requiring additional documentation (please see the list of restricted goods <a href="https://www.coolorca.com/prohibited%20goods%20policy/policies" style="text-decoration:underline">here</a>);</p>
                                    <p>Generate unlimited revenue during a fiscal year;</p>
                                    <p>Use our integrated fee and delivery calculator and all advanced tools;</p>
                                    <p>Establish two partner users for this account and have two separate logins for the account;</p>
                                    <p>This account can be sold in future. If you wish to end your cooperation with Cool orca, you can sell this account after a year of use, if your account is in good standing with Cool orca and under express written consent of Cool orca. Cool orca will transfer the account to the new owner and register the change of the name and legal entity of the owner, after all the outstanding moneys have been paid and all the recent transactions have been legally confirmed.List your goods on the Cool orca landing page in the Top section;</p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center fw-bold">Plans not found</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="page" id="page4">
            <div class="mt-8">

                @if(!empty($topics) && count($topics) > 0)
                    <div class="head-container">
                        <div class="text-center">
                            <h2 class="page-title">{{ __('FAQ') }}</h2>
                        </div>
                    </div>

                    <div class="bg-gray-11">
                        <div class="md:mx-5 xl:mx-32 2xl:mx-64 3xl:mx-92 mx-auto">
                            <div>
                                <p class="dm-bold text-center font-bold text-gray-12 lg:text-lg text-15 uppercase">{{ __('frequestly asked
                    questions') }}</p>
                                <div class="primary-bg-color h-1.5 lg:w-275p w-225p mx-auto -mt-3">
                                </div>
                                <p class="lg:mt-21p mt-18p dm-bold font-bold text-gray-12 text-center uppercase lg:text-26 text-lg">{{ __('Common
                    questions about multivendor') }}
                                </p>
                            </div>
                            <div>
                                @foreach($topics as $topic)
                                    @if(count($topic->faq) <> 0)
                                        <div class="mt-12 gap-30p">
                                            <div class="mx-5 lg:mx-0">
                                                <div class="bg-white w-full border border-gray-2"
                                                     x-data="{ selected: 1 }">
                                                    <h3 class="lg:mt-21p mt-18p dm-bold font-bold text-gray-12 text-center uppercase lg:text-26 text-lg">{{$topic->title}}</h3>
                                                    <ul class="shadow-box">
                                                        @foreach($topic->faq as $f)
                                                            <li class="border border-b">
                                                                <div class="pb-3">
                                                                    <p class="accordion__title w-full cursor-pointer lg:px-5 px-15p text-black font-bold dm-sans  lg:text-lg uppercase text-15">{{$f->title}}</p>
                                                                    <div
                                                                        class="px-5 py-0 accordion__des robot-medium font-medium text-justify lg:text-sm text-13 text-gray-10">
                                                                        <div class="border-t border-black mb-1 items-center text-center"></div>
                                                                        <p class="text-black" style="font-size: 20px">
                                                                            {{$f->description}}
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            <div class="lg:mt-60p mt-9 lg:pb-20 pb-11 flex flex-col items-center text-center">
                                <p class="text-gray-12 lg:text-23 text-lg xs:px-16 x:p-8 lg:px-0 dm-sans font-medium">{{ __('Still have more
                    questions? Feel free to contact us.')}}
                                </p>
                                <a class="flex relative lg:mt-30p md:mt-15p mt-30p text-base w-180 h-46p justify-center sign-in-btn animated-button seller__link"
                                   href="#">{{ __('Contact Us')}}
                                    <svg
                                        class="{{ languageDirection() == 'ltr' ? 'ml-1.5' : 'mr-1.5' }} relative neg-transition-scale"
                                        xmlns="http://www.w3.org/2000/svg" width="13" height="8" viewBox="0 0 13 8" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                              d="M8.92948 0L7.75346 1.20177L9.66016 3.15022H1.68894C1.22968 3.15022 0.857371 3.53068 0.857371 4C0.857371 4.46932 1.22968 4.84978 1.68894 4.84978H9.66016L7.75346 6.79823L8.92948 8L12.8438 4L8.92948 0Z"
                                              fill="rgb(243, 112, 18)"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>

@endsection
@section('js')
    <script src="{{ asset('/dist/js/custom/site/be-seller.js') }}"></script>
    <script>
        `use strict`
        function showModal(modalId) {
            const modal = document.getElementById(`modal${modalId}`);
            modal.style.display = "block";
        }

        // Функція для закриття модального вікна
        function closeModal(modalId) {
            const modal = document.getElementById(`modal${modalId}`);
            modal.style.display = "none";
        }

        showPage(3)
        function showPage(pageNumber) {
            const liElements = document.querySelectorAll('.container-tab ul li');
            liElements.forEach(li => li.classList.remove('active'));


            const clickedLi = document.querySelector(`#button${pageNumber}`).parentElement;
            clickedLi.classList.add('active');

            let pages = document.getElementsByClassName("page");
            for (let i = 0; i < pages.length; i++) {
                pages[i].classList.remove("active");
            }

            let selectedPage = document.getElementById("page" + pageNumber);
            selectedPage.classList.add("active");

            let buttonName = '';
            switch (pageNumber) {
                case 1:
                    buttonName = 'Benefits';
                    break;
                case 2:
                    buttonName = 'How It Works';
                    break;
                case 3:
                    buttonName = 'Pricing';
                    break;
                case 4:
                    buttonName = 'FAQ';
                    break;
                default:
                    break;
            }
            window.history.pushState({}, '', '?' + buttonName);
        }
    </script>

@endsection



