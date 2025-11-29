@extends('../site/layouts.app')

@section('page_title', __('Orders'))
@section('css')
    <link rel="stylesheet" href="{{ asset('css/order_button_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/order_card.min.css') }}">
@endsection

@section('content')
    <div class="dark:bg-red-1 h-full xl:px-74p px-5 pt-30p xl:pt-14">
        <div>
            <div class="flex items-center">
                <span class="lg:mt-0 mt-1 {{ languageDirection() == 'ltr' ? 'mr-4' : 'ml-4' }}">
                    <svg class="h-30p w-10 xl:w-53p xl:h-11 neg-transition-scale" xmlns="http://www.w3.org/2000/svg"
                         width="53" height="44" viewBox="0 0 53 44" fill="none">
                        <rect x="36.1779" y="27.377" width="16.6222" height="16.6222" rx="2" fill="#F37012"/>
                        <rect width="32.2667" height="32.2667" rx="2" fill="#F37012"/>
                    </svg>
                </span>
                <h1 class="dark:text-gray-2 dm-sans font-medium lg:pt-0 text-2xl xl:text-4xl text-gray-12 mb-1 dark:text-gray-2">
                    {{ __('Your Orders') }}
                </h1>
            </div>
            <p class="dark:text-gray-2 lg:mt-1.5 roboto-medium select-auto font-medium text-base xl:text-xl mt-4 text-20 text-gray-10 leading-6">{{ __('Take a look at all the orders you made, their status and much more..') }}</p>
        </div>

        <button class="highlight-on-hover" onclick="showPage(1)">{{ __('All') }}</button>
        <button class="highlight-on-hover" onclick="showPage(2)">{{ __('Unpaid') }}</button>
        <button class="highlight-on-hover" onclick="showPage(3)">{{ __('Processing') }}</button>
        <button class="highlight-on-hover" onclick="showPage(4)">{{ __('Shipped') }}</button>
        <button class="highlight-on-hover" onclick="showPage(5)">{{ __('Cancelled') }}</button>
        <button class="highlight-on-hover" onclick="showPage(6)">{{ __('Completed') }}</button>
        <div class="page" id="page1">
                <div class="lg:mt-20 mt-12">
                    @include('site.layouts.includes.orders.order_filter')
                    @include('site.layouts.includes.orders.order_product')
                </div>
        </div>

        <div class="page" id="page2">
            <div class="lg:mt-20 mt-12">
                @include('site.layouts.includes.orders.order_filter')
                @include('site.layouts.includes.orders.unpaid_order')
            </div>
        </div>

        <div class="page" id="page3">
            <div class="lg:mt-20 mt-12">
                @include('site.layouts.includes.orders.order_filter')
                @include('site.layouts.includes.orders.processing_order')
            </div>
        </div>

        <div class="page" id="page4">
            <div class="lg:mt-20 mt-12">
                @include('site.layouts.includes.orders.order_filter')
                @include('site.layouts.includes.orders.shipped_order')
            </div>
        </div>

        <div class="page" id="page5">
            <div class="lg:mt-20 mt-12">
                @include('site.layouts.includes.orders.order_filter')
                @include('site.layouts.includes.orders.cancelled_order')
            </div>
        </div>
        <div class="page" id="page6">
            <div class="lg:mt-20 mt-12">
                @include('site.layouts.includes.orders.order_filter')
                @include('site.layouts.includes.orders.completed_order')
            </div>
        </div>
        @endsection
        @section('js')
            <script src="{{ asset('js/site-order.js') }}"></script>
            <script>
                function showPage(pageNumber) {
                    var pages = document.getElementsByClassName("page");
                    for (var i = 0; i < pages.length; i++) {
                        pages[i].classList.remove("active");
                    }

                    var selectedPage = document.getElementById("page" + pageNumber);
                    selectedPage.classList.add("active");
                }

                showPage(1);
            </script>
@endsection
