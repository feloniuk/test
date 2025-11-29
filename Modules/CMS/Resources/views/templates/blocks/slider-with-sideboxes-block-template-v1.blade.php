@php
    //    $slides = \Modules\CMS\Service\Homepage::getSlider($component->slider);
        $slides = \Modules\CMS\Http\Models\Slide::index()['sliders'];
    //    dd($component->full);

    // $products = $homeService->getProducts('popularProducts', 3);
@endphp
@php
    $left_bottom_sidebox = is_array($component->left_bottom_sidebox) ? miniCollection($component->left_bottom_sidebox) : miniCollection([]);
    $right_top_sidebox = is_array($component->right_top_sidebox) ? miniCollection($component->right_top_sidebox) : miniCollection([]);
    $right_bottom_sidebox = is_array($component->right_bottom_sidebox) ? miniCollection($component->right_bottom_sidebox) : miniCollection([]);

@endphp
@include('site.layouts.includes.css.slider_css')

<div class="slider-section">
    {{-- <div class="h-full">
        @foreach($products as $item)
        <div style="background-image: url('{{ urlSlashReplace($item->getFeaturedImage('medium')) }}');
                    background-repeat: no-repeat;
                    background-color: red;
                    background-size: cover;
                    background-position: center center;   width: 20px; height:50%;" class="flex justify-center items-center rounded-md">
        </div>
        @endforeach
    </div> --}}
    <div class="swiper custom-style {{ $component->rounded == 1 ? 'rounded' : '' }} {{$component->full == 1 ? 'w-full' : ''}}">
        <!-- Additional required wrapper -->
        <div class="swiper-wrapper w-full h-full">
            <!-- Slides -->
            @if (isset($slides) && count($slides))
                @foreach ($slides as $slide)
                    @php
                        extract($slide);
