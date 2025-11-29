@php
    $products = $homeService->getProducts($component->showcase_type, $component->total_products, $component->query);
    $flashProduct = $component->sidebar == 'flash_sale' ? $products->shift() : null;
    $product_col = $homeService->getColumnCount($component, $component->total_products);

    $themeOption = \Modules\CMS\Http\Models\ThemeOption::getAll();

    $layout = optional($component->page)->layout;
    if (!$layout) {
        $layout = \Modules\CMS\Entities\Page::firstWhere('default', '1')->layout;
    }
    $isEnableProduct = option($layout . '_template_product', '');
@endphp
@if ($component->sidebar && $component->sidebar_position == 'left')
    @include('cms::partials.sidebar')
@endif
@if ($component->showcase_type)
    <div
        class="w-full mb-4">
        <div class="grid grid-cols-2 md:grid-cols-{{ $product_col }} gap-5 mt-5 md:mt-0 text-gray-12">
            @if ($products)

                @forelse ($products as $item)
                    @include('cms::partials.product')
                @empty
                    <h2>{{ __('No products') }}</h2>
                @endforelse
            @endif
        </div>
    </div>
@endif
@if ($component->sidebar && $component->sidebar_position == 'right')
    @include('cms::partials.sidebar')
@endif
{{-- <style>
    .glowing-border {
    width: 100%;
    height: 100%;
    border: none;
    outline: none;
    color: #fff;
    position: relative;
    z-index: 0;
    border-radius: 6px;
}

.glowing-border:before {
    content: '';
    background: linear-gradient(45deg, #fd1d1d, #fd1d1d, #fd1d1d, #fc0, #fd1d1d, #fd1d1d, #fd1d1d);
    position: absolute;
    top: -2px;
    left:-2px;
    background-size: 400%;
    z-index: -1;
    filter: blur(5px);
    width: calc(100% + 4px);
    height: calc(100% + 4px);
    animation: glowing 20s linear infinite;
    opacity: 0;
    transition: opacity .3s ease-in-out;
    border-radius: 6px;
    opacity: 1;
}

.glowing-border:hover:before {
}

.glowing-border:after {
    z-index: -1;
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    background: white;
    left: 0;
    top: 0;
    border-radius: 6px;
}

@keyframes glowing {
    0% { background-position: 0 0; }
    50% { background-position: 400% 0; }
    100% { background-position: 0 0; }
}
</style> --}}
<script>
    sliderInitiate();
</script>
