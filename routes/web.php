<?php

use App\Http\Controllers\Frontend\AdminDashboardController;
use App\Http\Controllers\Frontend\Auth\AuthController;
use App\Http\Controllers\Frontend\Auth\FacebookController;
use App\Http\Controllers\Frontend\Auth\GoogleController;
use App\Http\Controllers\Frontend\Auth\OtpVerifyController;
use App\Http\Controllers\Frontend\Orders\CheckoutController;
use App\Http\Controllers\Frontend\Orders\OrderController;
use App\Http\Controllers\Frontend\CustomerController;
use App\Http\Controllers\Frontend\Orders\ManageOrderController;
use App\Http\Controllers\Frontend\Payments\StripeWebhookController;
use App\Http\Controllers\Frontend\ShirtController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Frontend\ViewController;
use Illuminate\Support\Facades\Route;

/**
 ** basic routes
 **/

// Route::get('/', function () {
//     return view('pages.home.home');
// })->name('homePage');

// Route::get('', function () {
//     return view('pages.auth.otp-verify');
// })->name('optVerifyPage');

Route::get('/otp/check', [OtpVerifyController::class, 'otpCheck'])->name('optVerifyPage');
Route::post('/otp/verify', [OtpVerifyController::class, 'verify'])->name('otp.verify');
Route::post('/otp/resend', [OtpVerifyController::class, 'resend'])->name('otp.resend');




/**
 ** Route from Controller
 **/

Route::controller(AuthController::class)->group(function () {

    Route::get('register', 'registerForm')->name('registerPage');
    Route::post('register-save', 'register')->name('registerSave');
    Route::get('login', 'loginForm')->name('loginPage');
    Route::post('login-check',  'login')->name('loginCheck');
    Route::get('logout',  'logout')->name('logout');
});


Route::controller(GoogleController::class)->group(function () {
    Route::get('/auth/google/redirect', 'getGoogleRequest')->name('getRequest');
    Route::get('/auth/google/callback', 'returnGoogleRequest')->name('returnRequest');
});

Route::controller(FacebookController::class)->group(function () {
    Route::get('/auth/facebook/redirect', 'getFacebookRequest')->name('getFacebookRequest');
    Route::get('/auth/facebook/callback', 'returnFacebookRequest')->name('returnFacebookRequest');
});



Route::controller(ShirtController::class)->group(function () {
    Route::get('/', 'getShirtsUser')->name('homePage');
});

Route::controller(ShopController::class)->group(function () {
    Route::get('/shop', 'getShirtsShop')->name('shopPage');
    Route::get('shop/cart', 'getCartPage')->name('cartPage');
});

Route::controller(CheckoutController::class)->group(function () {
    Route::get('shop/checkout', 'getCheckoutPage')->name('checkoutPage');
});

Route::post('shop/checkout', [OrderController::class, 'store'])->name('checkoutSubmit');
Route::get('shop/checkout/stripe/return', [OrderController::class, 'stripeReturn'])->name('stripe.return');
Route::get('shop/checkout/stripe/cancel', [OrderController::class, 'stripeCancel'])->name('stripe.cancel');
Route::post('payments/stripe/webhook', [StripeWebhookController::class, 'handle'])->name('stripe.webhook');


Route::get('/about', [ViewController::class, 'index'])->name('aboutPage');



Route::prefix('admin')->middleware('isAuthenticated:admin')->group(function () {
    // Route::view('/dashboard', 'admin.layout.pages.dashboard')->name('admin');
    Route::get('/dashboard', [AdminDashboardController::class, 'manageDashStats'])->name('admin');
    Route::get('/product', [ShirtController::class, 'getShirtsAdmin'])->name('products');
    Route::get('/product/{id}/edit', [ShirtController::class, 'edit'])->name('product.edit');
    Route::get('/orders', [ManageOrderController::class, 'manageOrders'])->name('product.manageOrders');
    Route::get('/{id}/orders-details', [ManageOrderController::class, 'orderDetails'])->name('product.orderDetails');
    Route::patch('/orders/{id}/status', [ManageOrderController::class, 'updateStatus'])->name('admin.orders.status');
    // Route::get('/product/{id}/edit', [ShirtController::class, 'edit'])->name('product.edit');
    Route::post('/product/{id}/update', [ShirtController::class, 'update'])->name('product.update');
    Route::get('/product/delete/{id}', [ShirtController::class, 'delete'])->name('product.delete');
});

Route::prefix('customer')->middleware('isAuthenticated:customer')->controller(CustomerController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('customer.dashboard');
    Route::get('/orders', 'orders')->name('customer.orders');
    Route::get('/orders/status/{status}', 'ordersByStatus')->name('customer.orders.status');
    Route::get('/orders/{id}', 'orderDetails')->name('customer.orders.show');
    Route::get('/settings', 'settings')->name('customer.settings');
    Route::post('/settings/profile', 'updateProfile')->name('customer.settings.profile');
    Route::post('/settings/password', 'updatePassword')->name('customer.settings.password');
});

Route::post('/product/item/insert', [ShirtController::class, 'insert']);

Route::fallback(function () {
    return view("error.404");
});