//                    dd($button_link);
                    @endphp
                    <div class="swiper-slide image-wrapper relative w-full h-64 overflow-hidden ">
                        <img
                            alt="{{ __('Image') }}"
                            class="absolute inset-0 w-full h-full object-cover {{ $component->rounded == 1 ? 'rounded' : '' }}"
                            src="{{ $image }}"
                            loading="lazy"
                        >
                        <div class="slider-content-box">
                            @if($title_text)
                                <h3
                                    style="color: {{ $title_font_color ?? '' }};font-size: {{$title_font_size ?? '26px'}}"
                                    class="slider-title-text ">
                                    {{ __($title_text) ?? '' }}
                                </h3>
                            @endif
                            @if($sub_title_text)
                                <p
                                    style="color: {{$sub_title_font_color ?? ''}};font-size: {{$sub_title_font_size ?? '40px'}}; font"
                                    class="sub_title_text "
                                >
                                    {{__($sub_title_text) ?? ''}}
                                </p>
                            @endif
                            @if($description_title_text)
                                <p
                                    style="font-size: 26px;"
                                    class=""
                                >{!! __($description_title_text) ?? '' !!}
                                </p>
                            @endif
                            @if($button_title)
                                <a
                                    class="{{ $component->rounded == 1 ? 'rounded' : '' }}"
                                    style="background-color: {{ $button_bg_color }}; color: {{ $button_font_color }}"
                                    target="{{ $is_open_in_new_window == 'Yes' ? '_blank' : '' }}"
                                    href="{{ url($button_link ?? '') }}">
                                    <button
                                        class="{{ $component->rounded == 1 ? 'rounded' : '' }}"
                                    >
                                        {{__($button_title)}}
                                    </button>
                                </a>
                            @endif

                        </div>
                        <div class="swiper-lazy-preloader"></div>
                    </div>
                @endforeach
            @endif
        </div>
        {{-- <div class="swiper-pagination {{ $component->rounded == 1 ? 'rounded' : '' }}"></div> --}}
    </div>

    @if($component->full != 1)

        <div class="promos-wrapper sm:block hidden {{ $component->rounded == 1 ? 'rounded' : '' }}">
            <div class="right_top_sidebox  lg:h-3/5 overflow-hidden {{ $component->rounded == 1 ? 'rounded' : '' }}">
                @if(isset($component->right_top_sidebox))
                    <div
                        class="w-full wavy-background right_top_background {{ $component->rounded == 1 ? 'rounded-md' : '' }}">
                        <svg
                            class="h-auto w-full waves-svg absolute top-0 start-0 end-0 bottom-0"
                            xmlns="http://www.w3.org/2000/svg" viewBox="{{ languageDirection() == 'ltr' ? '100' : '-100' }} 50 1440 620">
                            <path fill="#cc3300" fill-opacity="0.6"
                                  d="M0,32L40,69.3C80,107,160,181,240,213.3C320,245,400,235,480,218.7C560,203,640,181,720,165.3C800,149,880,139,960,165.3C1040,192,1120,256,1200,266.7C1280,277,1360,235,1400,213.3L1440,192L1440,0L1400,0C1360,0,1280,0,1200,0C1120,0,1040,0,960,0C880,0,800,0,720,0C640,0,560,0,480,0C400,0,320,0,240,0C160,0,80,0,40,0L0,0Z"></path>
                            <path fill="#F37012" fill-opacity="0.6"
                                  d="M0,288L40,256C80,224,160,160,240,133.3C320,107,400,117,480,138.7C560,160,640,192,720,197.3C800,203,880,181,960,144C1040,107,1120,53,1200,53.3C1280,53,1360,107,1400,133.3L1440,160L1440,0L1400,0C1360,0,1280,0,1200,0C1120,0,1040,0,960,0C880,0,800,0,720,0C640,0,560,0,480,0C400,0,320,0,240,0C160,0,80,0,40,0L0,0Z"></path>
                            <path fill="#f9cb9c" fill-opacity="0.4"
                                  d="M0,224L40,240C80,256,160,288,240,277.3C320,267,400,213,480,160C560,107,640,53,720,74.7C800,96,880,192,960,208C1040,224,1120,160,1200,160C1280,160,1360,224,1400,256L1440,288L1440,0L1400,0C1360,0,1280,0,1200,0C1120,0,1040,0,960,0C880,0,800,0,720,0C640,0,560,0,480,0C400,0,320,0,240,0C160,0,80,0,40,0L0,0Z"></path>
                        </svg>

                        <div class="inner-wrapper relative">
                            <h1
                                style="color: {{ $right_top_sidebox->title_text_color ?? "" }}"
                                class="right-top-title text-xl font-bold dm-bold">{!! __($right_top_sidebox->title) !!}
                            </h1>
                            <a href="{{ url($right_top_sidebox->name_route) }}">
                                <button
                                    type="button"
                                    class="animated-button register_button text-white font-medium rounded text-sm px-5 py-2.5 text-center inline-flex items-center bg-yellow-1"
                                >
                                    {{ __($right_top_sidebox->sidetext) }}
                                </button>
                            </a>
                            {{-- <p
                                style="color: {{ $right_top_sidebox->description_text_color ?? "" }}"
                                class="right-top-description text-sm mt-1 pr-2 leading-normal roboto-medium"
                            >
                                {!! $right_top_sidebox->description !!}
                            </p> --}}
                        </div>
                    </div>
                    @php
                        unset($right_top_sidebox);
                    @endphp
                @endif
            </div>
            <div class="col-span-1 flex justify-between items-center bg-gray-12 right_bottom_sidebox p-15p {{ $component->rounded == 1 ? 'rounded' : '' }}">
                @if(isset($component->right_bottom_sidebox))
                    <div class="w-2/3 ml-5p ">
                        <p class="text-2xl primary-text-color font-bold dm-bold">{!! __($right_bottom_sidebox->title) !!}</p>
                        <p class="text-white text-sm mt-1 ml-2 pr-2 leading-normal roboto-medium">{!! __($right_bottom_sidebox->description) !!}</p>
                    </div>
                    @if ($right_bottom_sidebox->sidetext || $right_bottom_sidebox->image)
                        <div class="image-wrapper w-1/3 px-1 h-full border-2 primary-text-color flex justify-center items-center text-base font-medium border-dashed border-white rounded aspect-[4/3]">
                            @if ($right_bottom_sidebox->image)
                                <img
                                    style="min-height: 100px"
                                    class="iconbox-image-icons neg-transition-scale"
                                    src="{{ pathToUrl($right_bottom_sidebox->image) }}" alt="{{ $right_bottom_sidebox->title }}" loading="lazy">
                            @else
                                <p class="text-center dm-bold capitalize">{!! __($right_bottom_sidebox->sidetext) !!}</p>
                            @endif
                        </div>
                    @endif
                @endif

                {{--                @if(isset($component->right_bottom_sidebox))--}}
                {{--                    <div class="right_bottom_sidebox_text">--}}
                {{--                        <p--}}
                {{--                            class="lg:mt-2 primary-text-color font-bold dm-bold right_bottom_sidebox_text-title "--}}
                {{--                        >--}}
                {{--                            {!! $right_bottom_sidebox->title !!}--}}
                {{--                        </p>--}}
                {{--                        <p--}}
                {{--                            class="lg:mt-2 text-white text-sm mt-1 leading-normal roboto-medium right_bottom_sidebox_text-description"--}}
                {{--                        >--}}
                {{--                            {!! $right_bottom_sidebox->description !!}--}}
                {{--                        </p>--}}
                {{--                    </div>--}}
                {{--                    <a class="right_bottom_sidebox_link mr-1"--}}
                {{--                       href="{{ url($right_bottom_sidebox->url) }}">--}}
                {{--                        @if ($right_bottom_sidebox->sidetext || $right_bottom_sidebox->image)--}}
                {{--                            <div--}}
                {{--                                class="right_bottom_sidebox_link_image-wrapper {{ $component->rounded == 1 ? 'rounded-md' : '' }}">--}}

                {{--                                @if ($right_bottom_sidebox->image)--}}
                {{--                                    <img--}}
                {{--                                        class="p-2 w-full h-auto border-2 primary-text-color border-dashed border-white rounded right_bottom_sidebox_link_image {{ $component->rounded == 1 ? 'rounded-md' : '' }}"--}}
                {{--                                        src="{{ pathToUrl($right_bottom_sidebox->image) }}"--}}
                {{--                                        alt="{{ $right_bottom_sidebox->title }}"--}}
                {{--                                        loading="lazy">--}}
                {{--                                @else--}}
                {{--                                    <p class="right_bottom_sidebox_side_text">{!! $right_bottom_sidebox->sidetext !!}</p>--}}
                {{--                                @endif--}}
                {{--                            </div>--}}
                {{--                        @endif--}}
                {{--                    </a>--}}
                {{--            </div>--}}
                {{--            @php--}}
                {{--                unset($right_bottom_sidebox);--}}
                {{--            @endphp--}}
                {{--            @endif--}}
            </div>

            @endif
        </div>
