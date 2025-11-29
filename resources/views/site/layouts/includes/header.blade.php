@php
    $carts = \App\Cart\Cart::cartCollection()->sortKeys();
    $totalPrice = $carts->sum(function ($carts) {
        return $carts['price'] * $carts['quantity'];
    });
    $transform = languageDirection() == 'rtl' ? 'transform: scaleX(1);' : 'transform: scaleX(-1)';
@endphp

<section id="main_header"
     style="background: {{ $header['main']['bg_color'] }}"
     class="sticky top-0 z-40 md:bg-white bg-gray-12 max-h-24 header-section">

    <div class="{{ isset($header['main']) && in_array(1, $header['main']) ? 'py-1' : '' }}">
        <div class="mx-4 language-div-event lg:mx-4 xl:mx-32 2xl:mx-64 3xl:mx-92 flex justify-between">
            <svg id="my-svg" width="20" height="15" viewBox="0 0 20 15" fill="none" xmlns="http://www.w3.org/2000/svg"
                 class="self-center mr-5 my-svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M0 1.25C0 0.559644 0.559644 0 1.25 0H18.75C19.4404 0 20 0.559644 20 1.25C20 1.94036 19.4404 2.5 18.75 2.5H1.25C0.559644 2.5 0 1.94036 0 1.25Z"
                      fill="{{ $header['bottom_category']['text_color'] }}"/>
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M0 7.5C0 6.80964 0.559644 6.25 1.25 6.25H18.75C19.4404 6.25 20 6.80964 20 7.5C20 8.19036 19.4404 8.75 18.75 8.75H1.25C0.559644 8.75 0 8.19036 0 7.5Z"
                      fill="{{ $header['bottom_category']['text_color'] }}"/>
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M0 13.75C0 13.0596 0.559644 12.5 1.25 12.5H18.75C19.4404 12.5 20 13.0596 20 13.75C20 14.4404 19.4404 15 18.75 15H1.25C0.559644 15 0 14.4404 0 13.75Z"
                      fill="{{ $header['bottom_category']['text_color'] }}"/>
            </svg>
            @if (!empty($header['main']['show_logo']) && $headerLogo->objectFile)
                <div class="hidden md:block flex-shrink-0 mt-1">
                    <div class="flex">
                        <a href="{{ route('site.index') }}" title="Cool Orca">
                            <img class="w-44 neg-transition-scale" src="https://coolorca.com/uploads/20230821/35b657656a85f363f7d9f96b71047d26.gif" alt="Image" loading="lazy">
                        </a>
                    </div>
                </div>
            @endif
            @if (!empty($header['bottom']['show_category']))
                <div id="btn-category" data-active="false"
                     class="hidden md:block @if (request()->route()->getName() == 'site.index') group group-category home @endif pointer p-1 dm-sans h-11 mt-1">
                    <div id="burger-title"
                        style="color: {{ $header['bottom_category']['text_color'] }}; background: {{ $header['bottom_category']['bg_color'] }}; border-radius: 5px; padding-left: 10px; padding-right: 10px;"
                        class="h-10 flex justify-center items-center">
                        <svg width="20" height="15" viewBox="0 0 20 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M0 1.25C0 0.559644 0.559644 0 1.25 0H18.75C19.4404 0 20 0.559644 20 1.25C20 1.94036 19.4404 2.5 18.75 2.5H1.25C0.559644 2.5 0 1.94036 0 1.25Z"
                                  fill="{{ $header['bottom_category']['text_color'] }}"/>
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M0 7.5C0 6.80964 0.559644 6.25 1.25 6.25H18.75C19.4404 6.25 20 6.80964 20 7.5C20 8.19036 19.4404 8.75 18.75 8.75H1.25C0.559644 8.75 0 8.19036 0 7.5Z"
                                  fill="{{ $header['bottom_category']['text_color'] }}"/>
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M0 13.75C0 13.0596 0.559644 12.5 1.25 12.5H18.75C19.4404 12.5 20 13.0596 20 13.75C20 14.4404 19.4404 15 18.75 15H1.25C0.559644 15 0 14.4404 0 13.75Z"
                                  fill="{{ $header['bottom_category']['text_color'] }}"/>
                        </svg>
                        <span class="text-base md-hide-catalog {{ languageDirection() == 'ltr' ? 'ml-3' : 'mr-3' }}">
                            {{ __('Catalog') }}
                        </span>
                        <span class="absolute {{ languageDirection() == 'ltr' ? 'mr-4 right-0' : 'ml-4 left-0' }}"></span>
                    </div>
                </div>
            @endif
            @if (!empty($header['main']['show_searchbar']))
                <div class="md:w-full w-full search-phone md:mt-2 {{ !empty($header['main']['show_logo']) ? ' ml-3 mr-5' : '3xl:ml-300p lg:ml-60 md:ml-48'}}">
                    <form method="GET" action="{{ route('site.productSearch','') }}">
                        <div class="relative rounded input-width search-placeholder" style="border-radius:5px;">
                            <input style=" border-radius:5px;" type="search" name="keyword" placeholder="{{ __('Search product') }}" value="{{ $searchKeyword ?? null }}" id="itemSearch" class="bg-transparent h-10 w-full text-sm focus:outline-none"/>
                            <button id="search-button-header" aria-label="Search button" style="{{ $transform }}" type="submit" class="absolute {{ languageDirection() == 'ltr' ? 'right-2 ml-3 pr-2 ' : 'left-2 mr-3 pr-2' }} mt-1.5 ml-5 h-6 search-btn">
                                <svg class="h-6 w-6 fill-current ml-3 text-gray-500 {{ languageDirection() == 'ltr' ? '' : 'neg-transition-scale' }}" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path class="search-path" fill-rule="evenodd" clip-rule="evenodd" d="M10 2C13.3137 2 16 4.68629 16 8C16 11.3137 13.3137 14 10 14C6.68629 14 4 11.3137 4 8C4 4.68629 6.68629 2 10 2ZM18 8C18 3.58172 14.4183 0 10 0C5.58172 0 2 3.58172 2 8C2 12.4183 5.58172 16 10 16C14.4183 16 18 12.4183 18 8Z" fill="gray"/>
                                    <path class="search-path" fill-rule="evenodd" clip-rule="evenodd" d="M4.70711 13.2929C4.31658 12.9024 3.68342 12.9024 3.29289 13.2929L0.292893 16.2929C-0.0976315 16.6834 -0.0976315 17.3166 0.292893 17.7071C0.683417 18.0976 1.31658 18.0976 1.70711 17.7071L4.70711 14.7071C5.09763 14.3166 5.09763 13.6834 4.70711 13.2929Z" fill="gray"/>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <!-- Languages !-->
            @php
                $languages = \App\Models\Language::getAll()->where('status', 'Active');
                $currencies = \App\Models\Currency::getBaseCurrencies();
                $langData = Cache::get(config('cache.prefix') . '-user-language-' . optional(Auth::guard('user')->user())->id);
                if (!auth()->user()) {
                    $langData = Cache::get(config('cache.prefix') . '-guest-language-' . request()->server('HTTP_USER_AGENT'));
                }
                if (empty($langData)) {
                    $langData = preference('dflt_lang');
                }
                $currentLocale = app()->getLocale();
            @endphp
            <div class="relative" style="min-width:10rem; width:25rem;" id="dropdown-menu-header">
                <div>
                    <span class="text-xs text-white">{{ __('Ship to') }}</span>
                </div>
                <div class="flex items-top cursor-pointer" id="mainMenu">
                    <img src="" alt="Flag" class="currentLocationFlag w-7 h-4">
                    <p class="text-sm ml-1 text-white uppercase show-address currentLocationParapgraph">&#128472;</p>
                    <span class="text-sm ml-1 text-white">/</span>
                    <span class="text-sm ml-1" style="color: {{ $header['top']['currency_color'] ?? '#000000' }};">{{currency()->symbol}}</span>
                    <span class="text-sm ml-1 text-white">{{currency()->name}}</span>
                    <span class="text-sm ml-1 text-white text-ellipsis">/ {{$languages->where('short_name', $currentLocale)->first()->name}}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="white" class="ml-3 w-4 h-4 cursor-pointer" id="menuArrow">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
                <div id="mainMenuDropdown" style="width:13rem; background-color: rgb(0,0,0,0.7); backdrop-filter: blur(10px);" class="hidden absolute z-40 text-black p-1 top-12 right-15 shadow-lg w-100">
                    <ul class="">
                        <li class="">
                            <span class="ml-1 text-white font-medium">{{ __('Shipping to') }}: </span>
                            <div id="subMenu1" class="dropdown-hover-li relative change-toggle-button-nav p-1.5 border border-gray-300 rounded-lg cursor-pointer text-white w-full flex justify-between gap-2">
                                @if (is_display_geolocation())
                                    <a class="ml-1 flex title-font text-white bg-trans">
                                        <p
                                           id="address-view"
                                           class="change-toggle-button-nav show-address-nav cursor-pointer transition-all text-sm">
                                            <span class="flex cursor-pointer view-country"></span>
                                        </p>
                                    </a>
                                @endif
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="white" class="ml-1 mt-0.5 w-4 h-4 cursor-pointer" id="menuArrow">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                            <div id="subMenu1Dropdown" class="hidden p-1 shadow-lg mt-2">
                                <div class="country-list" id="addressForm">
                                    <div class="text-white search-country relative">
                                        <svg class="absolute right-3 top-3 " xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.11111 1.77778C4.16559 1.77778 1.77778 4.16559 1.77778 7.11111C1.77778 10.0566 4.16559 12.4444 7.11111 12.4444C10.0566 12.4444 12.4444 10.0566 12.4444 7.11111C12.4444 4.16559 10.0566 1.77778 7.11111 1.77778ZM0 7.11111C0 3.18375 3.18375 0 7.11111 0C11.0385 0 14.2222 3.18375 14.2222 7.11111C14.2222 11.0385 11.0385 14.2222 7.11111 14.2222C3.18375 14.2222 0 11.0385 0 7.11111Z" fill="white"></path>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.816 11.8159C12.1631 11.4688 12.726 11.4688 13.0731 11.8159L15.7398 14.4826C16.0869 14.8297 16.0869 15.3925 15.7398 15.7396C15.3926 16.0868 14.8298 16.0868 14.4827 15.7396L11.816 13.073C11.4689 12.7258 11.4689 12.163 11.816 11.8159Z" fill="white"></path>
                                        </svg>
                                        <input type="text" style="background-color: transparent" placeholder="Search" class="h-10 w-full rounded-sm border-white roboto-medium text-sm text-white font-normal search-name-country">
                                    </div>
                                    <ul id="country-nav"
                                        class="max-h-15 md:max-h-full list list-country text-white text-sm list-select font-medium roboto-medium mt-4 delivery-scrollbar overflow-y-scroll h-40 w-50">
                                    </ul>
                                </div>
                            </div>
                        </li>
                        <li class="mt-2">
                            <span class="ml-1 text-white font-medium">Language: </span>
                            <div id="subMenu2" class=" dropdown-hover-li relative p-1 mt-1 border border-gray-300 rounded-lg cursor-pointer text-white w-full flex justify-between gap-2">
                            <div class="flex align-start justify-start">
                                <img src="{{ url('datta-able/fonts/flag/flags/4x3/' . getSVGFlag($languages->where('short_name', $currentLocale)->first()->short_name) . '.svg') }}" alt="Flag" class="language-img mt-0.5 w-6 h-4">
                                <p class="language-p ml-1 text-sm mb-1 text-white {{ languageDirection() == 'ltr' ? 'mr-1.5' : 'ml-1.5' }}">
                                    {{ $languages->where('short_name', $currentLocale)->first()->name }} </p>
                            </div>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="white" class="ml-1 mt-1 w-4 h-4 cursor-pointer" id="menuArrow">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                            <div id="subMenu2Dropdown" class="hidden p-2 shadow-lg mt-2">
                                <div style="max-height: 13rem;" class="overflow-y-auto" id="directionSwitch">
                                    <input type="hidden" name="Showing" value="English">
                                    <ul class="dropdown-menu language-dropdown {{ languageDirection() == 'ltr' ? 'left-0' : '-left-2' }} top-30p">
                                        <div class="gtranslate_wrapper"></div>
                                    </ul>
                                </div>
                            </div>
                        </li>
                        <li class="mt-2">
                            <span class="ml-1 text-white font-medium">Currency: </span>
                            <div id="subMenu3"
                                 class="dropdown-hover-li relative p-1 mt-1 border border-gray-300 rounded-lg cursor-pointer text-white w-full flex justify-between gap-2">
                                <div class="flex align-center justify-center">
                                    <span style="color: {{( $header['top']['currency_color']) ?? '#000000' }};"
                                        class="currency__symbol neg-transition-scale ml-1 mr-1">
                                        {{ currency()->symbol }}
                                    </span>
                                    <p class="currency__label ml-1 mt-0.5 text-sm text-white">
                                        {{currency()->name}}
                                    </p>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="white" class="ml-1 mt-1 w-4 h-4 cursor-pointer" id="menuArrow">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                            <div id="subMenu3Dropdown" class="hidden p-1 shadow-lg mt-2">
                                <div style="max-height: 13rem;" class="overflow-y-auto">
                                    <input type="hidden" name="currency" value="{{currency()->name}}">
                                    <ul class="dropdown-menu language-dropdown {{ languageDirection() == 'ltr' ? 'left-0' : '-left-2' }} top-30p">
                                        @foreach ($currencies as $currency)
                                            <li id="{{ $currency->name }}"
                                                class="currency-item mt-1 mb-1 cursor-pointer white"
                                                data-id="{{ $currency->id }}">
                                                <span id="currency__symbol__{{ $currency->name }}"
                                                      style="color: {{ $header['top']['currency_color'] ?? '#000000' }};"
                                                      class="neg-transition-scale ml-1 mr-1">
                                                    {{ $currency->symbol }}
                                                </span>
                                                <a class="currency-hover text-white text-xs text-left" >
                                                    {{ $currency->name }}
                                                </a>
                                            </li>
                                            <hr>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </li>
                        <li class="mt-2">
                            <button type="button" id="save-country-settings"
                                    class="inline-flex align-center justify-center w-full animated-button register_button text-white font-medium rounded text-sm px-5 py-1.5 text-center items-center bg-yellow-1">
                                {{ __('Save') }}
                            </button>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="{{ languageDirection() == 'ltr' ? 'ml-auto' : 'mr-auto' }}">
                <div class="flex items-end rev {{ !empty($header['main']['show_searchbar']) ? 'justify-end' : 'ml-2' }}">
                    <ul class="flex">
                        @if (!empty($header['main']['show_account']))
                            <li class="absolute right-5 bottom-97p md:relative md:right-0 md:bottom-0 user-interaction__item">
                                @php
                                    if (!auth()->user()) {
                                        $ckname = explode("_", Auth::getRecallerName())[2];
                                        $value = Cookie::get($ckname);
                                        if (!is_null($value)) {
                                            $rememberedUser = explode(".", explode($ckname, decrypt($value))[1]);
                                            if ($rememberedUser[1] == 'user' && Auth::guard('user')->loginUsingId($rememberedUser[0])) {
                                                $ckkey = encrypt($ckname . Auth::user()->id . ".user");
                                                Cookie::queue($ckname, $ckkey, 2592000);
                                            }
                                        }
                                    }
                                @endphp

                                @auth
                                    <!--user dropdown start-->
                                    <div class="relative inline-block">
                                        <div class="flex">
                                            <div class="flex flex-col justify-center items-center">
                                                <button id="userButton" class="-mr-3 flex items-center focus:outline-none ">
                                                    <a title="Account" class="hidden md:block popup-title flex flex-col justify-center items-center rounded-full pink-blue dark:text-gray-2 cursor-pointer">
                                                        <svg width="55" height="55" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <circle class="cls-2" cx="11" cy="9.5" r="2.5" stroke="white"></circle>
                                                            <path class="cls-5" d="M9,14h4a2,2,0,0,1,2,2v1a0,0,0,0,1,0,0H7a0,0,0,0,1,0,0V16A2,2,0,0,1,9,14Z" stroke="white"></path>
                                                            <path class="cls-1" d="M17.35,10.82l-.35.35-.35-.35a1,1,0,0,0-1.42,0,1,1,0,0,0,0,1.41L17,14h0l1.77-1.77a1,1,0,0,0,0-1.41A1,1,0,0,0,17.35,10.82Z" stroke="{{ $header['main']['logged_in_color'] ?? 'currentColor' }}"></path>
                                                        </svg>
                                                    </a>
                                                </button>

                                                <div id="userMenu"
                                                     class="hidden md:block absolute left-1 top-10 w-40 p-2 mt-2 space-y-2 text-gray-600 bg-white border border-gray-100 rounded-md shadow-md dark:border-gray-700 dark:text-gray-300 dark:bg-gray-700 overflow-auto invisible">
                                                    <ul class="list-reset text-gray-600">
                                                        @if (auth()->user()->role()->slug == 'customer' || auth()->user()->role()->slug == 'super-admin')
                                                        <li class="flex">
                                                            <a href="{{ route('site.dashboard') }}" title="Account"
                                                               class="inline-flex items-center w-full px-2 py-1 text-sm transition-colors duration-150 rounded-md hover:bg-gray-100 hover:text-gray-800 dark:hover:bg-gray-800 dark:hover:text-gray-200">
                                                                <svg class="{{ languageDirection() == 'ltr' ? 'mr-3' : 'ml-3' }} neg-transition-scale" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6.63028 16.3732C8.19298 15.4738 10.0797 15 11.9992 15C13.9186 15 15.8054 15.4738 17.368 16.3732C18.9302 17.2722 20.1179 18.5702 20.6683 20.1106C20.8541 20.6307 20.5831 21.203 20.063 21.3888C19.5429 21.5746 18.9707 21.3036 18.7849 20.7835C18.4236 19.7723 17.6027 18.8157 16.3705 18.1066C15.1389 17.3978 13.6018 17 11.9992 17C10.3965 17 8.85948 17.3978 7.62787 18.1066C6.39568 18.8157 5.57473 19.7723 5.21346 20.7835C5.02765 21.3036 4.45541 21.5746 3.93532 21.3888C3.41523 21.203 3.14424 20.6307 3.33005 20.1106C3.88038 18.5702 5.06816 17.2721 6.63028 16.3732Z"
                                                                          fill="{{ $header['main']['logged_in_color'] ?? 'currentColor'}}"/>
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 5C10.3431 5 9 6.34315 9 8C9 9.65685 10.3431 11 12 11C13.6569 11 15 9.65685 15 8C15 6.34315 13.6569 5 12 5ZM7 8C7 5.23858 9.23858 3 12 3C14.7614 3 17 5.23858 17 8C17 10.7614 14.7614 13 12 13C9.23858 13 7 10.7614 7 8Z"
                                                                          fill="{{ $header['main']['logged_in_color'] ?? 'currentColor'}}"/>
                                                                </svg>
                                                                <span>{{__('My Account') }}</span>
                                                            </a>
                                                        </li>
                                                        @endif
                                                        @if (auth()->user()->role()->slug == 'super-admin')
                                                        <li class="flex">
                                                            <a href="{{ route('dashboard') }}" title="Account" target="_blank"
                                                               class="inline-flex items-center w-full px-2 py-1 text-sm transition-colors duration-150 rounded-md hover:bg-gray-100 hover:text-gray-800 dark:hover:bg-gray-800 dark:hover:text-gray-200">
                                                                <svg class="w-4 h-4 {{ languageDirection() == 'ltr' ? 'mr-3' : 'ml-3' }} neg-transition-scale" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M22 2H13V4H18.5858L10.2929 12.2929C9.90237 12.6834 9.90237 13.3166 10.2929 13.7071C10.6834 14.0976 11.3166 14.0976 11.7071 13.7071L20 5.41421V11H22V2Z"
                                                                          fill="{{ $header['main']['admin_panel_color'] ?? 'currentColor' }}"/>
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6.90036 5.04616C7.39907 5.00096 8.04698 5 9 5C9.55228 5 10 4.55229 10 4C10 3.44772 9.55228 3 9 3L8.95396 3C8.05849 2.99998 7.31952 2.99997 6.71983 3.05432C6.09615 3.11085 5.52564 3.23242 5 3.5359C4.39192 3.88697 3.88697 4.39192 3.5359 5C3.23242 5.52564 3.11085 6.09615 3.05432 6.71983C2.99997 7.31953 2.99998 8.05851 3 8.95399V14.0705C2.99996 15.4247 2.99993 16.5413 3.11875 17.4251C3.24349 18.3529 3.51546 19.1723 4.17157 19.8284C4.82768 20.4845 5.64711 20.7565 6.57494 20.8813C7.4587 21.0001 8.57532 21 9.92945 21H15.046C15.9415 21 16.6805 21 17.2802 20.9457C17.9039 20.8892 18.4744 20.7676 19 20.4641C19.6081 20.113 20.113 19.6081 20.4641 19C20.7676 18.4744 20.8891 17.9039 20.9457 17.2802C21 16.6805 21 15.9415 21 15.046L21 15C21 14.4477 20.5523 14 20 14C19.4477 14 19 14.4477 19 15C19 15.953 18.999 16.6009 18.9538 17.0996C18.9099 17.5846 18.8305 17.8295 18.732 18C18.5565 18.304 18.304 18.5565 18 18.7321C17.8295 18.8305 17.5846 18.9099 17.0996 18.9538C16.6009 18.999 15.953 19 15 19H10C8.55752 19 7.57625 18.9979 6.84143 18.8991C6.13538 18.8042 5.80836 18.6368 5.58579 18.4142C5.36321 18.1916 5.19584 17.8646 5.10092 17.1586C5.00212 16.4237 5 15.4425 5 14V9C5 8.04698 5.00096 7.39908 5.04616 6.90036C5.09011 6.41539 5.1695 6.17051 5.26795 6C5.44348 5.69596 5.69596 5.44349 6 5.26795C6.17051 5.16951 6.41539 5.09011 6.90036 5.04616Z" fill="{{ $header['main']['admin_panel_color'] ?? 'currentColor' }}"/>
                                                                </svg>
                                                                <span class="break-all">{{ __('Admin Panel') }}</span>
                                                            </a>
                                                        </li>
                                                        @endif
                                                        @if (auth()->user()->role()->slug == 'super-admin' || (auth()->user()->role()->slug == 'vendor-admin' && optional(auth()->user()->vendors()->first())->status == 'Active'))
                                                        <li class="flex">
                                                            <a href="{{ route('vendor-dashboard') }}" title="Account" target="_blank"
                                                               class="inline-flex items-center w-full px-2 py-1 text-sm transition-colors duration-150 rounded-md hover:bg-gray-100 hover:text-gray-800 dark:hover:bg-gray-800 dark:hover:text-gray-200">
                                                                <svg class="w-4 h-4 {{ languageDirection() == 'ltr' ? 'mr-3' : 'ml-3' }} neg-transition-scale" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M22 2H13V4H18.5858L10.2929 12.2929C9.90237 12.6834 9.90237 13.3166 10.2929 13.7071C10.6834 14.0976 11.3166 14.0976 11.7071 13.7071L20 5.41421V11H22V2Z" fill="{{ $header['main']['vendor_panel_color'] ?? 'currentColor' }}"/>
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6.90036 5.04616C7.39907 5.00096 8.04698 5 9 5C9.55228 5 10 4.55229 10 4C10 3.44772 9.55228 3 9 3L8.95396 3C8.05849 2.99998 7.31952 2.99997 6.71983 3.05432C6.09615 3.11085 5.52564 3.23242 5 3.5359C4.39192 3.88697 3.88697 4.39192 3.5359 5C3.23242 5.52564 3.11085 6.09615 3.05432 6.71983C2.99997 7.31953 2.99998 8.05851 3 8.95399V14.0705C2.99996 15.4247 2.99993 16.5413 3.11875 17.4251C3.24349 18.3529 3.51546 19.1723 4.17157 19.8284C4.82768 20.4845 5.64711 20.7565 6.57494 20.8813C7.4587 21.0001 8.57532 21 9.92945 21H15.046C15.9415 21 16.6805 21 17.2802 20.9457C17.9039 20.8892 18.4744 20.7676 19 20.4641C19.6081 20.113 20.113 19.6081 20.4641 19C20.7676 18.4744 20.8891 17.9039 20.9457 17.2802C21 16.6805 21 15.9415 21 15.046L21 15C21 14.4477 20.5523 14 20 14C19.4477 14 19 14.4477 19 15C19 15.953 18.999 16.6009 18.9538 17.0996C18.9099 17.5846 18.8305 17.8295 18.732 18C18.5565 18.304 18.304 18.5565 18 18.7321C17.8295 18.8305 17.5846 18.9099 17.0996 18.9538C16.6009 18.999 15.953 19 15 19H10C8.55752 19 7.57625 18.9979 6.84143 18.8991C6.13538 18.8042 5.80836 18.6368 5.58579 18.4142C5.36321 18.1916 5.19584 17.8646 5.10092 17.1586C5.00212 16.4237 5 15.4425 5 14V9C5 8.04698 5.00096 7.39908 5.04616 6.90036C5.09011 6.41539 5.1695 6.17051 5.26795 6C5.44348 5.69596 5.69596 5.44349 6 5.26795C6.17051 5.16951 6.41539 5.09011 6.90036 5.04616Z" fill="{{ $header['main']['vendor_panel_color'] ?? 'currentColor' }}"/>
                                                                </svg>
                                                                <span>{{ __('Vendor Panel') }}</span>
                                                            </a>
                                                        </li>
                                                        @endif
                                                        @if ((auth()->user()->role()->slug == 'vendor-admin' && optional(auth()->user()->vendors()->first())->status == 'Inactive' || optional(auth()->user()->vendors()->first())->status == 'Pending'))
                                                        <li class="flex">
                                                            <a href="{{ route('vendor.profile') }}" title="Account" target="_blank"
                                                               class="popup-title inline-flex items-center w-full px-2 py-1 text-sm transition-colors duration-150 rounded-md hover:bg-gray-100 hover:text-gray-800 dark:hover:bg-gray-800 dark:hover:text-gray-200">
                                                                <svg class="w-4 h-4 {{ languageDirection() == 'ltr' ? 'mr-3' : 'ml-3' }} neg-transition-scale" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M22 2H13V4H18.5858L10.2929 12.2929C9.90237 12.6834 9.90237 13.3166 10.2929 13.7071C10.6834 14.0976 11.3166 14.0976 11.7071 13.7071L20 5.41421V11H22V2Z" fill="{{ $header['main']['vendor_panel_color'] ?? 'currentColor' }}"/>
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6.90036 5.04616C7.39907 5.00096 8.04698 5 9 5C9.55228 5 10 4.55229 10 4C10 3.44772 9.55228 3 9 3L8.95396 3C8.05849 2.99998 7.31952 2.99997 6.71983 3.05432C6.09615 3.11085 5.52564 3.23242 5 3.5359C4.39192 3.88697 3.88697 4.39192 3.5359 5C3.23242 5.52564 3.11085 6.09615 3.05432 6.71983C2.99997 7.31953 2.99998 8.05851 3 8.95399V14.0705C2.99996 15.4247 2.99993 16.5413 3.11875 17.4251C3.24349 18.3529 3.51546 19.1723 4.17157 19.8284C4.82768 20.4845 5.64711 20.7565 6.57494 20.8813C7.4587 21.0001 8.57532 21 9.92945 21H15.046C15.9415 21 16.6805 21 17.2802 20.9457C17.9039 20.8892 18.4744 20.7676 19 20.4641C19.6081 20.113 20.113 19.6081 20.4641 19C20.7676 18.4744 20.8891 17.9039 20.9457 17.2802C21 16.6805 21 15.9415 21 15.046L21 15C21 14.4477 20.5523 14 20 14C19.4477 14 19 14.4477 19 15C19 15.953 18.999 16.6009 18.9538 17.0996C18.9099 17.5846 18.8305 17.8295 18.732 18C18.5565 18.304 18.304 18.5565 18 18.7321C17.8295 18.8305 17.5846 18.9099 17.0996 18.9538C16.6009 18.999 15.953 19 15 19H10C8.55752 19 7.57625 18.9979 6.84143 18.8991C6.13538 18.8042 5.80836 18.6368 5.58579 18.4142C5.36321 18.1916 5.19584 17.8646 5.10092 17.1586C5.00212 16.4237 5 15.4425 5 14V9C5 8.04698 5.00096 7.39908 5.04616 6.90036C5.09011 6.41539 5.1695 6.17051 5.26795 6C5.44348 5.69596 5.69596 5.44349 6 5.26795C6.17051 5.16951 6.41539 5.09011 6.90036 5.04616Z" fill="{{ $header['main']['vendor_panel_color'] ?? 'currentColor' }}"/>
                                                                </svg>
                                                                <span>{{ __('Vendor Panel') }}</span>
                                                            </a>
                                                        </li>
                                                        @endif
                                                        <li class="flex">
                                                            <a href="{{ route('site.logout') }}" title="Account"
                                                               class="inline-flex items-center w-full px-2 py-1 text-sm transition-colors bg-transparent duration-150 rounded-md hover:bg-gray-100 hover:text-gray-800 dark:hover:bg-gray-800 dark:hover:text-gray-200">
                                                                <svg class="{{ languageDirection() == 'ltr' ? 'mr-3' : 'ml-3' }} neg-transition-scale" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M16.9498 5.63603C17.3403 5.24551 17.9734 5.24551 18.364 5.63603C19.6226 6.89471 20.4798 8.49835 20.8271 10.2442C21.1743 11.99 20.9961 13.7996 20.3149 15.4441C19.6337 17.0887 18.4802 18.4943 17.0001 19.4832C15.5201 20.4722 13.78 21 12 21C10.22 21 8.47991 20.4722 6.99987 19.4832C5.51983 18.4943 4.36628 17.0887 3.68509 15.4441C3.0039 13.7996 2.82567 11.99 3.17294 10.2442C3.5202 8.49835 4.37737 6.89471 5.63604 5.63603C6.02657 5.24551 6.65973 5.24551 7.05026 5.63603C7.44078 6.02656 7.44078 6.65972 7.05026 7.05025C6.07129 8.02921 5.4046 9.2765 5.13451 10.6344C4.86441 11.9922 5.00303 13.3997 5.53285 14.6788C6.06266 15.9579 6.95987 17.0511 8.11101 17.8203C9.26216 18.5895 10.6155 19 12 19C13.3845 19 14.7379 18.5895 15.889 17.8203C17.0401 17.0511 17.9373 15.9579 18.4672 14.6788C18.997 13.3997 19.1356 11.9922 18.8655 10.6344C18.5954 9.27649 17.9287 8.02921 16.9498 7.05025C16.5592 6.65972 16.5592 6.02656 16.9498 5.63603Z" fill="{{ $header['main']['logout_color'] ?? 'currentColor' }}"/>
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 3C12.5523 3 13 3.44772 13 4L13 8C13 8.55228 12.5523 9 12 9C11.4477 9 11 8.55228 11 8L11 4C11 3.44772 11.4477 3 12 3Z" fill="{{ $header['main']['logout_color'] ?? 'currentColor' }}"/>
                                                                </svg>
                                                                <span>{{ __('Logout') }}</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- user dropdown end -->
                                @else
                                    <!-- unauthenticated -->
                                    <div class="flex-col justify-center items-center cursor-pointer ">
                                        <a title="Account" class="hidden md:block popup-title flex flex-col justify-center items-center rounded-full pink-blue dark:text-gray-2 cursor-pointer" href="{{route('site.signInView')}}">
                                            <svg width="55" height="55" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle class="cls-2" cx="11" cy="9.5" r="2.5" stroke="white"></circle>
                                                <path class="cls-5" d="M9,14h4a2,2,0,0,1,2,2v1a0,0,0,0,1,0,0H7a0,0,0,0,1,0,0V16A2,2,0,0,1,9,14Z" stroke="white"></path>
                                                <path class="cls-1" d="M17.35,10.82l-.35.35-.35-.35a1,1,0,0,0-1.42,0,1,1,0,0,0,0,1.41L17,14h0l1.77-1.77a1,1,0,0,0,0-1.41A1,1,0,0,0,17.35,10.82Z" stroke="{{ $header['main']['login_color'] ?? 'currentColor' }}"></path>
                                            </svg>
                                        </a>
                                    </div>
                                @endauth
                            </li>
                        @endif
                        @if (!empty($header['main']['show_messages']))
                            @auth
                            <li class="hidden md:block ml-5 user-interaction__item">
                                <div class="chat-block relative">
                                    <span class="chat-unread-count ml-5 z-50 absolute top-0 -right-1">{{Modules\Ticket\Http\Models\Message::totalUnreadMessages()}}</span>
                                    <a href="{{ route('chat.user') }}" title="Messages" class="relative py-2 block w-fill ">
                                        <div slot="icon" class="relative flex flex-col justify-center items-center">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M8.04283 5.1757C8.59546 4.75121 9.24946 4.43224 10.0136 4.23441C10.0046 4.15752 10 4.0793 10 4C10 2.89543 10.8955 2 12 2C13.1046 2 14 2.89543 14 4C14 4.0793 13.9954 4.15752 13.9864 4.23441C14.7506 4.43224 15.4046 4.75121 15.9572 5.1757C16.933 5.92519 17.4981 6.93095 17.8325 7.93362C18.1644 8.92891 18.2842 9.96595 18.3426 10.8395C18.3663 11.1941 18.3806 11.5351 18.3932 11.8357L18.4018 12.0385C18.4175 12.3994 18.433 12.6684 18.4596 12.8673C18.6553 14.329 18.8982 15.3543 19.2438 16.1741C19.5816 16.9754 20.0345 17.6202 20.7071 18.2929C20.9931 18.5789 21.0787 19.009 20.9239 19.3827C20.7691 19.7564 20.4045 20 20 20H13.7325C13.9026 20.2942 14 20.6357 14 21C14 22.1046 13.1046 23 12 23C10.8955 23 10 22.1046 10 21C10 20.6357 10.0974 20.2942 10.2676 20H4.00003C3.59557 20 3.23093 19.7564 3.07615 19.3827C2.92137 19.009 3.00692 18.5789 3.29292 18.2929C3.96694 17.6189 4.4186 16.9787 4.75553 16.1809C5.1004 15.3642 5.3434 14.3395 5.54043 12.8673C5.56706 12.6684 5.58255 12.3994 5.59827 12.0385L5.60687 11.8357C5.61945 11.5351 5.63371 11.1941 5.65744 10.8395C5.7159 9.96595 5.83561 8.92891 6.16756 7.93362C6.50196 6.93095 7.06705 5.92519 8.04283 5.1757ZM6.06869 18C6.26568 17.6741 6.44135 17.3298 6.59797 16.959C7.04284 15.9056 7.31562 14.6803 7.52276 13.1327C7.56305 12.8316 7.58113 12.4756 7.59638 12.1255L7.60555 11.9095C7.61808 11.6105 7.63109 11.3002 7.65298 10.973C7.70745 10.159 7.81312 9.32109 8.06482 8.56638C8.31407 7.81905 8.6909 7.19981 9.26113 6.7618C9.82482 6.32883 10.6723 6 12 6C13.3278 6 14.1752 6.32883 14.7389 6.7618C15.3092 7.19981 15.686 7.81905 15.9352 8.56638C16.1869 9.32109 16.2926 10.159 16.3471 10.973C16.369 11.3002 16.382 11.6105 16.3945 11.9095L16.3945 11.9095L16.3945 11.9096L16.4037 12.1255C16.4189 12.4756 16.437 12.8316 16.4773 13.1327C16.6832 14.671 16.956 15.8957 17.4008 16.9509C17.5583 17.3244 17.735 17.6714 17.9334 18H6.06869Z" fill="{{ $header['main']['show_message_color'] ?? 'currentColor' }}">
                                                </path> </g>
                                            </svg>
                                            <p style="color: {{ $header['main']['text_color'] }}" class="text-xs text-xss font-medium roboto-medium text-center mt-2 leading-3">{{ __('Chat') }}</p>
                                        </div>
                                    </a>
                                </div>
                            </li>
                            @endauth
                        @endif
                        @if (!empty($header['main']['show_wishlist']))
                        <li class="ml-2 absolute bottom-97p md:relative md:right-0 md:bottom-0 user-interaction__item">
                            <div class="flex flex-col justify-center items-center">
                                <a href="{{ route('site.wishlist') }}" title="Wishlist"
                                   class="popup-title mt-1 lg:px-0 py-2 block w-fill">
                                    <div slot="icon" class="relative">
                                        @php
                                        $class = \App\Models\User::totalWishlist() != 0 ? 'h-4 w-4' : '';
                                        @endphp
                                        <div class="flex justify-center">
                                            <div class="absolute">
                                                <div id="totalWishlistItem"
                                                    class="absolute text-xss rounded-full roboto-medium {{ $class }} flex items-center justify-center ml-0.5 -mt-1.5 bg-reds-3 text-white">
                                                    {{ \App\Models\User::totalWishlist() != 0 ? \App\Models\User::totalWishlist() : ''}}
                                                </div>
                                            </div>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                 stroke="{{ $header['main']['wishlist_color'] ?? 'currentColor' }}"
                                                 stroke-width="2" style="height:33px; width: 33px;">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                            </svg>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </li>
                        @endif
                        @if (!empty($header['main']['show_cart']))
                            <li class="ml-2.5 absolute bottom-97p md:relative md:right-0 mt-0.5 md:bottom-0 user-interaction__item">
                                <div x-data="setup()" id="testing" class="md:my-2 mt-4">
                                    <div>
                                        <form action="#"></form>
                                        <div class="items-center sm:flex">
                                            <a href="{{route('site.cart')}}" {{-- @click="isSettingsPanelOpen = true" --}} title="Cart" class="popup-title rounded-md">
                                                <div class="flex flex-col justify-center lg:mr-0 items-center">
                                                    <div slot="icon" class="relative">
                                                        <div class="flex justify-center">
                                                            <div>
                                                                <div class="absolute text-xss roboto-medium flex items-center justify-center rounded-full h-4 w-4 {{ languageDirection() == 'ltr' ? 'ml-3' : 'mr-3' }} -mt-1.5 bg-reds-3 text-white {{ $carts->count() == 0 ? 'display-none' : null }}" id="totalCartItem">
                                                                    {{ $carts->count() }}
                                                                </div>
                                                            </div>
                                                            <svg class="cart-icon-svg" version="1.0" xmlns="http://www.w3.org/2000/svg" width="35px" height="35px" viewBox="0 0 200.000000 200.000000" preserveAspectRatio="xMidYMid meet">
                                                                <g transform="translate(0.000000, 200.000000) scale(0.100000,-0.100000)" fill="{{ $header['main']['cart_color'] ?? 'currentColor' }}" stroke="none">
                                                                    <path d="M1186 1951 c-3 -22 -17 -53 -31 -69 -21 -25 -33 -30 -88 -34 -82 -7 -145 -35 -197 -89 -51 -52 -73 -95 -95 -180 -22 -85 -31 -98 -109 -148 -36 -24 -66 -47 -66 -51 0 -4 37 -1 83 6 45 8 87 14 92 14 6 0 35 -31 65 -70 51 -66 75 -86 65 -57 -71 218 -77 263 -45 327 34 66 94 79 118 25 18 -39 15 -49 -26 -102 -57 -71 -65 -88 -47 -103 25 -20 123 22 237 102 13 10 32 1 110 -50 52 -34 101 -62 111 -62 29 0 40 38 35 124 -6 98 -35 163 -100 221 -42 39 -43 40 -39 98 2 49 -1 64 -23 98 -15 21 -30 39 -35 39 -5 0 -11 -18 -15 -39z m85 -320 c24 -25 29 -38 29 -80 0 -60 -13 -71 -47 -40 -48 45 -68 110 -41 137 18 18 26 15 59 -17z"/>
                                                                    <path d="M100 1750 l0 -69 78 -3 77 -3 35 -71 c19 -39 59 -122 89 -185 30 -63 83 -174 118 -248 l63 -133 -39 -77 c-21 -42 -51 -96 -65 -121 -46 -79 -31 -162 37 -214 l34 -26 521 0 522 0 0 70 0 70 -485 0 c-450 0 -486 1 -492 17 -4 11 8 45 34 93 l40 75 346 5 c330 5 347 6 373 26 16 11 37 36 47 55 33 57 227 409 273 491 l42 78 -26 18 c-15 11 -42 26 -61 36 -43 20 -43 20 -103 -94 -25 -47 -58 -107 -74 -135 -15 -27 -62 -113 -105 -190 l-77 -140 -298 0 -299 0 -37 75 c-20 41 -59 123 -87 183 -28 59 -74 155 -102 215 -28 59 -69 144 -90 190 l-38 82 -126 0 -125 0 0 -70z"/>
                                                                    <path d="M1179 1361 c-8 -29 -9 -45 -2 -52 16 -16 58 -1 99 35 l38 33 -45 6 c-25 3 -52 9 -61 12 -13 5 -20 -3 -29 -34z"/>
                                                                    <path d="M1045 1290 c-34 -67 -36 -79 -12 -91 20 -11 21 -11 8 5 -12 14 -12 19 -1 29 10 10 11 9 5 -2 -5 -9 -4 -12 3 -7 6 4 9 13 5 21 -3 9 -1 21 4 28 16 20 23 47 13 47 -5 0 -16 -13 -25 -30z"/>
                                                                    <path d="M1103 1282 c-6 -15 -18 -44 -27 -65 l-17 -38 47 -20 c-25 -11 -47 -19 49 -17 9 10 49 96 52 111 2 10 -5 20 -15 24 -9 3 -23 11 -30 17 -27 20 -48 16 -59 -12z"/>
                                                                    <path d="M1240 1237 c0 -10 -12 -40 -26 -68 -14 -28 -20 -49 -13 -47 19 6 58 103 48 119 -7 11 -9 10 -9 -4z"/>
                                                                    <path d="M515 478 c-63 -34 -87 -77 -86 -151 0 -163 221 -212 297 -65 34 65 7 164 -55 205 -38 25 -120 31 -156 11z"/>
                                                                    <path d="M1341 473 c-124 -65 -101 -258 34 -292 162 -41 269 153 149 270 -29 28 -42 33 -91 36 -42 3 -67 -1 -92 -14z"/>
                                                                </g>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endif
                        @if (!empty($header['main']['show_track']))
                            @php
                                $productCount = \App\Compare\Compare::totalProduct();
                                $class = $productCount == 0 ? '' : 'h-4 w-4';
                            @endphp
                            <li class="hidden md:block ml-2.5 bottom-97p md:relative md:right-0 md:bottom-0 user-interaction__item">
                                <div class="flex flex-col justify-center items-center">
                                    <a href="{{ route('site.compare') }}" title="Compare" class="popup-title mt-1 lg:px-0 py-2 pr-3 block w-fill">
                                        <div slot="icon" class="relative">
                                            <div class="flex justify-center">
                                                <div class="absolute">
                                                    <div class="absolute text-xss rounded-full roboto-medium {{ $class }} flex items-center justify-center ml-0.5 -mt-1.5 bg-reds-3 text-white" id="totalCompareItem">
                                                        {{ $productCount == 0 ? '' : $productCount }}
                                                    </div>
                                                </div>
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="{{ $header['main']['login_color'] ?? 'currentColor'}}" stroke-width="1.5" style="height:33px; width: 33px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v17.25m0 0c-1.472 0-2.882.265-4.185.75M12 20.25c1.472 0 2.882.265 4.185.75M18.75 4.97A48.416 48.416 0 0012 4.5c-2.291 0-4.545.16-6.75.47m13.5 0c1.01.143 2.01.317 3 .52m-3-.52l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.988 5.988 0 01-2.031.352 5.988 5.988 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L18.75 4.971zm-16.5.52c.99-.203 1.99-.377 3-.52m0 0l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.989 5.989 0 01-2.031.352 5.989 5.989 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L5.25 4.971z" />
                                                </svg>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
            <!-- end Languages !-->
        </div>
    </div>
