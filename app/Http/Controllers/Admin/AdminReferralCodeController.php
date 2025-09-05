<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Services\ReferralService;
use Illuminate\Http\Request;

class AdminReferralCodeController extends Controller
{
    public function index(Request $request) {
        $codes = $request->user('admin')->referralCodes()->latest()->paginate(20);
        return view('admin.referrals.index', compact('codes'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'max_uses'   => ['nullable','integer','min:1'],
            'expires_at' => ['nullable','date','after:now'],
        ]);

        $code = app(ReferralService::class)->createCodeForOwner(
            $request->user('admin'),
            config('referral.bonus_amount'),
            $validated['max_uses'] ?? config('referral.max_uses_default'),
            isset($validated['expires_at']) ? new \DateTime($validated['expires_at']) : null
        );

        return back()->with('status','Referral code created: '.$code->code);
    }

    public function storeForAdmin(Request $request, $adminId) {
        // تحقّق الصلاحية يدويًا حسب نظامك
        $admin = Admin::findOrFail($adminId);
        $code = app(ReferralService::class)->createCodeForOwner($admin);
        return back()->with('status','Referral code created for admin: '.$admin->name.' ('.$code->code.')');
    }
}
