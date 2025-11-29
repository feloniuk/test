<?php


use App\Http\Controllers\ExportController;
use App\Http\Controllers\GeoLocationController;
use App\Http\Controllers\ImportController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PolicyController;
use App\Http\Controller\FAQController;
use App\Http\Controller\PlanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', 'LoginController@showLoginForm');
Route::get('/login', 'LoginController@showLoginForm')->name('login');
Route::post('/authenticate', 'LoginController@authenticate')->name('login.post');

// Password reset
Route::get('password/resets/{token}', 'LoginController@showResetForm')->name('password.reset');
Route::post('password/resets', 'LoginController@setPassword')->name('password.resets');
Route::post('password/email', 'LoginController@sendResetLinkEmail')->name('login.sendResetLink');
Route::get('password/reset', 'LoginController@reset')->name('login.reset');
Route::get('password/reset-otp', 'LoginController@resetOtp')->name('reset.otp');

Route::get('/impersonate/{impersonate}', 'LoginController@impersonate')->name('impersonator');

Route::get('/cancel-impersonate', 'LoginController@cancelImpersonate')->name('impersonator-cancel');

Route::get('/logout', 'LoginController@logout')->name('users.logout');

Route::group(['middleware' => ['auth', 'locale', 'permission']], function () {
    Route::get('/clear-cache', function () {
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');

        \Session::flash('success', __('Cache successfully cleared.'));

        return back();
    })->name('clear-cache');

    Route::get('dashboard', 'DashboardController@index')->name('dashboard');

    // Role
    Route::get('role/list', 'RoleController@index')->name('roles.index');
    Route::get('role/create', 'RoleController@create')->name('roles.create');
    Route::post('role/store', 'RoleController@store')->middleware(['checkForDemoMode'])->name('roles.store');
    Route::get('role/edit/{id}', 'RoleController@edit')->name('roles.edit');
    Route::post('role/update/{id}', 'RoleController@update')->middleware(['checkForDemoMode'])->name('roles.update');
    Route::post('role/delete/{id}', 'RoleController@destroy')->middleware(['checkForDemoMode'])->name('roles.destroy');

    // Role
    Route::get('permission-role', 'PermissionRoleController@index')->name('permissionRoles.index');
    Route::get('generate-permission', 'PermissionRoleController@generatePermission')->middleware(['checkForDemoMode'])->name('generatePermission.index');
    Route::post('assign-permission', 'PermissionRoleController@assignPermission')->name('permissionRoles.assignPermission');

    // User
    Route::get('user/list', 'UserController@index')->name('users.index');
    Route::get('user/create', 'UserController@create')->name('users.create');
    Route::post('user/store', 'UserController@store')->middleware(['checkForDemoMode'])->name('users.store');
    Route::get('user/edit/{id}', 'UserController@edit')->name('users.edit');
    Route::post('user/updatePassword/{id}', 'UserController@updatePassword')->middleware(['checkForDemoMode'])->name('users.password');
    Route::post('user/update/{id}', 'UserController@update')->middleware(['checkForDemoMode'])->name('users.update');
    Route::post('user/delete/{id}', 'UserController@destroy')->name('users.destroy')->middleware(['checkForDemoMode']);
    Route::match(array('GET', 'POST'), 'import/users', 'UserController@import')->name('epz.import.users');
    Route::get('user/pdf', 'UserController@pdf')->name('users.pdf');
    Route::get('user/csv', 'UserController@csv')->name('users.csv');
    Route::get('user/wallet/{id}', 'UserController@wallet')->name('user.wallet');
    Route::get('user/activity/', 'UserController@allUserActivity')->name('users.activity');
    Route::post('user/activity/delete/{id}', 'UserController@deleteUserActivity')->name('users.activity.delete');
    Route::get('user/customer', 'UserController@index')->name('users.customer');

    Route::post('user/update-profile/{id}', 'UserController@updateProfile')->name('users.updateProfile');
    Route::get('profile', 'UserController@profile')->name('users.profile');
    Route::post('user/update-profile-password/{id}', 'UserController@updateProfilePassword')->name('users.profilePassword');

    // Product
    Route::get('products', 'ProductController@index')->name('product.index');
    Route::get('product/edit/{code}', 'ProductController@edit')->name('product.edit');
    Route::match(['get', 'post'], '/product/create', 'ProductController@createProduct')->name('product.create');
    Route::match(['get', 'post'], '/product/edit/{code}/action', 'ProductController@editProductAction')->name('products.edit-action');
    Route::get('products/view/{id}', 'ProductController@view')->name('product.view');
    Route::delete('product/trash/{code}/action', 'ProductController@deleteProduct')->middleware(['checkForDemoMode'])->name('product.destroy');
    Route::delete('product/delete/{code}/action', 'ProductController@forceDeleteProduct')->middleware(['checkForDemoMode'])->name('product.force-delete');
    Route::get('pending/products', 'ProductController@index')->name('product.pending');
    Route::post('products/ai/update', 'ProductController@aiUpdate')->name('product.ai.update');
    Route::post('product/ai/update', 'ProductController@aiUpdateOne')->name('product.ai.update.one');



    // Vendor Admin Routes
    Route::get('vendors', 'VendorController@index')->name('vendors.index');
    Route::get('vendors/trash', 'VendorController@indexTrash')->name('vendors.index.trash');
    Route::get('vendors/staff', 'VendorController@vendorStaff')->name('vendors.index.staff');
    Route::get('vendors/create', 'VendorController@create')->name('vendors.create');
    Route::post('vendors/store', 'VendorController@store')->name('vendors.store');
    Route::get('vendors/edit/{id}', 'VendorController@edit')->name('vendors.edit');
    Route::post('vendors/update/{id}', 'VendorController@update')->name('vendors.update');
    Route::post('vendors/delete/{id}', 'VendorController@destroy')->middleware(['checkForDemoMode'])->name('vendors.destroy');
    Route::post('vendors/forceDelete/{id}', 'VendorController@forceDelete')->middleware(['checkForDemoMode'])->name('vendors.forceDelete');
    Route::match(array('GET', 'POST'), 'vendors/import', 'VendorController@import')->name('vendors.import');
    Route::get('vendors/pdf', 'VendorController@pdf')->name('vendors.pdf');
    Route::get('vendors/csv', 'VendorController@csv')->name('vendors.csv');

    // Brand
    Route::get('brands', 'BrandController@index')->name('brands.index');
    Route::get('brands/verify', 'BrandController@indexVerified')->name('verify.brands.index');
    Route::get('brands/request', 'BrandController@indexRequest')->name('request.brands.index');
    Route::get('brands/create', 'BrandController@create')->name('brands.create');
    Route::post('brands/store', 'BrandController@store')->name('brands.store');
    Route::get('brands/edit/{id}', 'BrandController@edit')->name('brands.edit');
    Route::get('brands/edit/verify/{id}', 'BrandController@editVerify')->name('brands.edit.verify');
    Route::get('brands/request/verify/{id}', 'BrandController@editVerifyRequest')->name('brands.request.verify');
    Route::post('brands/update/{id}', 'BrandController@update')->name('brands.update');
    Route::post('brands/delete/{id}', 'BrandController@destroy')->middleware(['checkForDemoMode'])->name('brands.destroy');
    Route::get('brands/pdf', 'BrandController@pdf')->name('brands.pdf');
    Route::get('brands/csv', 'BrandController@csv')->name('brands.csv');
    Route::get('/files/{filename}', 'BrandController@showFile')->name('admin.files.show');
    Route::get('/files/image/{filename}', 'BrandController@showImage')->name('admin.files.show.image');

    // Attribute
    Route::get('attributes', 'AttributeController@index')->name('attribute.index');
    Route::get('attributes/create', 'AttributeController@create')->name('attribute.create');
    Route::post('attributes/store', 'AttributeController@store')->name('attribute.store');
    Route::get('attributes/edit/{id}', 'AttributeController@edit')->name('attribute.edit');
    Route::post('attributes/get-attribute', 'AttributeController@getAttribute');
    Route::post('attributes/update/{id}', 'AttributeController@update')->name('attribute.update');
    Route::delete('attributes/delete/{id}', 'AttributeController@destroy')->middleware(['checkForDemoMode'])->name('attribute.destroy');
    Route::get('attributes/pdf', 'AttributeController@pdf')->name('attribute.pdf');
    Route::get('attributes/csv', 'AttributeController@csv')->name('attribute.csv');

    // Attribute Group
    Route::get('attribute-groups', 'AttributeGroupController@index')->name('attributeGroup.index');
    Route::get('attribute-groups/create', 'AttributeGroupController@create')->name('attributeGroup.create');
    Route::post('attribute-groups/store', 'AttributeGroupController@store')->name('attributeGroup.store');
    Route::get('attribute-groups/edit/{id}', 'AttributeGroupController@edit')->name('attributeGroup.edit');
    Route::post('attribute-groups/update/{id}', 'AttributeGroupController@update')->name('attributeGroup.update');
    Route::delete('attribute-groups/delete/{id}', 'AttributeGroupController@destroy')->name('attributeGroup.destroy');
    Route::get('attribute-groups/pdf', 'AttributeGroupController@pdf')->name('attributeGroup.pdf');
    Route::get('attribute-groups/csv', 'AttributeGroupController@csv')->name('attributeGroup.csv');


    // Category
    Route::get('categories', 'CategoryController@index')->name('categories.index');
    Route::post('categories/store', 'CategoryController@store')->name('categories.store');
    Route::get('categories/get-data', 'CategoryController@getData');
    Route::post('categories/get-parent-data', 'CategoryController@getParentData');
    Route::post('categories/move-node', 'CategoryController@moveNode');
    Route::post('categories/edit', 'CategoryController@edit');
    Route::post('categories/update', 'CategoryController@update')->name('categories.update');
    Route::post('categories/delete', 'CategoryController@destroy')->middleware(['checkForDemoMode'])->name('categories.destroy');
    Route::get('categories/open/ai', 'CategoryController@openAICall')->name('open.ai.call');


    // Email Template
    Route::get('emailTemplate/list', 'MailTemplateController@index')->name('emailTemplates.index');
    Route::get('emailTemplate/create', 'MailTemplateController@create')->name('emailTemplates.create');
    Route::post('emailTemplate/store', 'MailTemplateController@store')->middleware(['checkForDemoMode'])->name('emailTemplates.store');
    Route::get('emailTemplate/edit/{id}', 'MailTemplateController@edit')->name('emailTemplates.edit');
    Route::post('emailTemplate/update/{id}', 'MailTemplateController@update')->middleware(['checkForDemoMode'])->name('emailTemplates.update');
    Route::post('emailTemplate/delete/{id}', 'MailTemplateController@destroy')->middleware(['checkForDemoMode'])->name('emailTemplates.destroy');

    // Preference
    Route::match(['GET', 'POST'], 'preference', 'PreferenceController@index')->name('preferences.index');
    Route::match(['GET', 'POST'], 'preference/password', 'PreferenceController@password')->name('preferences.password');

    // Email Configuration
    Route::match(['GET', 'POST'], 'email-setting', 'EmailConfigurationController@index')->name('emailConfigurations.index');

    // Company Settings
    Route::match(['GET', 'POST'], 'general-setting', 'CompanySettingController@index')->name('companyDetails.setting');

    Route::get('system-info', 'SystemInfoController@index')->name('systemInfo.index');

    // Language
    Route::get('languages/translation/{id}', 'LanguageController@translation')->name('language.translation');
    Route::get('languages', 'LanguageController@index')->name('language.index');
    Route::post('languages/save', 'LanguageController@store')->middleware(['checkForDemoMode'])->name('language.store');
    Route::post('languages/edit', 'LanguageController@edit');
    Route::post('languages/update', 'LanguageController@update')->middleware(['checkForDemoMode'])->name('language.update');
    Route::post('languages/delete/{id}', 'LanguageController@delete')->middleware(['checkForDemoMode'])->name('language.delete');
    Route::post('languages/translation/save', 'LanguageController@translationStore')->middleware(['checkForDemoMode'])->name('language.translationSave');

    // Currency
    Route::get('currencies', 'CurrencyController@index')->name('currency.index');
    Route::get('currencies/courses', 'CurrencyController@courses')->name('currency.courses');
    Route::post('currencies/save', 'CurrencyController@store')->name('currency.store');
    Route::post('currencies/edit', 'CurrencyController@edit')->name('currency.edit');
    Route::post('currencies/update', 'CurrencyController@update')->name('currency.update');
    Route::post('currencies/delete/{id}', 'CurrencyController@destroy')->name('currency.delete');
    Route::post('currencies/courses/delete/{id}', 'CurrencyController@destroyCourse')->name('currency.course.delete');
    Route::get('currencies/valid', 'CurrencyController@validCurrencyName');
    Route::get('currencies/check', 'CurrencyController@getExchangeRate')->name('currency.get.data');

    // Review
    Route::get('reviews', 'ReviewController@index')->name('review.index');
    Route::post('reviews/edit', 'ReviewController@edit')->name('review.edit');
    Route::get('reviews/view/{id}', 'ReviewController@view')->name('review.view');
    Route::post('reviews/update', 'ReviewController@update')->name('review.update');
    Route::post('reviews/delete/{id}', 'ReviewController@destroy')->name('review.destroy');
    Route::get('reviews/pdf', 'ReviewController@pdf')->name('review.pdf');
    Route::get('reviews/csv', 'ReviewController@csv')->name('review.csv');

    //Premium Analytics
    Route::get('premium_analytics', 'PremiumAnalyticsController@index')->name('premium_analytics.index');
    Route::get('premium_analytics/view/{id}', 'PremiumAnalyticsController@view')->name('premium_analytics.view');

    // SSO Service
    Route::match(['GET', 'POST'], 'sso-service', 'SsoController@index')->name('sso.index');

    // Maintenance mode
    Route::match(['GET', 'POST'], 'maintenance-mode', 'MaintenanceModeController@enable')->name('maintenance.enable');

    // Order status
    Route::get('order-statuses', 'OrderStatusController@index')->name('orderStatues.index');
    Route::post('order-statuses/save', 'OrderStatusController@store')->middleware(['checkForDemoMode'])->name('orderStatues.store');
    Route::post('order-statuses/edit', 'OrderStatusController@edit');
    Route::post('order-statuses/update', 'OrderStatusController@update')->middleware(['checkForDemoMode'])->name('orderStatues.update');
    Route::post('order-statuses/delete/{id}', 'OrderStatusController@destroy')->middleware(['checkForDemoMode'])->name('orderStatues.delete');

    // Order
    Route::get('orders', 'AdminOrderController@index')->name('order.index');
    Route::get('orders/view/{id}', 'AdminOrderController@view')->name('order.view.old');
    Route::get('orders/view/{id}/detail/{orderDetailId}', 'AdminOrderController@view')->name('order.view');
    Route::post('orders/change-status', 'AdminOrderController@changeStatus');
    Route::post('orders/update', 'AdminOrderController@update')->name('order.update');
    Route::delete('orders/delete/{id}', 'AdminOrderController@destroy')->middleware(['checkForDemoMode'])->name('order.destroy');
    Route::delete('/orders/{id}', 'AdminOrderController@destroy')->name('orders.destroy');
    Route::get('orders/pdf', 'AdminOrderController@pdf')->name('order.pdf');
    Route::get('orders/csv', 'AdminOrderController@csv')->name('order.csv');
//    Route::get('invoice/print/{id}', 'AdminOrderController@invoicePrint')->name('invoice.print');
    Route::get('invoice/print/{id}/detail/{orderDetailId}', 'AdminOrderController@invoicePrint')->name('invoice.print');

    // Transaction
    Route::get('transactions', 'TransactionController@index')->name('transaction.index');
    Route::get('transaction/edit/{id}', 'TransactionController@edit')->name('transaction.edit');
    Route::post('transaction/update/{id}', 'TransactionController@update')->name('transaction.update');
    Route::get('transactions/pdf', 'TransactionController@pdf')->name('transaction.pdf');
    Route::get('transactions/csv', 'TransactionController@csv')->name('transaction.csv');

    // Withdrawal
    Route::get('withdrawals', 'WithdrawalController@index')->name('withdrawal.index');
    Route::get('withdrawal/edit/{id}', 'WithdrawalController@edit')->name('withdrawal.edit');
    Route::post('withdrawal/update/{id}', 'WithdrawalController@update')->name('withdrawal.update');
    Route::get('withdrawals/pdf', 'WithdrawalController@pdf')->name('withdrawal.pdf');
    Route::get('withdrawals/csv', 'WithdrawalController@csv')->name('withdrawal.csv');

    // Addons Manager
    Route::get('addons', 'AddonsMangerController@index')->name('addon.index');

    // Dashboard route
    Route::get('/user/{uid}/getinfo/{type}', 'DashboardController@getUserData')->name('users.user-data');
    Route::get('/product/{uid}/getinfo', 'DashboardController@getProductData')->name('products.product-data');
    Route::get('/get-most-sold-products', 'DashboardController@mostSoldProducts')->name('dashboard.most-sold-products');
    Route::get('/get-active-users', 'DashboardController@mostActiveUsers')->name('dashboard.most-active-users');
    Route::get('/vendor-stats', 'DashboardController@vendorStats')->name('dashboard.vendor-stats');
    Route::get('/vendor-stats/{type}', 'DashboardController@vendorStatsType')->name('dashboard.vendor-stats-type');
    Route::get('/vendor-req', 'DashboardController@vendorReq')->name('dashboard.vendor-req');
    Route::get('/sales-of-the-month', 'DashboardController@salesOfTheMonth')->name('dashboard.sales-of-this-month');
    Route::get('/sales-of-the-month-view/{id}', 'DashboardController@salesOfTheMonthView')->name('dashboard.sales-of-this-month-view');
    Route::get('user/change-status/{status}/{id}', 'DashboardController@changeStatus')->name('dashboard.changeStatus');

    // Email
    Route::get('verify-email-setting', 'EmailController@emailVerifySetting')->name('emailVerifySetting');
    Route::post('verify-email-setting', 'EmailController@emailVerifySetting')->middleware(['checkForDemoMode'])->name('emailVerifySetting');

    // Product Setting
    Route::match(['GET', 'POST'], 'product-setting', 'ProductSettingController@general')->name('product.setting.general');
    Route::post('product-setting/inventory', 'ProductSettingController@inventory')->name('product.setting.inventory');
    Route::post('product-setting/vendor', 'ProductSettingController@vendor')->name('product.setting.vendor');

    //Order Setting
    Route::match(['GET', 'POST'], 'order-setting', 'OrderSettingController@index')->name('order.setting.option');

    //Account Setting
    Route::match(['GET', 'POST'], 'account-setting', 'AccountSettingController@index')->name('account.setting.option');

    // downloadable products
    Route::get('/find-downloadable-products-with-ajax', 'ProductController@findDownloadProducts')->name('findDownloadProducts');

    // grant access
    Route::post('/grant-access-with-ajax', 'AdminOrderController@grantAccess')->name('grantAccess');

    // FAQ
    Route::get('faq/all', 'FaqController@all')->name('faq-list');
    Route::get('faq/add', 'FaqController@create')->name('faq-create');
    Route::get('faq/edit/{id}', 'FaqController@edit')->name('faq-edit');
    Route::post('faq/update', 'FaqController@update')->name('faq-update');
    Route::post('faq/store', 'FaqController@store')->name('faq-store');
    Route::post('faq/delete/{id}', 'FaqController@delete')->name('faq-delete');

// Topics
    Route::get('topics/all', 'FaqController@topics_list')->name('topics_list');
    Route::get('topics/add', 'FaqController@create_topic')->name('create_topic');
    Route::post('topics/store', 'FaqController@topics_store')->name('topics_store');
    Route::get('topics/edit/{id}', 'FaqController@topics_edit')->name('topics_edit');
    Route::post('topics/update', 'FaqController@topics_update')->name('topics_update');
    Route::post('topics/delete/{id}', 'FaqController@topics_delete')->name('topics_delete');

// Plans
    Route::get('plan/all', 'PlanController@all')->name('plan-all');
    Route::get('plan/add', 'PlanController@create')->name('plan-create');
    Route::post('plan/store', 'PlanController@store')->name('plan-store');
    Route::get('plan/edit/{id}', 'PlanController@edit')->name('plan-edit');
    Route::post('plan/update', 'PlanController@update')->name('plan-update');
    Route::post('plan/delete/{id}', 'PlanController@delete')->name('plan-delete');


    /**
     * Test routes
     */

    Route::get('user/verify/{token}', 'UserController@verification')->name('users.verify');

    // Get users by search key
    Route::get('find-users-with-ajax', 'UserController@findUser')->name('find.users.ajax');

    // Get vendors by search key
    Route::get('find-vendors-with-ajax', 'VendorController@findVendor');


    // Import/Exports
    Route::get('/imports', [ImportController::class, 'index'])->name('epz.imports');
    Route::match(['GET', 'POST'], '/import/products', [ImportController::class, 'productImport'])->name('epz.import.products');

    // Export
    Route::get('/exports', [ExportController::class, 'index'])->name('epz.exports');
    Route::match(['GET', 'POST'], '/export/products', [ExportController::class, 'productExport'])->name('epz.export.products');

    Route::get('/find-currency-in-ajax', 'CurrencyController@findCurrencyAjaxQuery')->name('findCurrencyAjax');
    Route::get('/find-currency-course-in-ajax', 'CurrencyController@findCurrencyCourseAjaxQuery')->name('findCurrencyCourseAjax');

    Route::post('/batch/delete', 'BatchController@destroy')->name('admin.batch_delete');
});

