<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Site\ContactUsController;
use App\Http\Controllers\Site\PolicyController;
use App\Http\Controllers\Site\StripeController;

/*
|--------------------------------------------------------------------------
| Site Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// homepage
Route::group(['prefix' => LocalizationService::locale(), 'middleware' => ['locale']], function () {
    Route::get('/', 'SiteController@index')->name('site.index');
    Route::post('review/pagination/fetch', 'SiteController@fetch')->name('fetch.review');
    Route::post('change-language', 'DashboardController@switchLanguage')->middleware(['checkForDemoMode']);

    Route::get('shop/{alias}', 'SellerController@index')->name('site.shop');
    Route::get('shop/profile/{alias}', 'SellerController@vendorProfile')->name('site.shop.profile');

    // login register
    Route::get('login', 'LoginController@login');
    Route::get('customer/sign-up', 'LoginController@signUpView')->name('site.signUpView');
    Route::get('customer/sign-in', 'LoginController@signInView')->name('site.signInView');
    Route::get('seller/sign-up', 'LoginController@signUpSellerView')->name('site.signUpSellerView');
    Route::get('seller/sign-in', 'LoginController@signInSellerView')->name('site.signInSellerView');
    Route::get('user/login', 'LoginController@login')->name('site.login');
    Route::post('authenticate', 'LoginController@authenticate')->name('site.authenticate');
    Route::post('authenticate/seller', 'LoginController@authenticateSeller')->name('site.authenticate.seller');
    Route::get('user-verify/{token}/{from?}', 'LoginController@verification')->name('site.verify');
    Route::get('user-verification/{otp}', 'LoginController@verifyByOtp');
    Route::post('sign-up-store', 'LoginController@signUp')->name('site.signUpStore');
    Route::get('user/logout', 'LoginController@logout')->name('site.logout');
    Route::get('check-email-existence/{email}', 'LoginController@checkEmailExistence');
    Route::get('sign-up-email', 'LoginController@emailSignup')->name('site.emailSignup');
    Route::post('sign-up-email/store', 'LoginController@emailStore')->name('site.emailStore');
    Route::post('resend-verification-code', 'LoginController@resendUserVerificationCode');
    Route::get('customer/otp', 'LoginController@otpForm')->name('site.customer.otp');
    Route::post('customer-verify/otp', 'LoginController@otpVerification')->name('site.customer.otpVerify');


    // Password reset
    Route::get('password/resets/{token}', 'LoginController@showResetForm')->name('site.password.reset');
    Route::post('password/resets', 'LoginController@setPassword')->name('site.password.resets');
    Route::post('password/email', 'LoginController@sendResetLinkEmail')->name('site.login.sendResetLink');
    Route::get('password/reset', 'LoginController@reset')->name('login.reset.site');
    Route::get('password/reset-otp', 'LoginController@resetOtp')->name('reset.otp.site');
//    Route::get('password/reset-otp/{token}', 'LoginController@resetOtp')->name('site.reset.otp');
    Route::get('verification/otp', 'LoginController@verificationOtp')->name('site.verification.otp');
    // Check valid mail
    Route::get('valid-mail/{mail}', 'LoginController@validMail')->name('site.valid_mail');

    // Seller register
    Route::get('seller/seller-sign-up', 'RegisteredSellerController@showSignUpForm')->name('site.seller.signUp');
    Route::get('seller/register-information', 'RegisteredSellerController@showInformation')->name('site.seller.information');
//    Route::post('seller/sign-up-store', 'RegisteredSellerController@signUp')->name('site.seller.signUpStore');
    Route::get('seller/otp', 'RegisteredSellerController@otpForm')->name('site.seller.otp');
    Route::get('seller/resend-otp/{email?}', 'RegisteredSellerController@resendVerificationCode')->name('site.seller.resend-otp');
    Route::get('seller-verify/{token}', 'RegisteredSellerController@verification')->name('site.seller.verify');
    Route::post('seller-verify/otp', 'RegisteredSellerController@otpVerification')->name('site.seller.otpVerify');
    Route::post('seller/tax-num-verify', 'RegisteredSellerController@verifyTaxNum')->name('site.seller.taxNumVerify');

    // Review
    Route::post('site/review/filter', 'SiteController@filterReview');
    Route::post('site/review/search', 'SellerController@searchReview');

    // product
    Route::get('products/{slug}', 'SiteController@productDetails')->name('site.productDetails');
    Route::get('products/{slug}/viewed', 'SiteController@recordProductViewed')->name('site.recordProductViewed');

    // Blog
    Route::get('blogs/{value?}', 'SiteController@allBlogs')->name('blog.all');
    Route::get('blog/search', 'SiteController@blogSearch')->name('blog.search');
    Route::get('blog/details/{slug}', 'SiteController@blogDetails')->name('blog.details');
    Route::get('blog-category/{id}', 'SiteController@blogCategory')->name('blog.category');

    // Brands
    Route::get('brand/{id}/products', 'SiteController@brandProducts')->name('site.brandProducts');

    Route::middleware(['auth.redirect'])->group(function () {
    // cart
    Route::get('carts', 'CartController@index')->name('site.cart');
    Route::post('cart-store', 'CartController@store')->name('site.addCart');
    Route::post('cart-reduce-qty', 'CartController@reduceQuantity')->name('site.cartReduceQuantity');
    Route::post('cart-delete', 'CartController@destroy')->name('site.delete');
    Route::post('cart-selected-delete', 'CartController@destroySelected');
    Route::post('cart-selected-store', 'CartController@storeSelected');
    Route::post('cart-all-delete', 'CartController@destroyAll');
    Route::post('cart-select-shipping', 'CartController@selectShipping');
    });
    // Order
    Route::post('order', 'OrderController@store')->middleware(['checkGuest'])->name('site.orderStore');
    Route::get('order-confirm/{reference}', 'OrderController@confirmation')->name('site.orderConfirm');
    Route::get('order-paid', 'OrderController@orderPaid')->name('site.orderpaid');
    Route::post('order-get-shipping-tax', 'OrderController@getShippingTax')->name('site.orderTaxShipping');

    // Check Out
    Route::get('checkout', 'OrderController@checkOut')->middleware(['checkGuest'])->name('site.checkOut');

    // Payment
    Route::get('/payment', 'StripeController@createOrderPayment');
    Route::post('/payment/process', 'StripeController@processPayment');

    // check coupon
    Route::post('check-coupon', 'CartController@checkCoupon')->name('site.checkCoupon');
    Route::post('delete-coupon', 'CartController@deleteCoupon')->name('site.deleteCoupon');

    // search
    Route::get('search-products', 'SiteController@search')->name('site.productSearch');

    // userSearch
    Route::post('get-search-data', 'SiteController@getSearchData')->name('site.searchData');

    // compare
    Route::get('/compare', 'CompareController@index')->name('site.compare');
    Route::post('/compare-store', 'CompareController@store')->name('site.addCompare');
    Route::post('/compare-delete', 'CompareController@destroy')->name('site.compareDestroy');

    // Track order
    Route::get('/track-order', 'OrderController@track')->name('site.trackOrder');

    // Quick View
    Route::get('product/quick-view/{id}', 'SiteController@quickView')->name('quickView');

    // Notification
    Route::view('user/notification', 'site.notification.notification');

    Route::get('user/order-manage', 'OrderController@orderManage')->name('site.orderManage');
    // be a seller
    Route::get('seller/be-a-seller', 'BeASellerController@beSeller')->name('site.seller.beASeller');
    Route::get('seller/seller-registration', 'BeASellerController@sellerRegistration')->name('site.seller-registration');

    // coupon
    Route::get('/coupon', 'SiteController@coupon');

    // shipping
    Route::get('/get-shipping', 'SiteController@getShipping');

    //downloadable link
    Route::get('/download', 'SiteController@download')->name('site.downloadProduct');

    // Pages
    Route::get('page/{slug}', 'SiteController@page')->name('site.page');

    Route::get('/get-component-product', 'SiteController@getComponentProduct')->name('ajax-product');

    //load more products
    Route::get('/load-more-products', 'SiteController@loadMoreProducts')->name('load-more-products');

    //all categories
    Route::get('/categories', 'SiteController@allCategories')->name('all.categories');
});

// login or register by google
Route::get('login/google', 'LoginController@redirectToGoogle')->name('login.google');
Route::get('login/google/callback', 'LoginController@handelGoogleCallback')->name('google');

// login or register by facebook
Route::get('login/facebook', 'LoginController@redirectToFacebook')->name('login.facebook');
Route::get('login/facebook/callback', 'LoginController@handelFacebookCallback')->name('facebook');

Route::group(['prefix' => LocalizationService::locale(), 'middleware' => ['site.auth', 'locale', 'permission', 'UserRoutePermission']], function () {

    // dashboard
    Route::get('user/dashboard', 'DashboardController@index')->name('site.dashboard');
    Route::get('user/hide-welcome-message', 'DashboardController@removeWelcome');
    // user
    Route::get('user/activity', 'UserController@activity')->name('site.userActivity');
    Route::get('user/profile', 'UserController@edit')->name('site.userProfile');
    Route::post('user/profile/update', 'UserController@update')->name('site.userProfileUpdate');
    Route::get('user/profile/edit-password', 'UserController@editPassword')->name('site.userProfileEditPassword');
    Route::post('user/profile/update-password', 'UserController@updatePassword')->name('site.userProfileUpdatePassword');
    Route::get('user/setting', 'UserController@setting')->name('site.userSetting');
    Route::post('user/delete/', 'UserController@destroy')->name('site.userDelete');
    Route::get('user/orders', 'OrderController@index')->name('site.order');
    Route::get('user/order-details/{reference}', 'OrderController@orderDetails')->name('site.orderDetails');
    Route::get('user/o-detail/{id}', 'OrderController@showDetails')->name('site.show.orderDetails');
    Route::get('user/payment/{reference}', 'OrderController@payment')->name('site.orderPayment');
    Route::get('user/profile/remove-image', 'UserController@removeImage')->name('site.userProfileDelete');
    Route::get('user/invoice/print/{id}', 'OrderController@invoicePrint')->name('site.invoice.print');

    Route::middleware(['auth.redirect'])->group(function () {

        // Wishlist
    Route::get('user/wishlists', 'WishlistController@index')->name('site.wishlist');
    Route::post('user/wishlist/store', 'WishlistController@store')->name('site.wishlistStore');
    Route::post('user/wishlist/delete/{id}', 'WishlistController@destroy')->name('wishlist.destroy');
    });

    // Address
    Route::get('user/addresses', 'AddressController@index')->name('site.address');
    Route::get('user/address/create', 'AddressController@create')->name('site.addressCreate');
    Route::post('user/address/store', 'AddressController@store')->name('site.addressStore');
    Route::get('user/address/edit/{id}', 'AddressController@edit')->name('site.addressEdit');
    Route::post('user/address/update/{id}', 'AddressController@update')->name('site.addressUpdate');
    Route::post('user/address/delete/{id}', 'AddressController@destroy')->name('site.addressDelete');
    Route::post('user/check-default-address', 'AddressController@checkDefault');
    Route::get('user/make-default-address/{id}', 'AddressController@makeDefault')->name('address.makeDefault');

    Route::get('user/downloads', 'DownloadController@index')->name('site.download');


    // review
    Route::post('/site/review/update', 'SiteController@updateReview');
    Route::post('/user/review-store', 'SiteController@reviewStore')->name('site.reviewStore');
    Route::get('/user/reviews', 'ReviewController@index')->name('site.review');
    Route::post('/user/review/delete/{id}', 'ReviewController@destroy')->name('site.review.destroy');
    Route::post('/site/review/destroy', 'SiteController@deleteReview');

    // be a seller request
    Route::get('/user/seller/request-form', 'RegisteredSellerController@showRequestForm')->name('site.seller.request-form');
    Route::post('/seller/request-store', 'RegisteredSellerController@sellerRequestStore')->name('site.seller.requestStore');
});

Route::get('/reset-data', 'ResetDataController@reset');

Route::get('guest/payment/{reference}', 'OrderController@payment')->name('site.orderPayment.guest');
Route::get('guest/order-paid', 'OrderController@orderPaid')->name('site.orderpaid.guest');
Route::get('guest/order-confirm/{reference}', 'OrderController@confirmation')->name('site.orderConfirm.guest');
Route::get('guest/invoice/print/{id}', 'OrderController@invoicePrint')->name('site.invoice.print.guest');

//Contact us
Route::get('/contact_us', [ContactUsController::class, 'index'])->name('contact_us.index');
Route::post('/contact_us', [ContactUsController::class, 'send'])->name('contact_us');
Route::get('/contact_us/create', [ContactUsController::class, 'index'])->name('contact_us.create');
Route::post('/emails', [ContactUsController::class, 'store'])->name('emails.store');

//Wallet user
Route::group(['prefix' => LocalizationService::locale(), 'middleware' => ['site.auth', 'locale', 'UserRoutePermission']], function () {

Route::get('/user/wallet', 'WalletUserController@index')->name('user.wallet');
Route::get('/user/wallet/listTransaction', 'WalletUserController@listTransaction')->name('user.wallet.listTransaction');
Route::get('/user/transfer/', 'WalletUserController@transferForm')->name('user.wallet.transfer.form');
Route::post('/user/transfer/', 'WalletUserController@transfer')->name('user.wallet.transfer');
Route::get('/user/withdrawal/', 'WalletUserController@userWithdrawalIndex')->name('user.withdrawal');
Route::match(['get', 'post'], 'withdrawal/setting', 'WalletUserController@setting')->name('userWithdrawal.setting');
Route::match(['get', 'post'], 'withdraw/money', 'WalletUserController@userWithdrawal')->name('userWithdrawal.money');
});

//Policy
Route::get('/policy', [PolicyController::class, 'index'])->name('policy.site.index');
Route::get('/customers/policies', [PolicyController::class, 'buyers'])->name('policy.site.buyers');
Route::get('/third-parties/policies', [PolicyController::class, 'all'])->name('policy.site.all');
Route::get('/sellers/policies', [PolicyController::class, 'sellers'])->name('policy.site.sellers');
Route::get('/{slug}/policies', [PolicyController::class, 'show'])->name('policy.site.show');
Route::get('/privacy-policy', [PolicyController::class, 'privacyPolicy'])->name('site.privacy.policy');
Route::get('/agreement-policy', [PolicyController::class, 'agreementPolicy'])->name('site.agreement.policy');
Route::get('/withdrawals-policy', [PolicyController::class, 'withdrawalsPolicy'])->name('site.withdrawals.policy');
Route::get('/{slug}/policies/shipping', [PolicyController::class, 'showShipping'])->name('policy.vendor.show');

Route::group(['prefix' => LocalizationService::locale(), 'middleware' => ['site.auth', 'locale']], function () {
    Route::delete('/orders/{id}', 'OrderController@destroy')->name('orders.destroy');

    Route::post('/orders/{id}/receive', 'OrderController@receive')->name('orders.receive');
});

// GeoLocation
Route::get('/change-current-user-location', [App\Http\Controllers\Site\GeoLocationController::class, 'setSessionSelectedGeoLocation'])->name('select.geo.location');
Route::post('/get-location', [App\Http\Controllers\Site\GeoLocationController::class, 'getLocation'])->name('get.location');
Route::get('/get-location-of-name', [App\Http\Controllers\Site\GeoLocationController::class, 'getLocationOfName'])->name('select.geo.location.name');

//Caterogies
Route::get('/categories/load/{locale}', [App\Http\Controllers\Site\CategoryController::class, 'loadParentCategories'])->name('categories.load');
Route::get('/categories/load/{locale}/{parent_id}', [App\Http\Controllers\Site\CategoryController::class, 'loadChildCategories'])->name('categories.load.child');

Route::get('/sliders', [\App\Http\Controllers\Site\SliderController::class, 'index'])->name('sliders.index');

Route::post('seller/sign-up-first', 'RegisteredSellerController@signUpFirst')->name('site.seller.signUpStore.first');
Route::post('seller/sign-up-second', 'RegisteredSellerController@signUpSecond')->name('site.seller.signUpStore.second');
Route::get('currency/getInfo', [\App\Http\Controllers\CurrencyController::class, 'getInfo'])->name('site.currency.info');
