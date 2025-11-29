<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Vendor Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your testSavingProductsapplication. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::group(['prefix' => LocalizationService::locale(), 'middleware' => ['auth', 'locale']], function () {
//    Route::get('get-incoming-price', 'ProductController@getCategoryCommision')->name('vendor.get.category');
//    Route::get('products/get-banggood-products', 'ProductController@getBanggoodProducts')->name('products.banggood');
//    Route::get('products/get-test-banggood-products', 'ProductController@testApiBanggood')->name('test.products.banggood');
//    Route::get('products/get-categories-api-cj', 'CJAPIController@CategoriesCJAPI')->name('add.queue.categories.cj');
//    Route::get('products/start-categories-queue-cj', 'CJAPIController@startCJCategoryQueue')->name('start.queue.categories.cj');

    Route::get('products/get-products-api-cj', 'CJAPIController@getProductsCJAPI')->name('get.products.cj');
//    Route::get('products/run-products-api-cj-queue', 'CJAPIController@runCreateProductsFromCJ')->name('run.products.cj.queue');

//    Route::get('products/run-products-api-cj-queue', 'CJAPIController@updateProductCJAPI')->name('update.products.cj');
    Route::get('products/force-run-product-update-cj', 'CJAPIController@forceUpdateProductCJAPI')->name('update.products.cj');

    Route::get('products/test-api', 'CJAPIController@testMethod')->name('test.method');

});

Route::group(['prefix' => LocalizationService::locale(), 'middleware' => ['auth', 'locale', 'permission', 'checkVendorPayment']], function () {
    // Vendor Dashboard Routes
    Route::get('dashboard', 'DashboardController@index')->name('vendor-dashboard');
    // Vendor
//    Route::get('profile', 'VendorController@profile')->name('vendor.profile');
//    Route::post('profile-update/{id}', 'VendorController@update')->name('user.update');
//    Route::post('vendor-update/{id}', 'VendorController@updateVendor')->name('vendor.update');
//    Route::post('update-password/{id}', 'VendorController@updatePassword')->name('vendor.password');
//    Route::get('logout', 'VendorController@logout')->name('vendor.logout');

    //VendorPersonnel

    Route::group(['middleware' => ['PermissionProductPersonnel']], function () {

        // Product
        Route::get('products', 'ProductController@index')->name('vendor.products');
        Route::get('product/edit/{code}', 'ProductController@edit')->name('vendor.product.edit');
        Route::match(['get', 'post'], '/product/create', 'ProductController@createProduct')->name('vendor.product.create');
        Route::match(['get', 'post'], '/product/edit/{code}/action', 'ProductController@editProductAction')->name('vendor.product.edit-action');
        Route::delete('product/trash/{code}/action', 'ProductController@deleteProduct')->name('vendor.product.destroy');
        Route::delete('product/delete/{code}/action', 'ProductController@forceDeleteProduct')->name('vendor.product.force-delete');
        Route::get('/find-products-in-ajax', 'ProductController@findProductAjaxQuery')->name('vendor.findProductsAjax');
        Route::get('/find-tags-in-ajax', 'ProductController@findTagsAjaxQuery')->name('vendor.findTagsAjax');
        Route::post('products/search/{type}', 'ProductController@search')->name('vendor.product.search');
        Route::post('products/updateAi', 'ProductController@updateAi');
    });

    // Review
    Route::get('reviews', 'ReviewController@index')->name('vendor.reviews');
    Route::post('reviews/edit', 'ReviewController@edit')->name('vendor.reviewEdit');
    Route::get('reviews/view/{id}', 'ReviewController@view')->name('vendor.reviewView');
    Route::post('reviews/update', 'ReviewController@update')->name('vendor.reviewUpdate');
    Route::post('reviews/delete/{id}', 'ReviewController@destroy')->name('vendor.reviewDestroy');
    Route::get('reviews/pdf', 'ReviewController@pdf')->name('vendor.reviewPdf');
    Route::get('reviews/csv', 'ReviewController@csv')->name('vendor.reviewCsv');

    Route::group(['middleware' => ['PermissionOrderPersonnel']], function () {
        // Order
        Route::get('orders', 'VendorOrderController@index')->name('vendorOrder.index');
//    Route::get('orders/view/{id}', 'VendorOrderController@view')->name('vendorOrder.view');
        Route::get('orders/view/{id}/detail/{orderDetailId}', 'VendorOrderController@view')->name('vendorOrder.view');
        Route::post('orders/change-status', 'VendorOrderController@changeStatus')->name('vendorOrder.update');
        Route::get('orders/pdf', 'VendorOrderController@pdf')->name('vendorOrder.pdf');
        Route::get('orders/csv', 'VendorOrderController@csv')->name('vendorOrder.csv');
//    Route::get('invoice/print/{id}', 'VendorOrderController@invoicePrint')->name('vendorInvoice.print');
        Route::get('invoice/print/{id}/detail/{orderDetailId}', 'VendorOrderController@invoicePrint')->name('vendorInvoice.print');
        Route::post('store-note', 'VendorOrderController@storeNote');
        Route::post('order/actions', 'VendorOrderController@orderAction');
    });

    Route::group(['middleware' => ['PermissionWithdrawalPersonnel']], function () {
        // Withdrawal
        Route::get('withdrawals', 'WithdrawalController@index')->name('vendorWithdrawal.index');
        Route::match(['get', 'post'], 'withdrawal/setting', 'WithdrawalController@setting')->name('vendorWithdrawal.setting');
        Route::match(['get', 'post'], 'withdraw/money', 'WithdrawalController@withdraw')->name('vendorWithdrawal.money');
        Route::get('withdrawals/pdf', 'WithdrawalController@pdf')->name('vendorWithdrawal.pdf');
        Route::get('withdrawals/csv', 'WithdrawalController@csv')->name('vendorWithdrawal.csv');
    });

    Route::group(['middleware' => ['PermissionTransactionsPersonnel']], function () {
        // Transactions
        Route::get('transactions', 'VendorTransactionController@index')->name('vendorTransaction.index');
        Route::get('transactions/pdf', 'VendorTransactionController@pdf')->name('vendorTransaction.pdf');
        Route::get('transactions/csv', 'VendorTransactionController@csv')->name('vendorTransaction.csv');
    });

    // downloadable products
    Route::get('/find-downloadable-products-with-ajax', 'ProductController@findDownloadProducts');

    // grant access
    Route::post('/grant-access-with-ajax', 'VendorOrderController@grantAccess')->name('vendor.grantAccess');

    Route::name('vendor.')->group(function () {
        Route::get('/user/{uid}/getinfo', 'DashboardController@getUserData')->name('users.user-data');
        Route::get('/product/{uid}/getinfo', 'DashboardController@getProductData')->name('products.product-data');
        Route::get('/get-most-sold-products', 'DashboardController@mostSoldProducts')->name('dashboard.most-sold-products');
        Route::get('/get-active-users', 'DashboardController@mostActiveUsers')->name('dashboard.most-active-users');
        Route::get('/vendor-stats', 'DashboardController@vendorStats')->name('dashboard.vendor-stats');
        Route::get('/sales-of-the-month', 'DashboardController@salesOfTheMonth')->name('dashboard.sales-of-this-month');

        // Import routes
        Route::match(["GET", "POST"], "/import/products", "ImportController@productImport")->name("epz.import.products");

        // Export products
        Route::match(["GET", "POST"], "/export/products", "ExportController@productExport")->name("epz.export.products");
    });

    //activity
    Route::get('/activity', 'VendorController@loginActivity')->name('vendor.loginActivity');
});

