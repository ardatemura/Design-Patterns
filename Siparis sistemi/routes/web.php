<?php
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

// Herkese açık: mağaza ve sepet
Route::get('/', [ShopController::class, 'index']);
Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart/add/{product}', [CartController::class, 'add']);
Route::post('/cart/update/{product}', [CartController::class, 'update']);

// Kimlik doğrulama
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);

// Giriş yapmış müşteri
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'create']);
    Route::post('/checkout', [CheckoutController::class, 'store']);
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success']);
    Route::get('/account/orders', [AccountController::class, 'orders']);
    Route::post('/account/orders/{order}/pay', [AccountController::class, 'pay']);
    Route::post('/account/orders/{order}/cancel', [AccountController::class, 'cancel']);
});

// Yalnızca yönetici
Route::middleware(EnsureAdmin::class)->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::post('/orders/{order}/{action}', [OrderController::class, 'transition'])
        ->whereIn('action', ['pay', 'ship', 'deliver', 'cancel']);

    Route::get('/admin/products', [ProductController::class, 'index']);
    Route::get('/admin/products/create', [ProductController::class, 'create']);
    Route::post('/admin/products', [ProductController::class, 'store']);
    Route::get('/admin/products/{product}/edit', [ProductController::class, 'edit']);
    Route::put('/admin/products/{product}', [ProductController::class, 'update']);
    Route::delete('/admin/products/{product}', [ProductController::class, 'destroy']);

    Route::get('/admin/coupons', [CouponController::class, 'index']);
    Route::post('/admin/coupons', [CouponController::class, 'store']);
    Route::delete('/admin/coupons/{coupon}', [CouponController::class, 'destroy']);
});