</div>

{{--<div class="slider-section flex gap-1 p-1 {{ $component->rounded == 1 ? 'rounded' : '' }}">--}}
{{--    @if(isset($component->show_left_sidebox) && $component->show_left_sidebox == '1')--}}
{{--        <div class="products-wrapper hidden md:block md:w-15 lg:w-1/6 lg:mr-1 relative">--}}
{{--            @if(isset($component->left_top_sidebox))--}}
{{--                @php--}}
{{--                    $left_top_sidebox = is_array($component->left_top_sidebox) ? miniCollection($component->left_top_sidebox) : miniCollection([]);--}}
{{--                @endphp--}}
{{--                <div--}}
{{--                    class="absolute top-0 h-1/2 mt-auto col-span-1 flex justify-between items-center bg-gray-12 {{ $component->rounded == 1 ? 'rounded-md' : '' }} p-15p">--}}
{{--                    <div class="w-2/3 ml-5p">--}}
{{--                        <p--}}
{{--                            class="text-2xl primary-text-color font-bold dm-bold">{!! $left_top_sidebox->title !!}</p>--}}
{{--                        <p--}}
{{--                            class="text-white text-sm mt-1 leading-normal roboto-medium {{ languageDirection() == 'ltr' ? 'pr-8' : 'pl-8' }}">{!! $left_top_sidebox->description !!}</p>--}}
{{--                    </div>--}}
{{--                    @if ($left_top_sidebox->sidetext || $left_top_sidebox->image)--}}
{{--                        <div--}}
{{--                            class="w-1/3 px-1 h-full border-2 primary-text-color flex justify-center items-center text-base font-medium border-dashed border-white rounded">--}}
{{--                            @if ($left_top_sidebox->image)--}}
{{--                                <img src="{{ pathToUrl($left_top_sidebox->image) }}"--}}
{{--                                     alt="{{ $left_top_sidebox->title }}"--}}
{{--                                     loading="lazy">--}}
{{--                            @else--}}
{{--                                <p class="text-center dm-bold capitalize">{!! $left_top_sidebox->sidetext !!}</p>--}}
{{--                            @endif--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--                @php--}}
{{--                    unset($left_top_sidebox);--}}
{{--                @endphp--}}
{{--            @endif--}}
{{--            @if(isset($component->left_bottom_sidebox))--}}

