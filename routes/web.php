<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\ProductVariantController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\PosSettingController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Pengalihan dashboard sesuai role
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Dashboard Admin
Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.dashboard');

// Dashboard Kasir
Route::get('/kasir/dashboard', [DashboardController::class, 'kasir'])
    ->middleware(['auth', 'role:kasir'])
    ->name('kasir.dashboard');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('expenses', ExpenseController::class);
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/pos-settings', [PosSettingController::class, 'index'])->name('pos-settings.index');
    Route::get('/pos-settings/identity', [PosSettingController::class, 'identity'])->name('pos-settings.identity');
    Route::put('/pos-settings', [PosSettingController::class, 'update'])->name('pos-settings.update');
    Route::put('/pos-settings/identity', [PosSettingController::class, 'updateIdentity'])->name('pos-settings.identity.update');
    Route::post('/customers/{id}/activate-member', [CustomerController::class, 'activateMember'])->name('customers.activate-member');
    Route::resource('customers', CustomerController::class);
    Route::get('/payment-methods', [PaymentMethodController::class, 'index'])->name('payment-methods.index');
    Route::post('/payment-methods', [PaymentMethodController::class, 'store'])->name('payment-methods.store');
    Route::put('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'update'])->name('payment-methods.update');
    Route::delete('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'destroy'])->name('payment-methods.destroy');
    Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions.index');
    Route::post('/promotions', [PromotionController::class, 'store'])->name('promotions.store');
    Route::put('/promotions/{promotion}', [PromotionController::class, 'update'])->name('promotions.update');
    Route::delete('/promotions/{promotion}', [PromotionController::class, 'destroy'])->name('promotions.destroy');
    Route::get('/products/{product}/variants', [ProductVariantController::class, 'index'])->name('products.variants.index');
    Route::post('/products/{product}/variants', [ProductVariantController::class, 'store'])->name('products.variants.store');
    Route::put('/products/{product}/variants/{variant}', [ProductVariantController::class, 'update'])->name('products.variants.update');
    Route::delete('/products/{product}/variants/{variant}', [ProductVariantController::class, 'destroy'])->name('products.variants.destroy');
    Route::put('/products/{product}/variants/{variant}/options/{option}', [ProductVariantController::class, 'updateOption'])->name('products.variants.options.update');
    Route::delete('/products/{product}/variants/{variant}/options/{option}', [ProductVariantController::class, 'destroyOption'])->name('products.variants.options.destroy');
});

// Transaksi baru hanya untuk Kasir
Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
});

// Riwayat, detail, dan PDF untuk Admin maupun Kasir
Route::middleware(['auth', 'role:admin,kasir'])->group(function () {
    Route::get('/transactions/history', [TransactionController::class, 'history'])->name('transactions.history');
    Route::post('/transactions/{transaction}/refund', [TransactionController::class, 'refund'])->name('transactions.refund');
    Route::post('/transactions/{transaction}/void', [TransactionController::class, 'void'])->name('transactions.void');
    Route::get('/transactions/{transaction}/pdf', [TransactionController::class, 'downloadPdf'])->name('transactions.pdf');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
});

Route::middleware('auth')->group(function () {
    Route::put('/theme', [ThemeController::class, 'update'])->name('theme.update');
    Route::get('/theme', [ThemeController::class, 'index'])->name('theme.index');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
