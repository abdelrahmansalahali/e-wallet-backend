<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ReferralCode;
use Illuminate\Support\Str;

class ReferralController extends Controller
{
    // عرض أكواد الإحالة التي أنشأها المستخدم
    public function index(Request $request)
    {
        $user = $request->user();

        $codes = ReferralCode::where('generated_by_type', get_class($user))
                    ->where('generated_by_id', $user->id)
                    ->get();

        return response()->json($codes);
    }

    // إنشاء كود إحالة جديد
    public function store(Request $request)
    {
        $data = $request->validate([
            'reward_amount' => 'nullable|numeric|min:0',
            'max_uses'      => 'nullable|integer|min:1',
            'expires_at'    => 'nullable|date|after:now',
        ]);

        $code = ReferralCode::create([
            'code'              => Str::upper(Str::random(8)),
            'generated_by_type' => get_class($request->user()),
            'generated_by_id'   => $request->user()->id,
            'reward_amount'     => $data['reward_amount'] ?? 10,
            'max_uses'          => $data['max_uses'] ?? null,
            'expires_at'        => $data['expires_at'] ?? null,
            'is_active'         => true,
            'uses_count'        => 0,
        ]);

        return response()->json([
            'message' => 'Referral code created',
            'code'    => $code,
        ], 201);
    }
}