//Packaging
Route::group(['prefix' => LocalizationService::locale(), 'middleware' => ['auth', 'locale', 'checkVendorPayment']], function () {
    Route::get('/packaging', 'PackagingController@index')->name('vendor.packaging.index');
    Route::get('/packaging/create', 'PackagingController@create')->name('vendor.packaging.create');
    Route::post('/packaging/store', 'PackagingController@store')->name('vendor.packaging.store');
    Route::get('/packaging/{id}/edit', 'PackagingController@edit')->name('vendor.packaging.edit');
    Route::post('/packaging/{id}', 'PackagingController@update')->name('vendor.packaging.update');
    Route::delete('/packaging/{id}', 'PackagingController@delete')->name('vendor.packaging.delete');
    Route::post('order/shipping-code', 'VendorOrderController@StoreShippingCode')->name('vendor.shipping.code');
    Route::post('/extend-order', 'VendorOrderController@extendOrder')->name('order.extend');

    //Order Detail
    Route::get('/order-details', 'VendorOrderController@indexOrderDetail')->name('vendor.order.detail');

});

Route::group(['prefix' => LocalizationService::locale(), 'middleware' => ['pendingStatus', 'locale', 'checkPersonnelId']], function () {

    Route::get('profile', 'VendorController@profile')->name('vendor.profile');
    Route::get('profile/user-information', 'VendorController@userInformation')->name('vendor.profile.user.information');
    Route::post('profile-update/{id}', 'VendorController@update')->name('user.update');
    Route::post('vendor-update/{id}', 'VendorController@updateVendor')->name('vendor.update');
    Route::post('update-password/{id}', 'VendorController@updatePassword')->name('vendor.password');
    Route::get('logout', 'VendorController@logout')->name('vendor.logout');
    Route::post('/{id}/toggle-status', 'VendorController@toggleStatus')->name('update.vendor.status');
    Route::post('/{id}/vendor-billing', 'VendorController@updatePlanId')->name('update.vendor.billing');
});

