<?php



namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\ReferralCode;
use App\Http\Resources\ReferralCodeResource;

class ReferralCodeController extends Controller
{
    /**
     * عرض أكواد اليوزر (paginated)
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $codes = ReferralCode::where('generated_by_type', get_class($user))
            ->where('generated_by_id', $user->getKey())
            ->latest()
            ->paginate(10);

        return ReferralCodeResource::collection($codes);
    }

    /**
     * إنشاء كود إحالة جديد للـ authenticated user
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'max_uses'   => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date|after:now',
            'reward_amount' => 'nullable|numeric|min:0',
        ]);

        $user = $request->user();

        // توليد كود فريد
        $length = config('referral.code_length', 8);
        do {
            $code = strtoupper(Str::random($length));
        } while (ReferralCode::where('code', $code)->exists());

        $referral = ReferralCode::create([
            'code' => $code,
            'generated_by_type' => get_class($user),
            'generated_by_id'   => $user->getKey(),
            'reward_amount'     => $data['reward_amount'] ?? config('referral.bonus_amount', 10),
            'max_uses'          => $data['max_uses'] ?? null,
            'expires_at'        => $data['expires_at'] ?? null,
            'is_active'         => true,
            'uses_count'        => 0,
        ]);

        return (new ReferralCodeResource($referral))->response()->setStatusCode(201);
    }
}