</section>

<style>
    #itemSearch:hover {
        opacity: 0.9;
    }
    #itemSearch:focus {
        color: black;
        background: white;
        border-radius: 3px;
    }
    #main_header {
        transition: all 0.3s ease;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(7.8px);
        -webkit-backdrop-filter: blur(7.8px);
    }
    @media (max-width: 639px) {
        #main_header.sticky {
            position: relative;
        }
    }
    #mainMenuDropdown {
        border-radius: 4px;
        box-shadow: 0 5px 10px -2px rgba(0, 0, 0, .1);
    }
    .currency-hover:hover {
        color: #f37012;
    }
    .show {
        display: block !important;
    }
    @media (min-width: 768px) {
        .text-ellipsis {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 2ch;
        }
    }
    @media (max-width: 768px) {
        .md-hide-catalog {
            display: none;
        }
        .list-country {
            max-height: 7rem;
        }
        .language-dropdown {
            max-height: 7rem;
        }
    }
    .text-ellipsis {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 10ch;
    }
    .currentLocationFlag[src=""] {
        display: none;
    }
    #itemSearch {
        background: {
            {
                $ header ['bottom_category'] ['bg_color']
            }
        };
        color: white;
    }
</style>

<script src={{asset('dist/js/custom/site/lang.js')}}></script>
<script>
    window.gtranslateSettings = {
        "default_language": "en",
        "detect_browser_language": false,
        "url_structure": "sub_directory",
        "wrapper_selector": ".gtranslate_wrapper",
        "native_language_names": "true",
        "alt_flags": {"en": "usa"}
    }