Route::group(['middleware' => ['isLoggedIn']], function () {
    Route::get('files/download/{id}', 'FilesController@downloadAttachment');
    Route::post('change-lang', 'DashboardController@switchLanguage')->middleware(['checkForDemoMode']);

    Route::get('is-valid-file-size', 'FilesController@isValidFileSize');
});


Route::get('/find-products-in-ajax', 'ProductController@findProductAjaxQuery')->name('findProductsAjax');
Route::get('/find-tags-in-ajax', 'ProductController@findTagsAjaxQuery')->name('findTagsAjax');

// Test Routes
Route::get('/product/{code}/json', 'ProductController@productJson');

//Message
Route::group(['middleware' => ['isLoggedIn']], function () {

Route::get('message', 'MessageController@index')->name('message.all');

Route::get('/emails', [MessageController::class, 'index'])->name('emails.index');
Route::get('/emails/vendor', [MessageController::class, 'emailVendor'])->name('emails.vendor');
Route::get('/emails/users', [MessageController::class, 'userAll'])->name('emails.users');
Route::get('/emails/vendors', [MessageController::class, 'vendorAll'])->name('message.vendors');
Route::get('/emails/template', [MessageController::class, 'emailTemplate'])->name('emails.template');
Route::get('/emails/sent', [MessageController::class, 'sent'])->name('emails.sent');
Route::get('/emails/{id}', [MessageController::class, 'show'])->name('emails.show');
Route::get('/email/create', [MessageController::class, 'create'])->name('email.create');
Route::post('/message', [MessageController::class, 'store'])->name('message.store');
Route::post('/message/vendor-create', [MessageController::class, 'vendorStore'])->name('message.vendor.create');
Route::post('/message/users', [MessageController::class, 'sendAll'])->name('message.user.all');
Route::post('/message/vendors', [MessageController::class, 'sendVedorAll'])->name('message.vendor.all');
Route::get('/emails/{id}/edit', [MessageController::class, 'edit'])->name('emails.edit');
Route::patch('/emails/{id}', [MessageController::class, 'update'])->name('emails.update');
Route::delete('/emails/{id}', [MessageController::class, 'destroy'])->name('emails.destroy');

//Policy

    Route::get('/policy', [PolicyController::class, 'index'])->name('policy.index');
    Route::get('/policy/create', [PolicyController::class, 'create'])->name('policy.create');
    Route::post('/policy/store', [PolicyController::class, 'store'])->name('policy.store');
    Route::get('/policy/{id}/edit', [PolicyController::class, 'edit'])->name('policy.edit');
    Route::post('/policy/{id}', [PolicyController::class, 'update'])->name('policy.update');
    Route::get('/policy/{id}', [PolicyController::class, 'show'])->name('policy.show');
    Route::delete('/policy/{id}', [PolicyController::class, 'delete'])->name('policy.delete');
});

