require('dotenv').config();
const mix = require('laravel-mix');
require('laravel-mix-compress');
const compressionPlugin = require('compression-webpack-plugin');
const tailwindcss = require('tailwindcss');
const partytown = require('@builder.io/partytown/utils');

const siteUrl = process.env.APP_URL;

mix.browserSync(siteUrl);
/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */


mix.copy(partytown.libDirPath(), 'public/~partytown');

mix.js('resources/js/app.js', 'public/js').sass('resources/sass/app.scss', 'public/css').options({
    postCss: [tailwindcss('./tailwind.config.js')],
});

// mix.js('public/dist/js/custom/site/seller.js', 'public/dist/js/custom/site/seller.min.js')
mix.minify('public/dist/js/custom/custom-category.js', 'public/dist/js/custom/custom-category.min.js')
mix.minify('public/dist/js/custom/site/delivery-address.js', 'public/js/delivery-address.min.js')
mix.minify('public/dist/js/custom/site/load-ajax_products.js', 'public/dist/js/custom/site/load-ajax_products.min.js')
mix.minify('public/dist/js/custom/site/home.js', 'public/dist/js/custom/site/home.min.js')
mix.minify('public/frontend/assets/js/order-summary.js', 'public/frontend/assets/js/order-summary.min.js')
mix.minify('public/dist/js/custom/site/compare.js', 'public/dist/js/custom/site/compare.min.js')
mix.minify('public/dist/js/custom/site/product-view.js', 'public/dist/js/custom/site/product-view.min.js')
mix.minify('public/dist/js/custom/site/wishlist.js', 'public/dist/js/custom/site/wishlist.min.js')
mix.minify('Modules/Ticket/Resources/assets/js/chat.js', 'Modules/Ticket/Resources/assets/js/chat.min.js')
mix.minify('Modules/CMS/Resources/assets/js/theme.js', 'Modules/CMS/Resources/assets/js/theme.min.js')
mix.minify('public/dist/js/custom/site/cart.js', 'public/dist/js/custom/site/cart.min.js')
mix.minify('public/dist/js/custom/create-product.js', 'public/dist/js/custom/create-product.min.js')
mix.minify('public/dist/js/custom/product_percent.js', 'public/dist/js/custom/product_percent.min.js')
mix.minify('public/dist/js/custom/product_validation.js', 'public/dist/js/custom/product_validation.min.js')
mix.minify('public/dist/js/custom/product.js', 'public/dist/js/custom/product.min.js')
mix.minify('Modules/MediaManager/Resources/assets/js/media-manager.js', 'Modules/MediaManager/Resources/assets/js/media-manager.min.js')
mix.minify('public/dist/js/custom/review.js', 'public/dist/js/custom/review.min.js')
mix.minify('public/dist/js/custom/invoice.js', 'public/dist/js/custom/invoice.min.js')
mix.minify('public/dist/js/custom/order.js', 'public/dist/js/custom/order.min.js')
mix.minify('public/dist/js/custom/site/seller.js', 'public/dist/js/custom/site/seller.min.js')
mix.minify('public/dist/js/site-nav.js', 'public/dist/js/site-nav.min.js')

mix.scripts([
    'public/dist/plugins/jQueryUI/jquery-ui.min.js',
    'public/dist/js/custom/site/drawer.min.js',
    'public/frontend/assets/js/alpine.min.js',
    'public/frontend/assets/js/script.min.js',
    'public/dist/js/custom/site/cart.min.js',
    'public/dist/js/custom/site/wishlist.min.js',
    'public/dist/js/custom/site/lang.min.js',
    'public/dist/js/site-nav.min.js',
    'public/frontend/assets/js/sweet-alert2.min.js',
    'public/dist/js/custom/site/site.min.js',
    'public/frontend/assets/js/main.min.js',
], 'public/js/master.min.js')

