<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Withdrawal;
use App\Models\Transaction;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewWithdrawalNotification;

class WithdrawalController extends Controller
{
    /**
     * عرض جميع طلبات السحب الخاصة بالمستخدم الحالي
     */
    public function index(Request $request)
    {
        $withdrawals = $request->user()->withdrawals()->latest()->get();
        return response()->json($withdrawals);
    }

    /**
     * إنشاء طلب سحب جديد (مع تحويل المبلغ من available إلى held)
     */
    public function store(Request $request)
    {
       $data = $request->validate([
    'amount' => 'required|numeric|min:1|max:10000',
    'reason' => 'nullable|string|max:255',
]);

        $user   = $request->user();
        $wallet = $user->wallet;

        // تحقق من وجود المحفظة ورصيد كافٍ
        if (! $wallet || $wallet->balance_available < $data['amount']) {
            return response()->json(['message' => 'Insufficient balance.'], 422);
        }

        DB::beginTransaction();
        try {
            // خصم من المتاح وزيادة المحتجز
            $wallet->decrement('balance_available', $data['amount']);
           $wallet->increment('balance_on_hold', $data['amount']);


            // إنشاء معاملة hold
            Transaction::create([
                'wallet_id' => $wallet->id,
                'type'      => 'hold',
                'amount'    => $data['amount'],
                'status'    => 'completed',
                'meta'      => [
                    'reason' => $data['reason'] ?? null,
                ],
            ]);

            // إنشاء سجل طلب السحب
            $withdrawal = Withdrawal::create([
                'user_id'   => $user->id,
                'amount'    => $data['amount'],
                'status'    => 'pending',
                'reason'    => $data['reason'] ?? null,
            ]);

            // إرسال إشعار لكل الأدمنز بوجود طلب سحب جديد
            $admins = Admin::all();
            Notification::send($admins, new NewWithdrawalNotification($withdrawal));

            DB::commit();

            return response()->json([
                'message'    => 'Withdrawal requested and amount placed on hold.',
                'withdrawal' => $withdrawal,
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