{{--                <div--}}
{{--                    class="absolute bottom-0 h-1/2 mt-auto col-span-1 flex justify-between items-center bg-gray-12 {{ $component->rounded == 1 ? 'rounded-md' : '' }} p-15p">--}}
{{--                    <div class="w-2/3 ml-5p">--}}
{{--                        <p class="text-2xl primary-text-color font-bold dm-bold">{!! $left_bottom_sidebox->title !!}</p>--}}
{{--                        <p class="text-white text-sm mt-1 leading-normal roboto-medium {{ languageDirection() == 'ltr' ? 'pr-8' : 'pl-8' }}">{!! $left_bottom_sidebox->description !!}</p>--}}
{{--                    </div>--}}
{{--                    @if ($left_bottom_sidebox->sidetext || $left_bottom_sidebox->image)--}}
{{--                        <div--}}
{{--                            class="w-1/3 px-1 h-full border-2 primary-text-color flex justify-center items-center text-base font-medium border-dashed border-white rounded">--}}
{{--                            @if ($left_bottom_sidebox->image)--}}
{{--                                <img src="{{ pathToUrl($left_bottom_sidebox->image) }}"--}}
{{--                                     alt="{{ $left_bottom_sidebox->title }}"--}}
{{--                                     loading="lazy">--}}
{{--                            @else--}}
{{--                                <p class="text-center dm-bold capitalize">{!! $left_bottom_sidebox->sidetext !!}</p>--}}
{{--                            @endif--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--                @php--}}
{{--                    unset($left_bottom_sidebox);--}}
{{--                @endphp--}}
{{--            @endif--}}
{{--        </div>--}}
{{--    @endif--}}

{{--    <div class="slider-wrapper  {{ $component->rounded == 1 ? 'rounded' : '' }}">--}}
{{--    <div class="slider-wrapper flex-grow-1 {{ $component->full == '1' ? 'w-full' : 'lg:w-9/12' }}  {{ $component->rounded == 1 ? 'rounded' : '' }}">--}}
{{--        <!-- Slider main container -->--}}
{{--        <div class="swiper  {{ $component->rounded == 1 ? 'rounded-lg' : '' }}">--}}
{{--            <!-- Additional required wrapper -->--}}
{{--            <div class="swiper-wrapper  {{ $component->rounded == 1 ? 'rounded-lg' : '' }}">--}}
{{--                <!-- Slides -->--}}
{{--                @if (isset($slides) && count($slides))--}}
{{--                    @foreach ($slides as $slide)--}}
{{--                        @php--}}
{{--                            extract($slide)--}}
{{--                        @endphp--}}
{{--                        {{ dd($slide->button_title) }}--}}
{{--                        <div class="swiper-slide relative">--}}
{{--                            <img--}}
{{--                                alt="{{ __('Image') }}"--}}
{{--                                class="brightness-50 absolute top-0 left-0 w-full h-full {{ $component->rounded == 1 ? 'rounded-lg' : '' }}"--}}
{{--                                src="{{ $image }}"--}}
{{--                                loading="lazy"--}}
{{--                            >--}}
{{--                            <div class="slider-content-box">--}}
{{--                                <a href="{{ url($button_link) }}">--}}
{{--                                    <button--}}
{{--                                        style="background-color: {{ $button_bg_color }}; color: {{ $button_font_color }}"--}}
{{--                                    >{{$button_title}}</button>--}}
{{--                                </a>--}}
{{--                            </div>--}}
{{--                            <div class="swiper-lazy-preloader"></div>--}}
{{--                            --}}{{-- <span>{!! $slide->title_text !!}</span> --}}
{{--                        </div>--}}
{{--                    @endforeach--}}
{{--                @endif--}}
{{--            </div>--}}
{{--            <!-- If we need pagination -->--}}
{{--            <div class="swiper-pagination"></div>--}}
{{--            <!-- If we need navigation buttons -->--}}
{{--            <div class="pagination-box">--}}
{{--                <div class="swiper-button-custom-prev">--}}
{{--                    <svg class="neg-transition-scale" width="9" height="11" viewBox="0 0 9 13" fill="currentColor" xmlns="http://www.w3.org/2000/svg">--}}
{{--                        <path fill-rule="evenodd" clip-rule="evenodd" d="M7.32668 0.337159L8.66402 1.65614L3.65882 6.59262L8.66402 11.5291L7.32667 12.8481L0.98413 6.59262L7.32668 0.337159Z" fill="currentColor">--}}