</script>
<script src={{asset('dist/js/custom/site/gtranslate.js')}}></script>
<script>
    function toggleElementsBasedOnScreenWidth() {
        var screenWidth = window.innerWidth;
        let elementToMove = $('#dropdown-menu-header');
        if (screenWidth < 768) {
            $('.search-phone').removeClass('mr-5 ml-3');
            $('.wishlist-icon').removeClass('right-5').css('right', '3.5rem');
            $('.search-name-country').removeClass('w-60').css('width', '11.5rem').attr('placeholder', 'Search');
            $('.list-country').removeClass('w-60').addClass('w-50');
            $('.burger').css('height', '28px');
            $('.cart-icon-svg').css('width', '28px').css('height', '28px');
            $('.wishlist-icon-svg').css('width', '28px').css('height', '28px');
            elementToMove.appendTo('#mobile-select-language').addClass('mt-3 md:hidden block');
        } else {
            let lastElementInContainer = $('.language-div-event').children().last();
            elementToMove.insertBefore(lastElementInContainer).removeClass('mt-3 md:hidden block');
            $('.search-phone').addClass('mr-5 ml-3');
        }
    }

    toggleElementsBasedOnScreenWidth();

    window.addEventListener('resize', toggleElementsBasedOnScreenWidth);

    $('.check-language-menu').on('click', function () {
        if ($('#mainMenuDropdown').hasClass('show')) {
            $('#mainMenuDropdown').removeClass('show');
        }
    });
    $('#mainMenu').on('click', function () {
        $('#mainMenuDropdown').toggleClass('show');
    });
    $('#address-view').on('click', function () {
        $('#subMenu1Dropdown').toggleClass('show');
        $('#subMenu2Dropdown').removeClass('show');
        $('#subMenu3Dropdown').removeClass('show');
    });
    $('#subMenu1').on('click', function () {
        $('#subMenu1Dropdown').toggleClass('show');
        $('#subMenu2Dropdown').removeClass('show');
        $('#subMenu3Dropdown').removeClass('show');
    });
    $('#subMenu2').on('click', function () {
        $('#subMenu1Dropdown').removeClass('show');
        $('#subMenu2Dropdown').toggleClass('show');
        $('#subMenu3Dropdown').removeClass('show');
    });
    $('#subMenu3').on('click', function () {
        $('#subMenu1Dropdown').removeClass('show');
        $('#subMenu2Dropdown').removeClass('show');
        $('#subMenu3Dropdown').toggleClass('show');
    });

    let header = $('#main_header');
    $(window).on('scroll', function() {
        if ($(window).scrollTop() > 100) {
            header.css('background-color', 'rgba(0,0,0, 0.8)');
        } else {
            header.css('background-color', '{{ $header['main']['bg_color'] }}').css('opacity', '1');
        }
    });
</script>