mix.scripts([
    'public/frontend/assets/slick/slick.min.js',
    'public/dist/js/custom/site/load-ajax_products.min.js',
    'public/dist/js/custom/site/home.min.js',
    'public/dist/js/custom/site/common.min.js',
    'public/dist/js/custom/site/compare.min.js'
], 'public/js/home.min.js')

mix.postCss('resources/css/custom-styles/category.css', 'public/frontend/assets/css/category.min.css')
mix.postCss('resources/css/custom-styles/add-to-cart-btns.css', 'public/frontend/assets/css/add-to-cart-btns.min.css')
mix.postCss('public/css/order_card.css', 'public/css/order_card.min.css')
mix.postCss('resources/css/custom-styles/cart-custom.css', 'public/frontend/assets/css/cart-custom.min.css')
mix.postCss('resources/css/custom-styles/customer-panel.css', 'public/frontend/assets/css/customer-panel.min.css')
mix.minify('public/datta-able/css/style.css', 'public/datta-able/css/style.min.css')
mix.postCss('public/css/tailwind-custom.css', 'public/css/tailwind-custom.min.css')
mix.minify('public/dist/css/custom.css', 'public/dist/css/custom.min.css')
mix.postCss('public/dist/css/custom-category.css', 'public/dist/css/custom-category.min.css')
mix.postCss('Modules/MediaManager/Resources/assets/css/media-manager.css', 'Modules/MediaManager/Resources/assets/css/media-manager.min.css')
mix.postCss('public/dist/plugins/bootstrap-daterangepicker/daterangepicker.css', 'public/dist/plugins/bootstrap-daterangepicker/daterangepicker.min.css')
mix.postCss('Modules/Ticket/Resources/assets/css/chat-widget.css', 'Modules/Ticket/Resources/assets/css/chat-widget.min.css')
mix.postCss('public/dist/plugins/Responsive-2.2.5/css/responsive.dataTables.css', 'public/dist/plugins/Responsive-2.2.5/css/responsive.dataTables.min.css')
mix.postCss('public/dist/css/role-permission.css', 'public/dist/css/role-permission.min.css')
mix.postCss('public/dist/css/pdf-invoice.css', 'public/dist/css/pdf-invoice.min.css')
mix.postCss('public/dist/css/pdf-invoice_pdf.css', 'public/dist/css/pdf-invoice_pdf.min.css')
mix.postCss('public/dist/css/pdf-invoice_view.css', 'public/dist/css/pdf-invoice_view.min.css')
mix.postCss('public/dist/css/custom-product-create.css', 'public/dist/css/custom-product-create.min.css')
mix.postCss('Modules/Tax/Resources/assets/css/tax.css', 'Modules/Tax/Resources/assets/css/tax.min.css')

mix.styles([
    'public/frontend/assets/swiper/swiper-bundle.min.css',
    'public/frontend/assets/css/animate.min.css',
    'public/frontend/assets/css/google-font-roboto.min.css',
    'public/dist/plugins/jQueryUI/jquery-ui.min.css',
    'public/frontend/assets/css/category.min.css',
    'public/css/styles.css',
    'Modules/Ticket/Resources/assets/css/chat-widget.min.css'
], 'public/css/master.min.css')

mix.styles([
    'resources/asset/admin/css/custom-style.css',
], 'public/css/admin.css');

mix.scripts([
    'resources/asset/admin/js/custom-admin-js.js',
], 'public/js/admin.js');

mix.styles([
    'resources/asset/site/css/styles.css'
], 'public/css/styles.css');

mix.webpackConfig({
    plugins: [
        new compressionPlugin({
            algorithm: 'brotliCompress',
            test: /\.(js|css|html|svg)$/,
            compressionOptions: {level: 11},
            minRatio: 1,
            deleteOriginalAssets: false,
        }),
    ]
});

// mix.copy('resources/asset/js/geo-location.js', 'public/js/geo-location.js');
