<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DisputeController as AdminDisputeController;
use App\Http\Controllers\Admin\MerchantVerificationController as AdminMerchantController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Buyer\HomeController as BuyerHomeController;
use App\Http\Controllers\Buyer\OrderController as BuyerOrderController;
use App\Http\Controllers\Merchant\DashboardController as MerchantDashboardController;
use App\Http\Controllers\Merchant\OfferController as MerchantOfferController;
use App\Http\Controllers\Merchant\OrderController as MerchantOrderController;
use App\Http\Controllers\Merchant\VerificationController as MerchantVerificationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SisaRasa
|--------------------------------------------------------------------------
*/

// Redirect root to explore/buyer home
Route::get('/', function () {
    return redirect()->route('buyer.home');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Public Buyer exploration
Route::get('/explore', [BuyerHomeController::class, 'index'])->name('buyer.home');
Route::get('/offers/{offer}', [BuyerHomeController::class, 'show'])->name('buyer.offers.show');

// Buyer Protected routes
Route::middleware(['auth', 'active.user', 'role:buyer'])->prefix('buyer')->as('buyer.')->group(function () {
    Route::get('/orders', [BuyerOrderController::class, 'index'])->name('orders.index');
    Route::post('/offers/{offer}/checkout', [BuyerOrderController::class, 'checkout'])->name('orders.checkout');
    Route::get('/orders/{order}/ticket', [BuyerOrderController::class, 'ticket'])->name('orders.ticket');
    Route::post('/orders/{order}/cancel', [BuyerOrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/review', [BuyerOrderController::class, 'storeReview'])->name('orders.review');
    Route::post('/orders/{order}/dispute', [BuyerOrderController::class, 'storeDispute'])->name('orders.dispute');
});

// Merchant Protected routes
Route::middleware(['auth', 'active.user', 'role:merchant'])->prefix('merchant')->as('merchant.')->group(function () {
    Route::get('/dashboard', [MerchantDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [MerchantDashboardController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile', [MerchantDashboardController::class, 'updateProfile'])->name('profile.update');

    // Offers Management
    Route::get('/offers', [MerchantOfferController::class, 'index'])->name('offers.index');
    Route::middleware('merchant.approved')->group(function () {
        Route::get('/offers/create', [MerchantOfferController::class, 'create'])->name('offers.create');
        Route::post('/offers', [MerchantOfferController::class, 'store'])->name('offers.store');
        Route::get('/offers/{offer}/edit', [MerchantOfferController::class, 'edit'])->name('offers.edit');
        Route::put('/offers/{offer}', [MerchantOfferController::class, 'update'])->name('offers.update');
        Route::post('/offers/{offer}/toggle', [MerchantOfferController::class, 'toggleStatus'])->name('offers.toggle');
        Route::delete('/offers/{offer}', [MerchantOfferController::class, 'destroy'])->name('offers.destroy');
    });

    // Pickup Verification Terminal
    Route::get('/verify', [MerchantVerificationController::class, 'index'])->name('verify.index');
    Route::post('/verify/{order}/pickup', [MerchantVerificationController::class, 'confirmPickup'])->name('verify.pickup');
    Route::post('/verify/{order}/no-show', [MerchantVerificationController::class, 'markNoShow'])->name('verify.no-show');

    // Orders & Revenue Recap
    Route::get('/orders', [MerchantOrderController::class, 'index'])->name('orders.index');
});

// Admin Protected routes
Route::middleware(['auth', 'active.user', 'role:admin'])->prefix('admin')->as('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Merchant verification center
    Route::get('/merchants', [AdminMerchantController::class, 'index'])->name('merchants.index');
    Route::get('/merchants/{merchant}', [AdminMerchantController::class, 'show'])->name('merchants.show');
    Route::post('/merchants/{merchant}/status', [AdminMerchantController::class, 'updateStatus'])->name('merchants.status');

    // User management (active/suspended)
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/toggle', [AdminUserController::class, 'toggleStatus'])->name('users.toggle');

    // Dispute management center
    Route::get('/disputes', [AdminDisputeController::class, 'index'])->name('disputes.index');
    Route::get('/disputes/{dispute}', [AdminDisputeController::class, 'show'])->name('disputes.show');
    Route::post('/disputes/{dispute}/resolve', [AdminDisputeController::class, 'resolve'])->name('disputes.resolve');

    // Categories management
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::post('/categories/{category}/toggle', [AdminCategoryController::class, 'toggleStatus'])->name('categories.toggle');

    // System configurations
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
});
