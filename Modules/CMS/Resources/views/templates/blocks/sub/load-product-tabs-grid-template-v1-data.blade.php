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
@if ($component->showcase_type)
    <div
        class="w-full">
        <div class="grid grid-cols-2 md:grid-cols-{{ $product_col }} gap-5 mt-5 md:mt-0" id="product-container">
            @if ($products)

                @forelse ($products as $item)
                    @include('cms::partials.product')
                @empty
                    <h2>{{ __('No products') }}</h2>
                @endforelse
            @endif
        </div>
        <div id="load-more-container" class="mt-8 flex justify-center items-center">
            <button class="btn-animation btn-animation-btn rounded-full font-bold py-2 px-12 flex justify-center text-white items-center gap-5" id="load-more-btn" data-page="2">
                <span class="">{{ __('Show More') }}</span>
                <span id="loading-spinner" style="display: none;" class="">
                    <i class="fas fa-spinner fa-spin"></i>
                </span>
            </button>
        </div>
    </div>
@endif

<script>
     $(document).ready(function () {
        $('#load-more-btn').on('click', function () {
            let button = $(this);
            let page = button.data('page');
            button.addClass('cursor-default').prop("disabled", true).removeClass('primary-bg-hover hover:text-white');
            $('#loading-spinner').show();

            $.ajax({
                url: '/load-more-products',
                method: 'GET',
                data: { page: page },
                success: function (response) {
                    let productContainer = $('#product-container');
                    let loadMoreContainer = $('#load-more-container');

                    productContainer.append(response.html);

                    button.data('page', ++page);

                    if (response.html === '') {
                        loadMoreContainer.hide();
                    }

                    button.removeClass('cursor-default').prop("disabled", false).addClass('primary-bg-hover hover:text-white');
                    $('#loading-spinner').hide();
                },
                error: function (error) {
                    console.error('Error loading more products', error);

                    button.removeClass('cursor-default').prop("disabled", false).addClass('primary-bg-hover hover:text-white');
                    $('#loading-spinner').hide();
                }
            });
        });
    });
</script>

