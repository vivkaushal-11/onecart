<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::domain(config('eshopper.customer_domain'))->group(function () {
    Route::get('/', [CustomerController::class, 'home']);
    Route::get('/products', [CustomerController::class, 'products']);
    Route::get('/categories', [CustomerController::class, 'categories']);
    Route::get('/brands', [CustomerController::class, 'brands']);
    Route::post('/cart/add/{product}', [CustomerController::class, 'addToCart']);
    Route::get('/cart', [CustomerController::class, 'cart']);
    Route::post('/cart/clear', [CustomerController::class, 'clearCart']);
    Route::get('/checkout', [CustomerController::class, 'checkout']);
    Route::post('/checkout/pay-now', [CustomerController::class, 'storeOrder']);
    Route::get('/dashboard', [CustomerController::class, 'dashboard']);
    Route::get('/dashboard/orders', [CustomerController::class, 'orders']);
    Route::get('/dashboard/orders/{order}', [CustomerController::class, 'orderDetails']);
    Route::get('/dashboard/transactions', [CustomerController::class, 'transactions']);
    Route::get('/dashboard/profile', [CustomerController::class, 'profile']);
    Route::get('/dashboard/settings', [CustomerController::class, 'settings']);
    Route::get('/login', [CustomerController::class, 'login']);
    Route::get('/sign-up', [CustomerController::class, 'signup']);
    Route::get('/forgot-password', [CustomerController::class, 'forgotPassword']);
    Route::get('/legal/{page}', [CustomerController::class, 'legal']);
    Route::match(['get', 'post'], '/ajax/{action}', [AjaxController::class, 'handle']);
});

Route::get('/', [CustomerController::class, 'home'])->name('customer.home');
Route::get('/products', [CustomerController::class, 'products'])->name('customer.products');
Route::get('/categories', [CustomerController::class, 'categories'])->name('customer.categories');
Route::get('/brands', [CustomerController::class, 'brands'])->name('customer.brands');
Route::post('/cart/add/{product}', [CustomerController::class, 'addToCart'])->name('customer.cart.add');
Route::get('/cart', [CustomerController::class, 'cart'])->name('customer.cart');
Route::post('/cart/clear', [CustomerController::class, 'clearCart'])->name('customer.cart.clear');
Route::get('/checkout', [CustomerController::class, 'checkout'])->name('customer.checkout');
Route::post('/checkout/pay-now', [CustomerController::class, 'storeOrder'])->name('customer.checkout.pay');
Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
Route::get('/dashboard/orders', [CustomerController::class, 'orders'])->name('customer.orders');
Route::get('/dashboard/orders/{order}', [CustomerController::class, 'orderDetails'])->name('customer.orders.show');
Route::get('/dashboard/transactions', [CustomerController::class, 'transactions'])->name('customer.transactions');
Route::get('/dashboard/profile', [CustomerController::class, 'profile'])->name('customer.profile');
Route::get('/dashboard/settings', [CustomerController::class, 'settings'])->name('customer.settings');
Route::get('/login', [CustomerController::class, 'login'])->name('customer.login');
Route::get('/sign-up', [CustomerController::class, 'signup'])->name('customer.signup');
Route::get('/forgot-password', [CustomerController::class, 'forgotPassword'])->name('customer.forgot');
Route::get('/legal/{page}', [CustomerController::class, 'legal'])->name('customer.legal');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::get('/brands', [AdminController::class, 'brands'])->name('brands');
    Route::get('/legal', [AdminController::class, 'legal'])->name('legal');
    Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
});

Route::domain(config('eshopper.admin_domain'))->name('admin.domain.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
});

Route::match(['get', 'post'], '/ajax/{action}', [AjaxController::class, 'handle'])->name('ajax.handle');
