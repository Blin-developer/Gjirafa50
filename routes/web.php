<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Root redirect
Route::get('/', fn() => redirect()->route('products.index'));

// Language Switcher
Route::get('language/{locale}', function ($locale) {
    if (in_array($locale, ['sq', 'en'], true)) {
        session()->put('locale', $locale);
        app()->setLocale($locale);
    }

    return redirect()->back();
})->name('language.switch');

// ── Static informational pages (public) ──────────────────────────────────────
Route::get('info/about',        [PageController::class, 'about'])->name('page.about');
Route::get('info/payments',     [PageController::class, 'payments'])->name('page.payments');
Route::get('info/technical',    [PageController::class, 'technical'])->name('page.technical');
Route::get('info/transport',    [PageController::class, 'transport'])->name('page.transport');
Route::get('info/orders-faq',   [PageController::class, 'ordersFaq'])->name('page.orders-faq');
Route::get('info/terms',        [PageController::class, 'terms'])->name('page.terms');
Route::get('info/best-price',   [PageController::class, 'bestPrice'])->name('page.best-price');
Route::get('info/privacy',      [PageController::class, 'privacy'])->name('page.privacy');

// ── Authenticated profile page ────────────────────────────────────────────────
Route::middleware('auth')->get('profile', [PageController::class, 'profile'])->name('profile.show');

// Authentication Routes
Route::get('login',         [AuthController::class, 'showLogin'])->name('login');
Route::post('login',        [AuthController::class, 'login']);
Route::get('register',      [AuthController::class, 'showRegister'])->name('register');
Route::post('register',     [AuthController::class, 'register']);
Route::post('logout',       [AuthController::class, 'logout'])->name('logout');

// Email Verification
Route::get('email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
    ->middleware('signed')
    ->name('verification.verify');
Route::post('email/resend', [AuthController::class, 'resendVerification'])->name('verification.resend');

// Password Reset
Route::get('forgot-password',   [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('forgot-password',  [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('reset-password',   [AuthController::class, 'resetPassword'])->name('password.update');

// Admin 2FA
Route::middleware('auth')->group(function () {
    Route::get('admin/verify-2fa',  [AuthController::class, 'show2FA'])->name('admin.2fa.show');
    Route::post('admin/verify-2fa', [AuthController::class, 'verify2FA'])->name('admin.2fa.verify');
});

// Guest & Admin readable list
Route::get('products',              [ProductController::class, 'index'])->name('products.index');
Route::get('products/search',       [ProductController::class, 'search'])->name('products.search');
Route::get('products/live-search',  [ProductController::class, 'liveSearch'])->name('products.live-search');

// Authenticated ADMIN ONLY routes (CRUD management) - Declare static 'create' first!
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('products/create',           [ProductController::class, 'create'])->name('products.create');
    Route::post('products',                 [ProductController::class, 'store'])->name('products.store');
    Route::get('products/{product}/edit',   [ProductController::class, 'edit'])->name('products.edit');
    Route::put('products/{product}',        [ProductController::class, 'update'])->name('products.update');
    Route::delete('products/{product}',     [ProductController::class, 'destroy'])->name('products.destroy');
});

// Wildcard routes must be defined AFTER static routes
Route::get('products/{product}',    [ProductController::class, 'show'])->name('products.show');

// Wishlist (session-based)
Route::get('wishlist',                      [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('wishlist/clear',               [WishlistController::class, 'clear'])->name('wishlist.clear');
Route::post('wishlist/{product}/toggle',    [WishlistController::class, 'toggle'])->name('wishlist.toggle');
Route::delete('wishlist/{product}',         [WishlistController::class, 'destroy'])->name('wishlist.destroy');

// Cart (session-based)
Route::get('cart',                          [CartController::class, 'index'])->name('cart.index');
Route::post('cart/clear',                   [CartController::class, 'clear'])->name('cart.clear');
Route::post('cart/{product}',               [CartController::class, 'add'])->name('cart.add');
Route::patch('cart/{product}',              [CartController::class, 'update'])->name('cart.update');
Route::delete('cart/{product}',             [CartController::class, 'destroy'])->name('cart.destroy');

// Checkout & Orders (authenticated)
Route::middleware('auth')->group(function () {
    Route::get('checkout',                  [CheckoutController::class, 'showCheckout'])->name('checkout');
    Route::post('checkout',                 [CheckoutController::class, 'processCheckout'])->name('checkout.process');
    Route::get('checkout/{order}/success',  [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

    Route::get('orders',                    [OrderController::class, 'myOrders'])->name('orders.index');
    Route::get('orders/{order}',            [OrderController::class, 'show'])->name('orders.show');
    Route::get('orders/{order}/invoice',    [OrderController::class, 'downloadInvoice'])->name('orders.invoice');
});

// Admin Order Management
Route::middleware(['auth', 'admin', 'admin.2fa'])->prefix('admin')->group(function () {
    Route::get('orders',                    [OrderController::class, 'adminIndex'])->name('admin.orders.index');
    Route::delete('orders/{order}',         [OrderController::class, 'adminDestroy'])->name('admin.orders.destroy');
    Route::get('orders/{order}',            [OrderController::class, 'adminShow'])->name('admin.orders.show');
    Route::patch('orders/{order}/status',   [OrderController::class, 'adminUpdateStatus'])->name('admin.orders.updateStatus');
    Route::get('orders/{order}/invoice',    [OrderController::class, 'adminDownloadInvoice'])->name('admin.orders.invoice');
    Route::post('orders/{order}/resend-email', [OrderController::class, 'adminResendEmail'])->name('admin.orders.resendEmail');

    // Admin User Management
    Route::get('users',                     [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::delete('users/{user}',           [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
});