Route::group(['prefix' => LocalizationService::locale(), 'middleware' => ['auth', 'locale', 'checkVendorPayment']], function () {

    Route::group(['middleware' => ['PermissionPersonnel']], function () {

        Route::get('users/all', 'VendorPersonnelController@index')->name('vendor.user.list');
        Route::match(['get', 'post'], 'users/create', 'VendorPersonnelController@create')->name('vendor.users.create');
        Route::get('users/edit/{id}', 'VendorPersonnelController@edit')->name('vendor.users.edit');
        Route::post('users/update', 'VendorPersonnelController@update')->name('vendor.users.update');
        Route::post('users/delete/{id}', 'VendorPersonnelController@delete')->name('vendor.users.delete');
    });

    Route::get('/policy/{id}/edit', 'PolicyShippingController@edit')->name('vendor.policy.edit');
    Route::post('/policy/{id}', 'PolicyShippingController@update')->name('vendor.policy.update');
    Route::post('vendor/delete/', 'VendorController@destroy')->name('vendor.accountDelete');
    Route::post('verify/document', 'VendorVerifiedController@verify')->name('vendor.verify.document');
    Route::get('/document/{id}/edit', 'VendorVerifiedController@edit')->name('vendor.document.edit');
    Route::post('/document/{id}', 'VendorVerifiedController@update')->name('vendor.document.update');

    Route::post('/{id}/profile/permission', 'VendorPersonnelController@profile')->name('update.vendor.profile.permission');
    Route::post('/{id}/withdrawal/permission', 'VendorPersonnelController@withdrawal')->name('update.vendor.withdrawal.permission');
    Route::post('/{id}/refund/permission', 'VendorPersonnelController@refund')->name('update.vendor.refund.permission');
    Route::post('/{id}/shipping/permission', 'VendorPersonnelController@shipping')->name('update.vendor.shipping.permission');
    Route::post('/{id}/orders/permission', 'VendorPersonnelController@orders')->name('update.vendor.orders.permission');
    Route::post('/{id}/products/permission', 'VendorPersonnelController@products')->name('update.vendor.products.permission');
    Route::post('/{id}/transactions/permission', 'VendorPersonnelController@transactions')->name('update.vendor.transactions.permission');
    Route::post('/{id}/coupons/permission', 'VendorPersonnelController@coupons')->name('update.vendor.coupons.permission');
    Route::post('/{id}/personnel/permission', 'VendorPersonnelController@personnel')->name('update.vendor.personnel.permission');

    Route::post('/product/procent-price', 'ProductController@productProcentPrice')->name('create.product.procent.price');


    Route::get('/premium-tools', 'PremiumToolsController@index')->name('vendor.premium.tools');
    Route::post('/{id}/premium-tool', 'PremiumToolsController@store')->name('store.vendor.premium.tool');

    //Premium Analytics
    Route::get('premium_analytics', 'PremiumAnalyticsController@index')->name('vendor.premium_analytics.index');
    Route::get('premium_analytics/view/{id}', 'PremiumAnalyticsController@view')->name('vendor.premium_analytics.view');
});

// Brand
Route::get('brands', 'BrandController@index')->name('vendor.brands.index');
Route::get('brands/create', 'BrandController@create')->name('vendor.brands.create');
Route::post('brands/store', 'BrandController@store')->name('vendor.brands.store');
Route::get('brands/edit/{id}', 'BrandController@edit')->name('vendor.brands.edit');
Route::post('brands/update/{id}', 'BrandController@update')->name('vendor.brands.update');
Route::post('brands/delete/{id}', 'BrandController@destroy')->middleware(['checkForDemoMode'])->name('vendor.brands.destroy');
Route::get('brands/pdf', 'BrandController@pdf')->name('vendor.brands.pdf');
Route::get('brands/csv', 'BrandController@csv')->name('vendor.brands.csv');

Route::get('brands/request', 'BrandController@requestBrand')->name('vendor.brands.request');


Route::post('upload/files', 'BrandController@uploadFiles')->name('vendor.brands.uploadFile');
Route::post('upload/files/edit', 'BrandController@editUploadFiles')->name('vendor.brands.uploadFile.edit');
Route::get('/files/{filename}', 'BrandController@showFile')->name('vendor.files.show');
Route::get('/files/image/{filename}', 'BrandController@showImage')->name('vendor.files.show.image');
//Route::post('/{id}/brand/request-delete', 'BrandController@brandRequestDelete')->name('vendor.brand.request.delete');
Route::post('/{id}/brand/all/request-delete', 'BrandController@brandRequestDeleteAll')->name('vendor.brand.request.delete.all');
Route::post('/delete-file/{filename}', 'BrandController@deleteFile')->name('vendor.delete.file');
