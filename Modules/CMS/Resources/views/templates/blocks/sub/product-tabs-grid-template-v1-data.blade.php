@php
    $product_col = $homeService->getColumnCount($component, $component->max);

    $themeOption = \Modules\CMS\Http\Models\ThemeOption::getAll();

    $layout = optional($component->page)->layout;
    if (!$layout) {
        $layout = \Modules\CMS\Entities\Page::firstWhere('default', '1')->layout;
    }
    $isEnableProduct = option($layout . '_template_product', '');
@endphp
{{-- @foreach ($component->disp_categories as $type)
    <div class="c-tab {{ $loop->iteration == 1 ? 'is-active' : '' }} mt-5">
        <div class="c-tab__content">
            <div class="grid grid-cols-2 md:grid-cols-{{ $product_col }}  gap-2">
                @foreach ($homeService->getProducts($type, $component->max) as $item)
                    @include('cms::partials.product')
                @endforeach
            </div>
        </div>
    </div>
@endforeach --}}
<div class="grid md:grid-cols-2 grid-cols-1">
    @foreach ($component->disp_categories as $type)
        <div href="#" class="md:m-4 m-1 border-2 hover:border-orange-5 duration-200 shadow-md hover:shadow-lg rounded-lg p-4">
            <div class="flex flex-row justify-between items-center mb-3">
                <h3 class="flex flex-row font-bold text-base md:text-lg">{{ $homeService->getCategoryTitle($type) }}
                    <svg class="w-6 h-6p" viewBox="-33 0 255 255" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" preserveAspectRatio="xMidYMid" fill="#000000">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                          <defs>
                            <style>
                              .cls-13 { fill: url(#linear-gradient-1); }
                              .cls-14 { fill: #fc9502; }
                              .cls-15 { fill: #fce202; }
                            </style>
                            <linearGradient id="linear-gradient-1" gradientUnits="userSpaceOnUse" x1="94.141" y1="255" x2="94.141" y2="0.188">
                              <stop offset="0" stop-color="#ff4c0d"></stop>
                              <stop offset="1" stop-color="#fc9502"></stop>
                            </linearGradient>
                          </defs>
                          <g id="fire">
                            <path d="M187.899,164.809 C185.803,214.868 144.574,254.812 94.000,254.812 C42.085,254.812 -0.000,211.312 -0.000,160.812 C-0.000,154.062 -0.121,140.572 10.000,117.812 C16.057,104.191 19.856,95.634 22.000,87.812 C23.178,83.513 25.469,76.683 32.000,87.812 C35.851,94.374 36.000,103.812 36.000,103.812 C36.000,103.812 50.328,92.817 60.000,71.812 C74.179,41.019 62.866,22.612 59.000,9.812 C57.662,5.384 56.822,-2.574 66.000,0.812 C75.352,4.263 100.076,21.570 113.000,39.812 C131.445,65.847 138.000,90.812 138.000,90.812 C138.000,90.812 143.906,83.482 146.000,75.812 C148.365,67.151 148.400,58.573 155.999,67.813 C163.226,76.600 173.959,93.113 180.000,108.812 C190.969,137.321 187.899,164.809 187.899,164.809 Z" id="path-1" class="cls-13" fill-rule="evenodd">
                              <animate attributeName="opacity" values="0.7; 1; 0.7" dur="4s" repeatCount="indefinite" />
                            </path>
                      
                            <path d="M94.000,254.812 C58.101,254.812 29.000,225.711 29.000,189.812 C29.000,168.151 37.729,155.000 55.896,137.166 C67.528,125.747 78.415,111.722 83.042,102.172 C83.953,100.292 86.026,90.495 94.019,101.966 C98.212,107.982 104.785,118.681 109.000,127.812 C116.266,143.555 118.000,158.812 118.000,158.812 C118.000,158.812 125.121,154.616 130.000,143.812 C131.573,140.330 134.753,127.148 143.643,140.328 C150.166,150.000 159.127,167.390 159.000,189.812 C159.000,225.711 129.898,254.812 94.000,254.812 Z" id="path-2" class="cls-14" fill-rule="evenodd">
                              <animate attributeName="opacity" values="0.3; 1; 0.3" dur="3s" repeatCount="indefinite" begin="0.5s" />
                            </path>
                      
                            <path d="M95.000,183.812 C104.250,183.812 104.250,200.941 116.000,223.812 C123.824,239.041 112.121,254.812 95.000,254.812 C77.879,254.812 69.000,240.933 69.000,223.812 C69.000,206.692 85.750,183.812 95.000,183.812 Z" id="path-3" class="cls-15" fill-rule="evenodd">
                              <animate attributeName="opacity" values="0.3; 0.5; 0.3" dur="3.5s" repeatCount="indefinite" begin="0.2s" />
                            </path>
                          </g>
                        </g>
                      </svg>
                </h3>
                <a href="{{ $component->more_link }}"
                    class="group justify-center text-gray-12 hover:text-orange-5 font-medium text-base dm-sans hidden md:inline-flex items-center dm-sans hover:text-gray-12 trans-2">
                    <span class="{{ languageDirection() == 'ltr' ? '-ml-5' : 'ml-3' }}">{{ __('See More') }}</span>
                    <svg class="relative {{ languageDirection() == 'ltr' ? 'ml-2' : ' neg-transition-scale' }}" width="15" height="10" viewBox="0 0 15 10" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M9.70696 0L8.29274 1.41421L10.5856 3.70711H0.999849C0.447564 3.70711 -0.000150681 4.15482 -0.000150681 4.70711C-0.000150681 5.25939 0.447564 5.70711 0.999849 5.70711H10.5856L8.29274 8L9.70696 9.41421L14.4141 4.70711L9.70696 0Z"
                            fill="currentColor"></path>
                    </svg>
                </a>
            </div>
            <div class="hidden lg:grid grid-cols-3 gap-4">
                @foreach ($homeService->getProducts($type, $component->max) as $item)
                    @include('cms::partials.product')
                    @if ($loop->iteration == 3)
                        @break
                    @endif
                @endforeach
            </div>
            <div class="hidden md:grid lg:hidden grid-cols-2 gap-4">
                @foreach ($homeService->getProducts($type, $component->max) as $item)
                    @include('cms::partials.product')
                    @if ($loop->iteration == 4)
                        @break
                    @endif
                @endforeach
            </div>
            <div class="grid md:hidden grid-cols-2 gap-4">
                @foreach ($homeService->getProducts($type, $component->max) as $item)
                    @include('cms::partials.product')
                    @if ($loop->iteration == 2)
                        @break
                    @endif
                @endforeach
            </div>
        </div>
    @endforeach
</div>
{{-- <script>
    iniTabs();
</script> --}}