{{--                        </path>--}}
{{--                    </svg>--}}
{{--                </div>--}}
{{--                <div class="swiper-button-custom-next ">--}}
{{--                    <svg class="neg-transition-scale" width="9" height="11" viewBox="0 0 9 13" fill="currentColor" xmlns="http://www.w3.org/2000/svg">--}}
{{--                        <path fill-rule="evenodd" clip-rule="evenodd" d="M2.3231 0.337159L0.985761 1.65614L5.99096 6.59262L0.985762 11.5291L2.32311 12.8481L8.66565 6.59262L2.3231 0.337159Z" fill="currentColor">--}}
{{--                        </path>--}}
{{--                    </svg>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <!-- If we need scrollbar -->--}}
{{--            --}}{{--            <div class="swiper-scrollbar"></div>--}}
{{--        </div>--}}
{{--        <div>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    @if((isset($component->show_right_sidebox) && $component->show_right_sidebox == '1') && $component->full != 1)--}}
{{--        <div class="promos-wrapper {{ $component->rounded == 1 ? 'rounded' : '' }}">--}}
{{--        <div class="promos-wrapper hidden lg:flex w-3/12 relative flex-col gap-1 max-h-full {{ $component->rounded == 1 ? 'rounded' : '' }}">--}}
{{--            @if(isset($component->right_top_sidebox))--}}
{{--                <div--}}
{{--                    class="bg-gray-12 right_top_sidebox h-1/2 w-full absolute top-0 overflow-hidden  wavy-background text-center  pt-8 border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 {{ $component->rounded == 1 ? 'rounded-md' : '' }}">--}}
{{--                    <div class="relative inner-wrapper">--}}
{{--                        <svg--}}
{{--                            class="h-auto w-full waves-svg absolute top-0 start-0 end-0"--}}
{{--                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 620">--}}
{{--                            <path fill="#cc3300" fill-opacity="1"--}}
{{--                                  d="M0,32L40,69.3C80,107,160,181,240,213.3C320,245,400,235,480,218.7C560,203,640,181,720,165.3C800,149,880,139,960,165.3C1040,192,1120,256,1200,266.7C1280,277,1360,235,1400,213.3L1440,192L1440,0L1400,0C1360,0,1280,0,1200,0C1120,0,1040,0,960,0C880,0,800,0,720,0C640,0,560,0,480,0C400,0,320,0,240,0C160,0,80,0,40,0L0,0Z"></path>--}}
{{--                            <path fill="#F37012" fill-opacity="1"--}}
{{--                                  d="M0,288L40,256C80,224,160,160,240,133.3C320,107,400,117,480,138.7C560,160,640,192,720,197.3C800,203,880,181,960,144C1040,107,1120,53,1200,53.3C1280,53,1360,107,1400,133.3L1440,160L1440,0L1400,0C1360,0,1280,0,1200,0C1120,0,1040,0,960,0C880,0,800,0,720,0C640,0,560,0,480,0C400,0,320,0,240,0C160,0,80,0,40,0L0,0Z"></path>--}}
{{--                            <path fill="#0ad028" fill-opacity="0.55"--}}
{{--                                  d="M0,224L40,240C80,256,160,288,240,277.3C320,267,400,213,480,160C560,107,640,53,720,74.7C800,96,880,192,960,208C1040,224,1120,160,1200,160C1280,160,1360,224,1400,256L1440,288L1440,0L1400,0C1360,0,1280,0,1200,0C1120,0,1040,0,960,0C880,0,800,0,720,0C640,0,560,0,480,0C400,0,320,0,240,0C160,0,80,0,40,0L0,0Z"></path>--}}
{{--                        </svg>--}}
{{--                        <h5--}}
{{--                            style="color: {{ $right_top_sidebox->title_text_color ?? "black" }}"--}}
{{--                            class=" mb-8 text-2xl font-bold tracking-tight text-gray-900 border-gray-11 dark:text-white">{!! $right_top_sidebox->title !!}</h5>--}}
{{--                        <p--}}
{{--                            style="color: {{ $right_top_sidebox->description_text_color ?? "black" }}"--}}
{{--                            class="text-center mb-3 font-bold text-gray-700 dark:text-gray-400 {{ languageDirection() == 'ltr' ? 'pr-8' : 'pl-8' }}"--}}
{{--                        >--}}
{{--                            {!! $right_top_sidebox->description !!}--}}
{{--                        </p>--}}
{{--                        <a href="{{ url($right_top_sidebox->name_route) }}">--}}
{{--                            <button--}}
{{--                                type="button"--}}
{{--                                class="animated-button register_button text-white font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center bg-yellow-1"--}}
{{--                            >--}}
{{--                                {{ $right_top_sidebox->sidetext }}--}}
{{--                            </button>--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                @php--}}
{{--                    unset($right_top_sidebox);--}}
{{--                @endphp--}}
{{--            @endif--}}
{{--            @if(isset($component->right_bottom_sidebox))--}}
{{--                @php--}}
{{--                    $right_bottom_sidebox = is_array($component->right_bottom_sidebox) ? miniCollection($component->right_bottom_sidebox) : miniCollection([]);--}}
{{--                @endphp--}}
{{--                <div--}}
{{--                    class="right_bottom_sidebox h-1/2 w-full absolute bottom-0 mt-auto col-span-1 flex justify-center bg-gray-12 {{ $component->rounded == 1 ? 'rounded-md' : '' }} p-15p">--}}
{{--                    <div class="w-2/3 ml-5p flex-col align-top">--}}
{{--                        <p--}}
{{--                            class="lg:mt-2 primary-text-color font-bold dm-bold {{ languageDirection() == 'ltr' ? 'pr-8' : 'pl-8' }}"--}}
{{--                        >--}}
{{--                            {!! $right_bottom_sidebox->title !!}--}}
{{--                        </p>--}}
{{--                        <p--}}
{{--                            class="lg:mt-2 text-white text-sm mt-1 leading-normal roboto-medium {{ languageDirection() == 'ltr' ? 'pr-8' : 'pl-8' }}"--}}
{{--                        >--}}
{{--                            {!! $right_bottom_sidebox->description !!}--}}
{{--                        </p>--}}
{{--                    </div>--}}
{{--                    <a--}}
{{--                        class="w-1/3"--}}
{{--                        href="{{ url($right_bottom_sidebox->url) }}">--}}
{{--                        @if ($right_bottom_sidebox->sidetext || $right_bottom_sidebox->image)--}}
{{--                            <div--}}
{{--                                class="overflow-hidde p-1 h-full border-2 primary-text-color flex justify-center items-center text-base font-medium border-dashed border-white {{ $component->rounded == 1 ? 'rounded-md' : '' }}">--}}

{{--                                @if ($right_bottom_sidebox->image)--}}
{{--                                    <img--}}
{{--                                        class="h-full {{ $component->rounded == 1 ? 'rounded-md' : '' }}"--}}
{{--                                        src="{{ pathToUrl($right_bottom_sidebox->image) }}"--}}
{{--                                        alt="{{ $right_bottom_sidebox->title }}"--}}
{{--                                        loading="lazy">--}}
{{--                                @else--}}
{{--                                    <p class="text-center dm-bold capitalize">{!! $right_bottom_sidebox->sidetext !!}</p>--}}
{{--                                @endif--}}
{{--                            </div>--}}
{{--                        @endif--}}
{{--                    </a>--}}
{{--                </div>--}}
{{--                @php--}}
{{--                    unset($right_bottom_sidebox);--}}
{{--                @endphp--}}
{{--            @endif--}}
{{--        </div>--}}
{{--    @endif--}}

{{--</div>--}}
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>

    const wavy_background = document.querySelector('.wavy-background');
    if (wavy_background) {
        document.querySelector('.wavy-background').addEventListener('mousemove', function (e) {
            const offsetX = (window.innerWidth / 2 - e.pageX) / 50;
            const offsetY = (window.innerHeight / 4 - e.pageY) / 50;

            const svgPaths = document.querySelectorAll('.wavy-background svg path');

            svgPaths.forEach((path, index) => {
                const depthFactor = (index + 1) * 2;
                path.style.transform = `translate(${offsetX * depthFactor}px, ${offsetY * depthFactor}px)`;
            });
        });
    }

    const mainSliderSwiper = new Swiper('.swiper', {
        spaceBetween: 30,
        centeredSlides: true,
        effect: 'fade',
        slidesPerView: 1,
        speed: 800,
        direction: 'horizontal',
        loop: true,
        autoplay: {
            delay: 2000,
            disableOnInteraction: false,
        },
        pagination: {
            type: 'bullets',
            el: '.swiper-pagination',
            clickable: true,
            dynamicBullets: true,
        },
        navigation: {
            // nextEl: "swiper-button-next",
            // prevEl: "swiper-button-prev"
        },
    });
</script>
