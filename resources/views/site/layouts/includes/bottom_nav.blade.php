<section>
    @php
        /** @var Modules\CMS\Entities\Component $component */
        //dd($component->sidebox_show, $component->sidebox_show_in_slider, $component->sidebox);
        // TODO: а есть ли вообще свойства $component->sidebox_show, $component->sidebox_show_in_slider и $component->sidebox ?

        /** @var array $header */
        //$fixedMenu = isset($slides) && $slides->count() && !empty($header['bottom']['category_expand']);
        //$fixedMenu = !empty($header['bottom']['category_expand']);
        $category_text_color = $header['bottom_category']['text_color'];
        $category_bg_color = $header['bottom_category']['bg_color'];
        //dd($category_bg_color);
    @endphp
    {{--
        @if ((!empty($header['bottom']['show_page_menu'])) ||
            (!empty($header['bottom']['show_download_app']))
            <div style="border-bottom: 1px solid {{ $header['bottom']['border_bottom'] }}" class="w-full mt-16 absolute">
            </div>
        @endif
    --}}

    {{--    <style>--}}
    {{--        .skeleton-anim {--}}
    {{--            background: linear-gradient(90deg, #d9d9d9 25%, #faf0f0 50%, #d9d9d9 75%);--}}
    {{--            background-size: 200% 100%;--}}
    {{--            animation: skeleton 3s linear infinite alternate-reverse;--}}
    {{--        }--}}
    {{--        @keyframes skeleton {--}}
    {{--            0% {--}}
    {{--                background-position: 100% 0;--}}
    {{--            }--}}
    {{--            100% {--}}
    {{--                background-position: 0 0;--}}
    {{--            }--}}
    {{--        }--}}
    {{--        --}}
    {{--    </style>--}}

    <style>
        .fixed_category_element{
            color:white;
            width:275px;
            bottom:0;
            z-index: 1000000;
        }
        .dropdown-hover-li{
            transition: all .3s ease;
        }
        .dropdown-hover-li:hover{
            border: 1px solid {{$header['main']['cart_color']}};
        }
        .dropdown-hover-li-text:hover{
            color: {{$header['main']['cart_color']}};
        }
        .dropdown-hover-li-button{
            transition: all .3s ease;
        }
        .dropdown-hover-li-button:hover{
            transform: scale(102%);
        }
    </style>

    <header id="bottom_header" class="header p-1"
        style="background: {{ $header['bottom']['bg_color'] ?? '' }}; border-top: 1px solid {{ $header['bottom']['border_top'] ?? '' }}; max-height: 50px">
        <div class="flex justify-center p-1 -my-2">
            @php
                $menus = Modules\MenuBuilder\Http\Models\MenuItems::menus(4);
            @endphp
            <div class="{{ empty($header['bottom']['show_category']) ? 'w-full' : 'md:ml-5 lg:ml-0 ml-0 md:w-3/4 w-full header-margin-right' }}">
                <div class="flex justify-between mx-4 md:mx-0">
                    @if (!empty($header['bottom']['show_page_menu']))
                        <div id="nav-wrap"
                             class="p-1 sm:p-0 flex align-center w-full md:w-5/6 {{ is_display_geolocation() ? 'lg:w-49%' : 'lg:w-72%' }} nav-wrap {{ languageDirection() == 'ltr' ? 'mr-0 md:mr-5' : 'ml-0 md:ml-5' }}">
                            <ul style="align-items:center; display:flex;" class="header-menu-nav flex align-center justify-center text-white md:text-black mx-1 md:mx-1 custom-border custom-dividers">
                                @foreach ($menus as $key => $menu)
                                    @php
                                        $url = $menu->url(empty($menu->params) ? 'page' : '');
                                        $url = str_contains($url, url('/')) || str_contains($url, 'http') ? $url : url('/' . $url);
                                        $activeUrl = $url;
                                        if (strpos($activeUrl, '?')) {
                                            $activeUrl = explode('?', $activeUrl)[0];
                                        }
                                    @endphp
                                    <li class="first-dropdown-li">
                                        <a href="{{ $url }}" style="color: {{ $header['bottom']['text_color'] }}; display:flex; gap:0.3rem"
                                           class="dm-sans text-base custom-bottom-border {{ $menu->class ?? '' }} {{ str_replace('/#', '', $activeUrl) == url()->current() ? 'active-border-bottom' : ' ' }}">
                                            {{ __(ucwords($menu->label)) }}
                                        </a>
                                        <ul class="dm-sans text-sm hidden md:block bg-white first-dropdown menu dropdown-enable box-shadow-dropdown">
                                            @foreach ($menu->child as $submenu)
                                                @php
                                                    $childUrl = $submenu->url(empty($submenu->params) ? 'page' : '');
                                                    $childUrl = str_contains($childUrl, url('/')) || str_contains($childUrl, 'http') ? $childUrl : url('/' . $childUrl);
                                                @endphp
                                                <li class="whitespace-normal border-b break-all">
                                                    <button class="outline-none focus:outline-none w-full {{ languageDirection() == 'ltr' ? 'text-left' : 'text-right' }}">
                                                        <div class="primary-bg-hover {{ str_replace('/#', '', $childUrl) == url()->current() ? 'primary-bg-color text-white' : ' ' }}">
                                                            <a href="{{ $childUrl }}">
                                                                <div class="flex menuss-hover px-1 py-1">
                                                                    <span class="text-sm cursor-pointer">
                                                                        {{ __(ucwords($submenu->label)) }}
                                                                    </span>
                                                                    @if ($submenu->child->count())
                                                                        <span>
                                                                            <svg class="{{ languageDirection() == 'ltr' ? '' : 'neg-transition-scale' }}" xmlns="http://www.w3.org/2000/svg" width="5" height="9" viewBox="0 0 5 9" fill="none">
                                                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0.870679 3.60997e-07L-3.93887e-07 0.948839L3.25864 4.5L2.27018e-07 8.05116L0.87068 9L5 4.5L0.870679 3.60997e-07Z" fill="currentColor"/>
                                                                            </svg>
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            </a>
                                                        </div>
                                                    </button>
                                                    <ul class="dm-sans text-sm font-medium hidden md:block child-dropdown box-shadow-dropdown">
                                                        @foreach ($submenu->child as $subChildMenu)
                                                            @php
                                                                $subChildUrl = $subChildMenu->url(empty($subChildMenu->params) ? 'page' : '');
                                                                $subChildUrl = str_contains($subChildUrl, url('/')) || str_contains($subChildUrl, 'http') ? $subChildUrl : url('/' . $subChildUrl);
                                                            @endphp
                                                            <li class="whitespace-normal bg-white border-b break-all">
                                                                <button class="outline-none focus:outline-none first-dropdown-menu w-full {{ languageDirection() == 'ltr' ? 'text-left' : 'text-right' }}">
                                                                    <div class="primary-bg-hover">
                                                                        <a href="{{ $subChildUrl }}">
                                                                            <div class="flex menuss-hover px-1 py-1">
                                                                                <span class="text-sm cursor-pointer">
                                                                                    {{ $subChildMenu->label }}
                                                                                </span>
                                                                                <span>
                                                                                    <svg class="{{ languageDirection() == 'ltr' ? '' : 'neg-transition-scale' }}"
                                                                                        xmlns="http://www.w3.org/2000/svg"
                                                                                        width="5" height="9"
                                                                                        viewBox="0 0 5 9" fill="none">
                                                                                        <path fill-rule="evenodd"
                                                                                              clip-rule="evenodd"
                                                                                              d="M0.870679 3.60997e-07L-3.93887e-07 0.948839L3.25864 4.5L2.27018e-07 8.05116L0.87068 9L5 4.5L0.870679 3.60997e-07Z"
                                                                                              fill="currentColor"/>
                                                                                    </svg>
                                                                                </span>
                                                                            </div>
                                                                        </a>
                                                                    </div>
                                                                </button>
                                                                <ul class="dm-sans text-sm font-medium hidden md:block child-dropdown box-shadow-dropdown">
                                                                    <li class="whitespace-normal bg-white border-b break-all">
                                                                        <button class="outline-none focus:outline-none first-dropdown-menu w-full {{ languageDirection() == 'ltr' ? 'text-left' : 'text-right' }}">
                                                                            <div class="primary-bg-hover">
                                                                                <a href="javaScript:void(0);">
                                                                                    <div class="flex menuss-hover px-1 py-1">
                                                                                        <span class="text-sm cursor-pointer">
                                                                                            {{ __('Food') }}
                                                                                        </span>
                                                                                    </div>
                                                                                </a>
                                                                            </div>
                                                                        </button>
                                                                    </li>
                                                                </ul>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{--       START DOWN LOAD APP                          --}}
                    @if (!empty($header['bottom']['show_download_app']))
                        <div class="hidden md:flex mt-2">
                            <div class="flex justify-end items-center">
                                <div class="flex {{ isset($header['bottom']) && count(array_filter($header['bottom'])) == 1 ? 'ml-6' : 'justify-end' }}">
                                    @php
                                        $textColor = $header['bottom']['text_color'];
                                    @endphp
                                    <div>
                                        <div class="relative inline-block {{ languageDirection() == 'ltr' ? 'text-left' : 'text-right' }}">
                                            <div style="background: {{ $header['bottom']['bg_color'] }}; color: {{ $header['bottom']['text_color'] }} ;"
                                                class="inline-flex justify-center items-center w-full bg-white text-13 font-medium text-gray-700 cursor-pointer test-click {{--height-63px--}}">
                                                <svg class="{{ languageDirection() == 'ltr' ? 'mr-2' : 'ml-2' }}"
                                                     width="14" height="20" viewBox="0 0 14 20"
                                                     fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="path-1-outside-1_513_1062" maskUnits="userSpaceOnUse" x="2" y="0" width="10" height="6" fill="black">
                                                        <rect fill="white" x="2" width="10" height="6"/>
                                                        <path d="M8.33333 3H5.66667C5.51167 3 5.43417 3 5.37059 2.98296C5.19804 2.93673 5.06327 2.80196 5.01704 2.62941C5 2.56583 5 2.48833 5 2.33333C5 2.25584 5 2.21709 5.00852 2.1853C5.03164 2.09902 5.09902 2.03164 5.1853 2.00852C5.21709 2 5.25584 2 5.33333 2H8.66667C8.74416 2 8.78291 2 8.8147 2.00852C8.90098 2.03164 8.96836 2.09902 8.99148 2.1853C9 2.21709 9 2.25584 9 2.33333C9 2.48833 9 2.56583 8.98296 2.62941C8.93673 2.80196 8.80196 2.93673 8.62941 2.98296C8.56583 3 8.48833 3 8.33333 3Z"/>
                                                    </mask>
                                                    <path
                                                        d="M5.01704 2.62941L3.08519 3.14705L3.08519 3.14705L5.01704 2.62941ZM5.37059 2.98296L4.85295 4.91481H4.85295L5.37059 2.98296ZM8.98296 2.62941L7.05111 2.11177L7.05111 2.11177L8.98296 2.62941ZM8.62941 2.98296L9.14705 4.91481L9.14705 4.91481L8.62941 2.98296ZM8.99148 2.1853L10.9233 1.66766L10.9233 1.66766L8.99148 2.1853ZM8.8147 2.00852L8.29706 3.94037L8.29707 3.94037L8.8147 2.00852ZM5.00852 2.1853L6.94037 2.70293L5.00852 2.1853ZM5.1853 2.00852L5.70293 3.94037L5.1853 2.00852ZM5.66667 5H8.33333V1H5.66667V5ZM8.66667 0H5.33333V4H8.66667V0ZM3 2.33333C3 2.35957 2.98282 2.76502 3.08519 3.14705L6.94889 2.11177C6.99348 2.2782 6.99913 2.40436 7.00005 2.42453C7.00059 2.43631 7.00036 2.43764 7.00019 2.41833C7.00002 2.39894 7 2.37464 7 2.33333H3ZM5.66667 1C5.62536 1 5.60106 0.999984 5.58167 0.999812C5.56236 0.999641 5.56369 0.99941 5.57547 0.999947C5.59564 1.00087 5.7218 1.00652 5.88823 1.05111L4.85295 4.91481C5.23498 5.01718 5.64043 5 5.66667 5V1ZM3.08519 3.14705C3.31635 4.00978 3.99022 4.68365 4.85295 4.91481L5.88823 1.05111C6.40587 1.18981 6.81019 1.59413 6.94889 2.11177L3.08519 3.14705ZM7 2.33333C7 2.37464 6.99998 2.39894 6.99981 2.41833C6.99964 2.43764 6.99941 2.43631 6.99995 2.42453C7.00087 2.40436 7.00652 2.2782 7.05111 2.11177L10.9148 3.14705C11.0172 2.76502 11 2.35957 11 2.33333H7ZM8.33333 5C8.35957 5 8.76502 5.01718 9.14705 4.91481L8.11177 1.05111C8.2782 1.00652 8.40436 1.00087 8.42453 0.999947C8.43631 0.99941 8.43764 0.999641 8.41833 0.999812C8.39894 0.999984 8.37464 1 8.33333 1V5ZM7.05111 2.11177C7.18981 1.59413 7.59413 1.18981 8.11177 1.05111L9.14705 4.91481C10.0098 4.68365 10.6836 4.00978 10.9148 3.14705L7.05111 2.11177ZM11 2.33333C11 2.31271 11.0005 2.23053 10.9969 2.15106C10.9927 2.06084 10.9807 1.88178 10.9233 1.66766L7.05963 2.70293C7.01077 2.5206 7.003 2.37681 7.00101 2.33329C6.99994 2.30984 6.99991 2.29541 6.99995 2.29969C6.99998 2.30405 7 2.3114 7 2.33333H11ZM8.66667 4C8.6886 4 8.69595 4.00002 8.70031 4.00005C8.70459 4.00009 8.69016 4.00006 8.66671 3.99899C8.62318 3.997 8.47939 3.98923 8.29706 3.94037L9.33235 0.0766677C9.11822 0.0192933 8.93916 0.00725603 8.84894 0.0031414C8.76947 -0.000483036 8.68729 0 8.66667 0V4ZM10.9233 1.66766C10.7153 0.8912 10.1088 0.284717 9.33234 0.0766666L8.29707 3.94037C7.69316 3.77855 7.22145 3.30684 7.05963 2.70293L10.9233 1.66766ZM7 2.33333C7 2.3114 7.00002 2.30405 7.00005 2.29969C7.00009 2.29541 7.00006 2.30984 6.99899 2.33329C6.997 2.37682 6.98923 2.5206 6.94037 2.70293L3.07667 1.66766C3.01929 1.88178 3.00726 2.06084 3.00314 2.15106C2.99952 2.23053 3 2.31271 3 2.33333H7ZM5.33333 0C5.31271 0 5.23053 -0.000483036 5.15106 0.0031414C5.06084 0.00725603 4.88178 0.0192934 4.66766 0.076667L5.70293 3.94037C5.5206 3.98923 5.37682 3.997 5.33329 3.99899C5.30984 4.00006 5.29541 4.00009 5.29969 4.00005C5.30405 4.00002 5.3114 4 5.33333 4V0ZM6.94037 2.70293C6.77855 3.30684 6.30684 3.77855 5.70293 3.94037L4.66766 0.076667C3.8912 0.284718 3.28472 0.8912 3.07667 1.66766L6.94037 2.70293Z"
                                                        fill="{{ $textColor }}" mask="url(#path-1-outside-1_513_1062)"/>
                                                    <rect x="1" y="1" width="12" height="18" rx="2" stroke="{{ $textColor }}" stroke-width="2"/>
                                                    <circle cx="7" cy="16" r="1" fill="{{ $textColor }}"/>
                                                </svg>
                                                <p class="text-sm 2xl:text-base dm-sans w-auto whitespace-nowrap">
                                                    {{ __('Cool Orca App') }}
                                                </p>
                                                <svg class="{{ languageDirection() == 'ltr' ? 'ml-2.5' : 'mr-2.5' }}"
                                                     width="9" height="5" viewBox="0 0 9 5"
                                                     fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                          d="M9 0.870679L8.05116 -4.35362e-07L4.5 3.25864L0.948838 -1.2491e-07L-1.80498e-07 0.870679L4.5 5L9 0.870679Z"
                                                          fill="{{ $textColor }}"/>
                                                </svg>
                                            </div>
                                            @if ($header['bottom']['show_google_play'] || $header['bottom']['show_app_store'])
                                                <div class="hidden origin-top-right absolute w-36 border rounded-t-none rounded bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50 test-drop {{ languageDirection() == 'ltr' ? 'right-0' : 'left-0' }}">
                                                    <div>
                                                        @if ($header['bottom']['show_google_play'])
                                                            <a href="{{ $header['bottom']['google_play_link'] ?? '#' }}"
                                                               class="flex p-15p text-base font-medium text-gray-10 roboto-medium hover:bg-gray-100 hover:text-gray-900"
                                                               role="menuitem">
                                                                @if ($downloadGooglePlay->objectFile)
                                                                    <img src="{{ $downloadGooglePlay->fileUrl() }}"
                                                                         alt="{{ __('Image') }}">
                                                                @else
                                                                    {{ __('Google Play') }}
                                                                @endif
                                                            </a>
                                                        @endif
                                                        @if ($header['bottom']['show_app_store'])
                                                            <a href="{{ $header['bottom']['app_store_link'] ?? '#' }}"
                                                               class="flex p-15p text-base font-medium text-gray-10 roboto-medium hover:bg-gray-100 hover:text-gray-900"
                                                               role="menuitem">
                                                                @if ($downloadAppStore->objectFile)
                                                                    <img src="{{ $downloadAppStore->fileUrl() }}"
                                                                         alt="{{ __('Image') }}">
                                                                @else
                                                                    {{ __('IOS') }}
                                                                @endif
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    {{--       END DOWN LOAD APP                            --}}
                </div>
            </div>
        </div>
    </header>

    @if (!empty($header['bottom']['show_category']))
        <div id="overlay-teg">
            <div style="visibility: collapse; height:75%; backdrop-filter: blur(10px);" class="wrapper rounded-md">
                <button id="closeOverlay" class="close-button" style="display:none;">&times;</button>

                <div id="category-wrapper" class="category-wrapper">
                    <div class="categories"></div>
                </div>

                <div id="subcategory-wrapper" class="subcategory-wrapper" style="min-width: calc(95vw - 294px);">
                    <div id="spinner" style="display: none;">
                        <i class="fa-solid fa-spinner"></i>
                    </div>
                    <div class="subcategories w-auto grid gap-3 grid-cols-1 md:grid-cols-2 lg:grid-cols-3"></div>
                </div>
                {{--        <div id="image_wrapper">--}}
                {{--        </div>--}}
            </div>
        </div>

        @include('scripts.custom-category2')
    @endif

    <div class="main-body-section flex">
        <div class="products-wrapper hidden lg:block md:w-1/5"></div>
        <div class="bg-green-800 slider-wrapper flex-grow md:w-3/5 lg:w-3/5"></div>
        <div class="bg-yellow-500 promos-wrapper hidden lg:block md:w-1/5 flex flex-col justify-end relative">
            @if (isset($component->sidebox_show) && $component->sidebox_show_in_slider == 1)
                @php
                    $sidebox = is_array($component->sidebox) ? miniCollection($component->sidebox) : miniCollection([]);
                @endphp
                <div class="absolute bottom-0 h-1/2 mt-auto col-span-1 flex justify-between items-center bg-gray-12 {{ $component->rounded == 1 ? 'rounded-md' : '' }} p-15p">
                    <div class="w-2/3 ml-5p">
                        <p class="text-2xl primary-text-color font-bold dm-bold">{!! $sidebox->title !!}</p>
                        <p class="text-white text-sm mt-1 leading-normal roboto-medium {{ languageDirection() == 'ltr' ? 'pr-8' : 'pl-8' }}">{!! $sidebox->description !!}</p>
                    </div>
                    @if ($sidebox->sidetext || $sidebox->image)
                        <div class="w-1/3 px-1 h-full border-2 primary-text-color flex justify-center items-center text-base font-medium border-dashed border-white rounded">
                            @if ($sidebox->image)
                                <img src="{{ pathToUrl($sidebox->image) }}" alt="{{ $sidebox->title }}" loading="lazy">
                            @else
                                <p class="text-center dm-bold capitalize">{!! $sidebox->sidetext !!}</p>
                            @endif
                        </div>
                    @endif
                </div>
                @php
                    unset($sidebox);
                @endphp
            @endif
        </div>
    </div>

    {{--        SKELETON--}}
    {{--        <div class="standard-section md:mt-0 mt-5 flex" id="homepage_block">--}}
    {{--            <div--}}
    {{--                class="@if($header['bottom']['category_expand'] == 1) md:w-3/4 @endif w-full -mt-2 {{ languageDirection() == 'ltr' ? 'ml-auto' : 'mr-auto' }}">--}}
    {{--                <div--}}
    {{--                    class="slideshow-container md:mt-6 {{ languageDirection() == 'ltr' ? 'md:mr-5 mr-0 ml-0 lg:mr-0' : 'md:ml-5 ml-0 mr-0 lg:ml-0' }}">--}}
    {{--                    <div class="swiper mySwiper custom-swiper">--}}
    {{--                        <div class="swiper-wrapper">--}}
    {{--                            @php--}}
    {{--                                $buttonDirection = ['left' => 'justify-start', 'right' => 'justify-end', 'center' => 'justify-center'];--}}
    {{--                            @endphp--}}
    {{--                            <a class="md:flex hidden">--}}
    {{--                            <span class="prev swiper-button-prev items-center justify-center">--}}
    {{--                                <svg class="neg-transition-scale" width="9" height="11" viewBox="0 0 9 13"--}}
    {{--                                     fill="currentColor" xmlns="http://www.w3.org/2000/svg">--}}
    {{--                                    <path fill-rule="evenodd" clip-rule="evenodd"--}}
    {{--                                          d="M7.32668 0.337159L8.66402 1.65614L3.65882 6.59262L8.66402 11.5291L7.32667 12.8481L0.98413 6.59262L7.32668 0.337159Z"--}}
    {{--                                          fill="currentColor">--}}
    {{--                                    </path>--}}
    {{--                                </svg>--}}
    {{--                            </span>--}}
    {{--                            </a>--}}
    {{--                            <a class="md:flex hidden">--}}
    {{--                            <span class="next swiper-button-next items-center justify-center">--}}
    {{--                                <svg class="neg-transition-scale" width="9" height="11" viewBox="0 0 9 13"--}}
    {{--                                     fill="currentColor" xmlns="http://www.w3.org/2000/svg">--}}
    {{--                                    <path fill-rule="evenodd" clip-rule="evenodd"--}}
    {{--                                          d="M2.3231 0.337159L0.985761 1.65614L5.99096 6.59262L0.985762 11.5291L2.32311 12.8481L8.66565 6.59262L2.3231 0.337159Z"--}}
    {{--                                          fill="currentColor">--}}

    {{--                                    </path>--}}
    {{--                                </svg>--}}
    {{--                            </span>--}}
    {{--                            </a>--}}
    {{--                        </div>--}}
    {{--                    </div>--}}
    {{--                    <div--}}
    {{--                        class="skeleton-sliders relative p-4 w-full h-full bg-white rounded-lg overflow-hidden shadow hover:shadow-md flex">--}}
    {{--                        <div class="skeleton-anim w-full bg-gray-200 rounded flex items-center justify-center animate-pulse">--}}
    {{--                            <video muted="muted" loop="loop" autoplay="autoplay" width="100" height="100"--}}
    {{--                                   class="w-40 opacity-25 grayscale">--}}
    {{--                                <source src="{{asset('images/coolorca_load.webm')}}" type="video/webm">--}}
    {{--                            </video>--}}
    {{--                        </div>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--      END  SKELETON--}}
</section>

{{--<script>--}}
{{--    if(window.location.pathname !== '/'){--}}
{{--        $('#homepage_block').remove();--}}
{{--    }--}}
{{--    $(document).ready(function () {--}}
{{--        function load_sliders(slides) {--}}
{{--            console.log(slides);--}}
{{--            slides['sliders'].forEach(function(slide, index) {--}}
{{--                if(slide.title_text === null){--}}
{{--                    slide.title_text = '';--}}
{{--                }--}}
{{--                if(slide.sub_title_text === null){--}}
{{--                    slide.sub_title_text = '';--}}
{{--                }--}}
{{--                if(slide.description_title_text === null){--}}
{{--                    slide.description_title_text = '';--}}
{{--                }--}}
{{--                if(slide.description_text === null){--}}
{{--                    slide.description_text = '';--}}
{{--                }--}}
{{--                if(slide.button_text === null){--}}
{{--                    slide.button_text = '';--}}
{{--                }--}}
{{--                var slideHtml = `--}}
{{--                    <div class="swiper-slide">--}}
{{--                        <div class="relative z-0 flex align-items-center">--}}
{{--                            <div class="costume-title w-full px-11" id="slide-`+ index +`">--}}
{{--                                <div class="text-`+ slide.title_direction +`">--}}
{{--                                                    <p class="sliders-animation inline-block anim text-x-title dm-regular animated small-title"--}}
{{--                                                                       data-animation="`+slide.title_animation + `"--}}
{{--                                                                       style="animation-delay: `+slide.title_delay + `s; color: `+slide.title_font_color + `; font-size: `+slide.title_font_size + `px">--}}
{{--                                                                       `+slide.title_text+`--}}
{{--                                                                    </p>--}}
{{--                                </div>--}}
{{--                                                <div class="text-`+slide.sub_title_direction+`">--}}
{{--                                                                    <p class="sliders-animation inline-block anim text-y-title dm-bold animated bold-title"--}}
{{--                                                                       data-animation="`+slide.sub_title_animation+`"--}}
{{--                                                                       style="animation-delay: `+slide.sub_title_delay+`s; color: `+slide.sub_title_font_color+`; font-size: `+slide.sub_title_font_size +`px">--}}
{{--                                                                        `+slide.sub_title_text+`--}}
{{--                                                                    </p>--}}
{{--                                                                </div>--}}
{{--                                                                <div class="text-`+slide.description_title_direction+`">--}}
{{--  <p class="sliders-animation inline-block anim text-z-title dm-regular mt-3 animated bottom-title"--}}
{{--    data-animation="` + slide.description_title_animation + `"--}}
{{--    style="--}}
{{--      animation-delay: ` + slide.description_title_delay + `s;--}}
{{--      color: ` + slide.description_title_font_color + `;--}}
{{--      font-size: ` + slide.description_title_font_size + `px;--}}
{{--    "--}}
{{--  >--}}
{{--    ` + slide.description_title_text + `--}}
{{--  </p>--}}
{{--</div>--}}
{{--                            </div>--}}
{{--<img class="hero-slide-img md:rounded-lg object-fill w-full" src="`+slide.image+`" alt="bunner image">--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                `;--}}
{{--                let swipe_wrapper = $('.swiper-wrapper');--}}
{{--                swipe_wrapper.append(slideHtml);--}}
{{--                swipe_wrapper.removeClass('hidden');--}}
{{--                let pagination = `<div class="swiper-pagination"></div>`;--}}
{{--                swipe_wrapper.append(pagination);--}}
{{--                if (slide.button_title !== "" && slide.button_title !== null){--}}
{{--                    var buttonPosition = slide.button_position.toLowerCase();--}}
{{--                    var buttonDirection = buttonPosition === 'left' ? 'justify-start' :--}}
{{--                    buttonPosition === 'right' ? 'justify-end' :--}}
{{--                        buttonPosition === 'center' ? 'justify-center' : '';--}}
{{--                    var targetAttribute = (slide.is_open_in_new_window === 'Yes') ? 'target="_blank"' : '';--}}
{{--                    let html = `--}}
{{--                                                    <div--}}
{{--                                                        class="flex `+buttonDirection+`">--}}
{{--                                                        <a style="animation-delay: `+slide.button_delay+`s;"--}}
{{--                                                           href="`+slide.button_link +`"--}}
{{--                                                           `+targetAttribute+`--}}
{{--                    class="sliders-animation animated anim"--}}
{{--                    data-animation="`+slide.button_animation+`">--}}
{{--                                                            <p class="process-goto shop-btn cursor-pointer relative flex justify-center text-gray-12 rounded-sm md:text-base text-xss items-center md:py-2 py-1.5 w-max md:px-8 px-5 dm-sans mt-2 border md:border-none border-gray-12"--}}
{{--                                                               style="color: `+slide.button_font_color+`; background: `+slide.button_bg_color+`dd; --hover-bg-color:`+slide.button_bg_color+`; --hover-color:`+slide.button_font_color+`">--}}
{{--                                                                `+slide.button_title+`--}}
{{--                    <svg--}}
{{--                        class="relative md:w-2.5 md:h-2 w-2 h-6p {{ languageDirection() == 'ltr' ? 'ml-5p' : 'mr-2.5 neg-transition-scale' }}"--}}
{{--                                                                    width="10" height="7" viewBox="0 0 10 7"--}}
{{--                                                                    fill="currentColor"--}}
{{--                                                                    xmlns="http://www.w3.org/2000/svg">--}}
{{--                                                                    <path fill-rule="evenodd" clip-rule="evenodd"--}}
{{--                                                                          d="M6.7344 0L5.75327 1.05155L7.34399 2.75644H0.69376C0.310607 2.75644 0 3.08934 0 3.5C0 3.91066 0.310607 4.24356 0.69376 4.24356H7.34399L5.75327 5.94845L6.7344 7L10 3.5L6.7344 0Z"--}}
{{--                                                                          fill="currentColor"></path>--}}
{{--                                                                </svg>--}}
{{--                                                            </p>--}}
{{--                                                        </a>--}}
{{--                                                    </div>--}}
{{--                    `;--}}
{{--                        $('#slide-'+index).append(html);--}}
{{--                }--}}
{{--            })--}}
{{--        }--}}
{{--        console.log(window.location.pathname)--}}
{{--        if (window.location.pathname === '/'){--}}
{{--            $.ajax({--}}
{{--                url: '{{ route('sliders.index') }}',--}}
{{--                type: 'GET',--}}
{{--                dataType: 'json', // Ожидаем JSON в ответе--}}
{{--                success: function (response) {--}}
{{--                    // Замена скелетона на полученный контент--}}
{{--                    $('.skeleton-sliders').addClass('hidden');--}}
{{--                    load_sliders(response);--}}
{{--                },--}}
{{--                error: function () {--}}
{{--                    // Обработка ошибок, если не удалось выполнить запрос--}}
{{--                    console.error('Ошибка при загрузке данных');--}}
{{--                }--}}
{{--            });--}}
{{--        }--}}
{{--    });--}}
{{--</script>--}}

@include('site.layouts.includes.categories')
