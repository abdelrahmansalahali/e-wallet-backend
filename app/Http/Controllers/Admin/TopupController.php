<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Topup;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

// ✅ استيراد كلاس الإشعار الجديد
use App\Notifications\RequestStatusChangedNotification;

class TopupController extends Controller
{
    /**
     * عرض جميع طلبات الشحن
     */
    public function index()
    {
        $topups = Topup::with('user')->latest()->get();
        return view('admin.topups.index', compact('topups'));
    }

    /**
     * اعتماد طلب شحن (وزيادة رصيد المستخدم)
     */
    public function approve(Request $request, $id)
    {
        $admin = auth('admin')->user();
        $topup = Topup::findOrFail($id);

        if ($topup->status !== 'pending') {
            return back()->with('error', 'Topup not pending.');
        }

        DB::beginTransaction();
        try {
            $wallet = $topup->user->wallet;

            // إضافة الرصيد للمحفظة
            $wallet->increment('balance_available', $topup->amount);

            // إنشاء معاملة credit
            Transaction::create([
                'wallet_id' => $wallet->id,
                'type'      => 'credit',
                'amount'    => $topup->amount,
                'status'    => 'completed',
                'meta'      => [
                    'topup_id'    => $topup->id,
                    'approved_by' => $admin->id,
                ],
            ]);

            // تحديث حالة التوب أب
            $topup->update([
                'status'       => 'approved',
                'approved_by'  => $admin->id,
                'processed_at' => now(),
            ]);

            // ✅ إرسال إشعار للمستخدم بعد الموافقة
            $topup->user->notify(new RequestStatusChangedNotification($topup, 'topup', 'approved', $admin));

            DB::commit();
            return back()->with('success', 'Topup approved and wallet credited.');

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * رفض طلب شحن
     */
    public function reject(Request $request, $id)
    {
        $admin = auth('admin')->user();
        $topup = Topup::findOrFail($id);

        if ($topup->status !== 'pending') {
            return back()->with('error', 'Topup not pending.');
        }

        $topup->update([
            'status'       => 'rejected',
            'approved_by'  => $admin->id,
            'processed_at' => now(),
        ]);

        // ✅ إرسال إشعار للمستخدم بعد الرفض
        $topup->user->notify(new RequestStatusChangedNotification($topup, 'topup', 'rejected', $admin));

        return back()->with('success', 'Topup rejected.');
    }
}
