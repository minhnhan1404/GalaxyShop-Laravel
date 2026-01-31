<?php

use Illuminate\Support\Facades\Route;

// --- Controllers ---
// Front-end
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Front\ProfileController;
use App\Http\Controllers\Front\PageController;
// Auth
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
// Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminproductController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\OrderController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\PayPalController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- CÁC TRANG CÔNG KHAI (KHÔNG CẦN ĐĂNG NHẬP) ---
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/dien-thoai', [PageController::class, 'dienThoai'])->name('dienthoai');
Route::get('/laptop', [PageController::class, 'laptop'])->name('laptop');
Route::get('/tablet', [PageController::class, 'tablet'])->name('tablet');
Route::get('/am-thanh', [PageController::class, 'amThanh'])->name('amthanh');
Route::get('/tin-tuc', [PageController::class, 'tinTuc'])->name('tintuc');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

Route::get('/login', function() { return view('front.auth.login'); })->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.post');

Route::get('/register', function() { return view('front.auth.register'); })->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.post');


// --- CÁC TRANG CẦN ĐĂNG NHẬP (FRONT-END) ---
Route::middleware('auth')->group(function () {
    /*Route::get('/checkout', function() { return view('front.checkout'); })->name('checkout');*/
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
Route::get('/checkout', function() {
    $cart = session()->get('cart', []);
    return view('front.checkout', compact('cart'));
})->name('checkout');

// --- ADMIN ROUTES (Tất cả trong 1 group) ---
Route::prefix('admin')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Product Management
    Route::get('/products', [AdminproductController::class, 'index'])->name('admin.products.index');
    Route::get('/products/create', [AdminproductController::class, 'create'])->name('admin.products.create');
    Route::post('/products', [AdminproductController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{product}/edit', [AdminproductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{product}', [AdminproductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{product}', [AdminproductController::class, 'destroy'])->name('admin.products.destroy');

    // Order Management
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::put('/orders/{order}/update-status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');

});
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/place-order', [OrderController::class, 'placeOrder'])->name('order.place');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');

Route::post('/paypal/create-order', [PayPalController::class, 'createOrder'])->name('paypal.create');
Route::post('/paypal/capture-order', [PayPalController::class, 'captureOrder'])->name('paypal.capture');