Route::group(['middleware' => ['isLoggedIn', 'super_admin']], function () {

    // show/hide geolocation menu
    Route::get('/toggle-show-menu-location', [GeoLocationController::class, 'toggleShowMenuLocation'])->name('toggle.shipping.location');

});
Route::group(['middleware' => ['auth', 'locale', 'super_admin']], function () {

    Route::get('vendor/verified', 'VendorController@vendorVerified')->name('admin.vendor.verified');
    Route::post('/{id}/id/verify', 'VendorController@idVerify')->name('update.vendor.id.verify');
    Route::post('/{id}/phone/verify', 'VendorController@phoneVerify')->name('update.vendor.phone.verify');
    Route::post('/{id}/address/verify', 'VendorController@addressVerify')->name('update.vendor.address.verify');
    Route::post('/{id}/id/not/verify', 'VendorController@idNotVerify')->name('update.vendor.id.notverify');
    Route::post('/{id}/phone/not/verify', 'VendorController@phoneNotVerify')->name('update.vendor.phone.notverify');
    Route::post('/{id}/address/not/verify', 'VendorController@addressNotVerify')->name('update.vendor.address.notverify');
    Route::post('/{id}/certifikate_l/verify', 'VendorController@certifikateVerify')->name('update.vendor.certifikate_l.verify');
    Route::post('/{id}/property_tax_receipt/verify', 'VendorController@taxVerify')->name('update.vendor.property_tax_receipt.verify');
    Route::post('/{id}/irs_ein/verify', 'VendorController@einVerify')->name('update.vendor.irs_ein.verify');
    Route::post('/{id}/certifikate_l/not/verify', 'VendorController@certifikateNotVerify')->name('update.vendor.certifikate_l.notverify');
    Route::post('/{id}/property_tax_receipt/not/verify', 'VendorController@taxNotVerify')->name('update.vendor.property_tax_receipt.notverify');
    Route::post('/{id}/irs_ein/not/verify', 'VendorController@einNotVerify')->name('update.vendor.irs_ein.notverify');

    Route::post('/vendors/restore/{id}', 'VendorController@restoreSeller')->name('admin.vendor.restore');

    //Brand Verify
    Route::post('/{id}/brand/verify', 'BrandController@brandVerify')->name('admin.brand.verify');
    Route::post('/{id}/brand/not/verify', 'BrandController@brandNotVerify')->name('admin.brand.notverify');

    //Brand Request
    Route::post('/{id}/brand/request', 'BrandController@brandRequestYes')->name('admin.brand.request');
    Route::post('/{id}/brand/request-not', 'BrandController@brandRequestNot')->name('admin.brand.request.not');



});

Route::get('premium-tools', 'PremiumToolsController@index')->name('admin.premium.tools');
Route::get('/premium-tools/create', 'PremiumToolsController@create')->name('admin.premium.tools.create');
Route::post('/premium-tools/store', 'PremiumToolsController@store')->name('admin.premium.tools.store');
Route::get('/premium-tools/{id}/edit', 'PremiumToolsController@edit')->name('admin.premium.tools.edit');
Route::post('/premium-tools/{id}', 'PremiumToolsController@update')->name('admin.premium.tools.update');
Route::get('/premium-tools/{id}', 'PremiumToolsController@show')->name('admin.premium.tools.show');
Route::delete('/premium-tools/{id}', 'PremiumToolsController@delete')->name('admin.premium.tools.delete');
Route::get('premium-tool-transactions', 'TransactionController@indexPremiumToolTransaction')->name('premium.tool.transaction.index');