<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\CustomerDashboard;
use App\Http\Controllers\Customer\CustomerInvoiceController;
use App\Http\Controllers\Customer\SearchController;
use App\Http\Controllers\Merchant\MerchantDashboard;
use App\Http\Controllers\Merchant\MerchantMenuController;
use App\Http\Controllers\Merchant\MerchantOrderController;
use App\Http\Controllers\Merchant\MerchantProfileController;
use App\Http\Controllers\RedirectController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/', RedirectController::class);

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'show'])->name('register.form');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/login', [LoginController::class, 'show'])->name('login.form');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.auth');
});

Route::post('/logout', [LogoutController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('merchant')->middleware(['auth','role:merchant'])->name('merchant.')->group(function () {
    Route::get('/dashboard', [MerchantDashboard::class, 'index'])->name('dashboard');

    Route::get('/profile', [MerchantProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [MerchantProfileController::class, 'update'])->name('profile.update');

    Route::resource('menus', MerchantMenuController::class)->except(['show'])->names('menus');

    Route::get('/orders', [MerchantOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [MerchantOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}', [MerchantOrderController::class, 'update'])->name('orders.update');
});

Route::prefix('customer')->middleware(['auth','role:customer'])->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboard::class, 'index'])->name('dashboard');

    Route::get('/search', [SearchController::class, 'index'])->name('search');

    Route::get('/checkout/{merchant}', [CheckoutController::class, 'form'])->name('checkout.form');
    Route::post('/checkout', [CheckoutController::class, 'submit'])->name('checkout.submit');

    Route::get('/invoices/{order}', [CustomerInvoiceController::class, 'show'])->name('invoices.show');
});