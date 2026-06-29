<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::domain(config('eshopper.customer_domain'))->group(function () {
    Route::get('/', [CustomerController::class, 'home']);
    Route::get('/products', [CustomerController::class, 'products']);
    Route::get('/products/{product}', [CustomerController::class, 'productDetails']);
    Route::get('/categories', [CustomerController::class, 'categories']);
    Route::post('/cart/add/{product}', [CustomerController::class, 'addToCart']);
    Route::patch('/cart/update/{product}', [CustomerController::class, 'updateCart']);
    Route::delete('/cart/remove/{product}', [CustomerController::class, 'removeFromCart']);
    Route::get('/cart', [CustomerController::class, 'cart']);
    Route::post('/cart/clear', [CustomerController::class, 'clearCart']);
    Route::get('/checkout', [CustomerController::class, 'checkout']);
    Route::post('/checkout/pay-now', [CustomerController::class, 'storeOrder']);
    Route::get('/dashboard', [CustomerController::class, 'dashboard']);
    Route::get('/dashboard/orders', [CustomerController::class, 'orders']);
    Route::get('/dashboard/orders/{order}', [CustomerController::class, 'orderDetails']);
    Route::get('/dashboard/profile', [CustomerController::class, 'profile']);
    Route::get('/dashboard/addresses', [CustomerController::class, 'addresses']);
    Route::get('/dashboard/settings', [CustomerController::class, 'settings']);
    Route::get('/login', [CustomerController::class, 'login']);
    Route::get('/sign-up', [CustomerController::class, 'signup']);
    Route::get('/forgot-password', [CustomerController::class, 'forgotPassword']);
    Route::get('/about', [CustomerController::class, 'about']);
    Route::get('/contact', [CustomerController::class, 'contact']);
    Route::get('/faq', [CustomerController::class, 'faq']);
    Route::get('/legal/{page}', [CustomerController::class, 'legal']);
    Route::match(['get', 'post'], '/ajax/{action}', [AjaxController::class, 'handle']);
});

Route::get('/', [CustomerController::class, 'home'])->name('customer.home');
Route::get('/products', [CustomerController::class, 'products'])->name('customer.products');
Route::get('/products/{product}', [CustomerController::class, 'productDetails'])->name('customer.products.show');
Route::get('/categories', [CustomerController::class, 'categories'])->name('customer.categories');
Route::post('/cart/add/{product}', [CustomerController::class, 'addToCart'])->name('customer.cart.add');
Route::patch('/cart/update/{product}', [CustomerController::class, 'updateCart'])->name('customer.cart.update');
Route::delete('/cart/remove/{product}', [CustomerController::class, 'removeFromCart'])->name('customer.cart.remove');
Route::get('/cart', [CustomerController::class, 'cart'])->name('customer.cart');
Route::post('/cart/clear', [CustomerController::class, 'clearCart'])->name('customer.cart.clear');
Route::get('/checkout', [CustomerController::class, 'checkout'])->name('customer.checkout');
Route::post('/checkout/pay-now', [CustomerController::class, 'storeOrder'])->name('customer.checkout.pay');
Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
Route::get('/dashboard/orders', [CustomerController::class, 'orders'])->name('customer.orders');
Route::get('/dashboard/orders/{order}', [CustomerController::class, 'orderDetails'])->name('customer.orders.show');
Route::get('/dashboard/profile', [CustomerController::class, 'profile'])->name('customer.profile');
Route::get('/dashboard/addresses', [CustomerController::class, 'addresses'])->name('customer.addresses');
Route::get('/dashboard/settings', [CustomerController::class, 'settings'])->name('customer.settings');
Route::get('/login', [CustomerController::class, 'login'])->name('customer.login');
Route::get('/sign-up', [CustomerController::class, 'signup'])->name('customer.signup');
Route::get('/forgot-password', [CustomerController::class, 'forgotPassword'])->name('customer.forgot');
Route::get('/about', [CustomerController::class, 'about'])->name('customer.about');
Route::get('/contact', [CustomerController::class, 'contact'])->name('customer.contact');
Route::get('/faq', [CustomerController::class, 'faq'])->name('customer.faq');
Route::get('/legal/{page}', [CustomerController::class, 'legal'])->name('customer.legal');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/orders/pending-payments', [AdminController::class, 'pendingPayments'])->name('orders.pending');
    Route::get('/orders/{order}', [AdminController::class, 'orderDetails'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
    Route::post('/orders/{order}/notes', [AdminController::class, 'storeOrderNote'])->name('orders.notes');
});

Route::domain(config('eshopper.admin_domain'))->name('admin.domain.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
});

Route::match(['get', 'post'], '/ajax/{action}', [AjaxController::class, 'handle'])->name('ajax.handle');
