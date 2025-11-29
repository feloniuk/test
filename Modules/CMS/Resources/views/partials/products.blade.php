@php
    $layout = \Modules\CMS\Entities\Page::firstWhere('default', '1')->layout;

    $isEnableProduct = option($layout . '_template_product', '');

    $displayPrice = null
@endphp
@foreach ($products as $item)
    @include('cms::partials.product')
@endforeach