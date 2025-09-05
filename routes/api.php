<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\WalletController;
use App\Http\Controllers\API\TopupController;
use App\Http\Controllers\API\WithdrawalController;
use App\Http\Controllers\API\ReferralController;
use App\Http\Controllers\API\ReferralCodeController;
use App\Http\Controllers\Admin\AdminReferralCodeController;
// |--------------------------------------------------------------------------
// Public Routes (بدون تسجيل دخول)
// --------------------------------------------------------------------------
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// |--------------------------------------------------------------------------
// Protected Routes (تحتاج auth:sanctum)
// --------------------------------------------------------------------------
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('logout', [AuthController::class, 'logout']);
    Route::middleware(['auth:admin'])->prefix('admin')->group(function () {
    Route::get('/referrals', [AdminReferralCodeController::class,'index']);
    Route::post('/referrals', [AdminReferralCodeController::class,'store']); // توليد كود للأدمن الحالي
    Route::post('/referrals/{adminId}', [AdminReferralCodeController::class,'storeForAdmin']) // توليد لادمن آخر (لو مسموح)
        ->middleware('can:can_generate_referral_codes'); // صلاحية يدوية حسب نظامك
});

    // Wallet
    Route::get('wallet', [WalletController::class, 'show']);
    Route::get('wallet/transactions', [WalletController::class, 'transactions']);

    // Topups
    Route::post('topups', [TopupController::class, 'store']);
    Route::get('topups', [TopupController::class, 'index']);

    // Withdrawals
    Route::post('withdrawals', [WithdrawalController::class, 'store']);
    Route::get('withdrawals', [WithdrawalController::class, 'index']);

    // Referral Codes (API Controller لليوزر)
    Route::post('referral-codes', [ReferralCodeController::class, 'store']);   // إنشاء كود إحالة
    Route::get('referral-codes/my', [ReferralCodeController::class, 'index']); // عرض أكواد اليوزر

    // Referral (لو عايز تستخدمه كـ endpoints إدارية أو مختلفة)
    Route::post('referrals', [ReferralController::class, 'store']);
    Route::get('referrals', [ReferralController::class, 'index']);
});
