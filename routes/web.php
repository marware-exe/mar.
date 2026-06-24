<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register.post');
    Route::get('/verify', [AuthController::class, 'showVerify'])->name('auth.verify');
    Route::post('/verify', [AuthController::class, 'verify'])->name('auth.verify.post');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('auth.forgot-password');
    Route::post('/forgot-password', [AuthController::class, 'sendPasswordResetCode'])->name('auth.forgot-password.post');
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('auth.reset-password');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('auth.reset-password.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');



// Frontend Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::post('/products/{product}/subscribe', [\App\Http\Controllers\StockSubscriptionController::class, 'store'])->name('products.subscribe');

// Wishlist
Route::get('/wishlist', [ProductController::class, 'wishlistIndex'])->name('wishlist.index');
Route::post('/wishlist/{product}', [ProductController::class, 'wishlistToggle'])->name('wishlist.toggle');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{productId}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{productId}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/promo/apply', [CartController::class, 'applyPromo'])->name('cart.promo.apply');

// Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'uploadAvatar'])->name('profile.avatar');
    Route::delete('/profile/delete', [ProfileController::class, 'deleteAccount'])->name('profile.delete');
    
    // Addresses
    Route::post('/profile/addresses', [ProfileController::class, 'storeAddress'])->name('profile.addresses.store');
    Route::delete('/profile/addresses/{address}', [ProfileController::class, 'destroyAddress'])->name('profile.addresses.destroy');

    // Reviews
    Route::post('/products/{product}/review', [ProductController::class, 'storeReview'])->name('reviews.store');
});

// Order Tracking (Supports guest & logged-in via tracking number)
Route::get('/orders/track', [ProfileController::class, 'trackOrderForm'])->name('orders.track.form');
Route::get('/orders/track/{tracking_number}', [ProfileController::class, 'trackOrder'])->name('orders.track');

//mail
use Illuminate\Support\Facades\Mail;

Route::get('/test-email', function () {
    Mail::raw('Laravel SMTP is working!', function ($message) {
        $message->to('parkmicha443@gmail.com')
                ->subject('SMTP Test');
    });

    return 'Email sent!';
});

Route::middleware(['auth', 'verified'])->group(function () {
    //
});