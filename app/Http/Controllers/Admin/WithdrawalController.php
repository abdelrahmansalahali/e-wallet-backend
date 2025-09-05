<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Withdrawal;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

// ✅ استيراد كلاس الإشعارات
use App\Notifications\RequestStatusChangedNotification;

class WithdrawalController extends Controller
{
    /**
     * عرض جميع طلبات السحب المعلقة
     */
    public function index()
    {
        // نجيب فقط الطلبات pending مع بيانات المستخدم
        $withdrawals = Withdrawal::with('user')
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('admin.withdrawals.index', compact('withdrawals'));
    }

    /**
     * الموافقة على طلب سحب
     */
    public function approve(Request $request, $id)
    {
        $admin = auth('admin')->user();
        $withdrawal = Withdrawal::with('user.wallet')->findOrFail($id);

        if ($withdrawal->status !== 'pending') {
            return back()->with('error', 'This withdrawal is not pending.');
        }

        DB::beginTransaction();
        try {
            $wallet = $withdrawal->user->wallet;

            // تأكد إن الفلوس المحتجزة كافية
            if ($wallet->balance_held < $withdrawal->amount) {
                return back()->with('error', 'Held amount insufficient.');
            }

            // خصم من الرصيد المحتجز
            $wallet->decrement('balance_held', $withdrawal->amount);

            // إنشاء معاملة debit
            Transaction::create([
                'wallet_id' => $wallet->id,
                'type'      => 'debit',
                'amount'    => $withdrawal->amount,
                'status'    => 'completed',
                'meta'      => [
                    'withdrawal_id' => $withdrawal->id,
                    'approved_by'   => $admin->id,
                ],
            ]);

            // تحديث حالة السحب
            $withdrawal->update([
                'status'       => 'approved',
                'approved_by'  => $admin->id,
                'processed_at' => now(),
            ]);

            // ✅ إرسال إشعار للمستخدم بعد الموافقة
            $withdrawal->user->notify(new RequestStatusChangedNotification($withdrawal, 'withdrawal', 'approved', $admin));

            DB::commit();
            return back()->with('success', 'Withdrawal approved successfully.');

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * رفض طلب سحب
     */
    public function reject(Request $request, $id)
    {
        $admin = auth('admin')->user();
        $withdrawal = Withdrawal::with('user.wallet')->findOrFail($id);

        if ($withdrawal->status !== 'pending') {
            return back()->with('error', 'This withdrawal is not pending.');
        }

        DB::beginTransaction();
        try {
            $wallet = $withdrawal->user->wallet;

            // رجّع الفلوس من المحتجز للرصيد المتاح
            $wallet->decrement('balance_held', $withdrawal->amount);
           $wallet->decrement('balance_on_hold', $withdrawal->amount);


            // إنشاء معاملة release
            Transaction::create([
                'wallet_id' => $wallet->id,
                'type'      => 'release',
                'amount'    => $withdrawal->amount,
                'status'    => 'completed',
                'meta'      => [
                    'withdrawal_id' => $withdrawal->id,
                    'rejected_by'   => $admin->id,
                ],
            ]);

            // تحديث حالة السحب
            $withdrawal->update([
                'status'       => 'rejected',
                'approved_by'  => $admin->id,
                'processed_at' => now(),
            ]);

            // ✅ إرسال إشعار للمستخدم بعد الرفض
            $withdrawal->user->notify(new RequestStatusChangedNotification($withdrawal, 'withdrawal', 'rejected', $admin));

            DB::commit();
            return back()->with('success', 'Withdrawal rejected and money returned to available balance.');

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
