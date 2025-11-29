@php
    /** @var $component */
    /** @var $homeService */
    /** @var \App\Models\Category[] $categories */

    $cType = $component->category_type;
    $categories = $homeService->categories($cType, [], $component->max, $component->categories);
    $totalCols = $homeService->getColumnCount($component, $component->max);
@endphp
<section class="my-10 md:my-12 flex flex-col justify-center relative"
    style="margin-top:{{ $component->mt }};margin-bottom:{{ $component->mb }}; margin-left: 2.5%; margin-right: 2.5%;">
    @if ($component->title)
        <h2 class="text-center font-bold text-sm md:text-22 text-gray-12 mb-2.5 md:mb-5 uppercase dm-bold">
            {!! $component->title !!}
        </h2>
    @endif

    <div class="swiper-container relative overflow-hidden items-center p-5">
        <div class="swiper-wrapper">
            @foreach ($categories ?? [] as $category)
                <div class="swiper-slide">
                    <a href="{{ route('site.productSearch', ['categories' => $category->slug]) }}">
                        <div class="category duration-200 mb-0 bg-gray-11 bg-opacity-50 rounded-full relative">
                            <div class="flex justify-center items-center h-auto w-full" data-category_id="{{ $category->id }}">
                                <img class="object-cover 2xl:gap-0 md:mx-8 rounded-full"
                                    src="{{ $category->fileUrl() }}" alt="{{ __('Image') }}">
                            </div>
                            <div class="absolute opacity-100 inset-0 z-20 top-0 flex justify-center items-end text-xs md:text-base font-semibold text-gray-12 group-hover:text-orange-5 overflow-hidden">
                                <h4 class="name w-full dm-bold inset-x-0 bottom-0 text-center leading-5 line-clamp-1 group-hover:bg-white bg-opacity-100 py-1" title="{{ __($category->name) }}">
                                    {{ __($category->name) }}
                                </h4>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
        <div class="swiper-button-prev z-20 primary-text-color border hover:border-orange-5 shadow-sm">
            <svg class="neg-transition-scale" width="20" height="20" viewBox="0 0 9 13" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.32668 0.337159L8.66402 1.65614L3.65882 6.59262L8.66402 11.5291L7.32667 12.8481L0.98413 6.59262L7.32668 0.337159Z" fill="currentColor"></path>
            </svg>
        </div>
        <div class="swiper-button-next z-20 primary-text-color border hover:border-orange-5 shadow-sm">
            <svg class="neg-transition-scale" width="20" height="20" viewBox="0 0 9 13" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.3231 0.337159L0.985761 1.65614L5.99096 6.59262L0.985762 11.5291L2.32311 12.8481L8.66565 6.59262L2.3231 0.337159Z" fill="currentColor"></path>
            </svg>
        </div>
    </div>
</section>

<script>
    var swiper = new Swiper('.swiper-container', {
        slidesPerView: 3,
        direction: 'horizontal',
        spaceBetween: 20,
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            1536: {
                slidesPerView: 8,
            },
            1280: {
                slidesPerView: 7,
            },
            1024: {
                slidesPerView: 6,
            },
            768: {
                slidesPerView: 4,
            }
        },
    });
</script>

<style>
    .glass {
        background: rgba(255, 255, 255, 1);
        border-radius: 16px;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(7.6px);
        -webkit-backdrop-filter: blur(7.6px);
        border: 1px solid rgba(255, 255, 255, 0.282);
    }

    .category {
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
    }
    .category:hover .name {
        /* background: rgba(255, 255, 255, 0.7);
        border-radius: 12px;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(7.6px);
        -webkit-backdrop-filter: blur(7.6px);
        border: 1px solid rgba(255, 255, 255, 0.15); */
        transition: all 0.2s ease;
        color: rgba(255, 108, 46);
    }
    .name {
        background: white;
    }
    /* .category:not(:hover) .name {
        background: rgba(255, 255, 255, 1);

        transition: all 0.3s ease;
        color: rgb(12, 12, 12);
    } */
    .category:hover img {
        transition: all 0.2s ease;
        transform: scale(1);
        border: 2px solid rgba(255, 108, 46);
    }

    .category:not(:hover) img {
        transition: all 0.2s ease;
        transform: scale(0.9);
        border: 1px solid rgba(255, 255, 255, 0.7);
}

    .swiper-container .swiper-wrapper .swiper-slide {
        min-height: 70px;
    }

    .swiper-container .swiper-wrapper .swiper-slide img {
        height: auto;
        aspect-ratio: 1/1;
    }
    .swiper-button-next,
    .swiper-button-prev {
        background-color: white;
        position: absolute;
        font-size: 400px;
        margin: 0.25rem;
        padding: 0.25rem;
        z-index: 10;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
    }
 </style>
