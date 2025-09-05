<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\WithdrawalController as AdminWithdrawalController;
use App\Http\Controllers\Admin\TopupController as AdminTopupController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\NotificationsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WalletController;
use App\Http\Controllers\Admin\ReportController;

Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('reports', [ReportController::class, 'index'])->name('admin.reports.index');
});

Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('wallets', [WalletController::class, 'index'])->name('admin.wallets.index');
    Route::get('wallets/{id}', [WalletController::class, 'show'])->name('admin.wallets.show');
});

Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('users/{id}', [UserController::class, 'show'])->name('admin.users.show');
});

Route::get('/', function () {
    return view('welcome'); // Laravel default page
});

// =======================
// Admin Authentication
// =======================
Route::get('admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// =======================
// Protected Admin Routes
// =======================
Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard'); // لازم يكون عندك view admin/dashboard.blade.php
    })->name('dashboard');

    // Withdrawals Management
    Route::get('/withdrawals', [AdminWithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::post('/withdrawals/{id}/approve', [AdminWithdrawalController::class, 'approve'])
        ->middleware('perm:can_accept_withdrawals')
        ->name('withdrawals.approve');
    Route::post('/withdrawals/{id}/reject', [AdminWithdrawalController::class, 'reject'])
        ->middleware('perm:can_reject_withdrawals')
        ->name('withdrawals.reject');

    // Topups Management
    Route::get('/topups', [AdminTopupController::class, 'index'])->name('topups.index');
    Route::post('/topups/{id}/approve', [AdminTopupController::class, 'approve'])
        ->middleware('perm:can_accept_topup')
        ->name('topups.approve');
    Route::post('/topups/{id}/reject', [AdminTopupController::class, 'reject'])
        ->middleware('perm:can_reject_topup')
        ->name('topups.reject');


    // Notifications
    Route::get('notifications', [NotificationsController::class, 'index'])->name('notifications.index');
Route::post('notifications/{id}/read', [NotificationsController::class, 'markAsRead'])->name('notifications.read');


// Route::get('/', function () {
//     return view('welcome'); // Laravel default page
// });




});
