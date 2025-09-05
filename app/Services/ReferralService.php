<?php
// app/Services/ReferralService.php
namespace App\Services;

use App\Models\ReferralCode;
use App\Models\ReferralRedemption;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Support\GeneratesCodes;

class ReferralService
{
    use GeneratesCodes;

    public function createCodeForOwner(object $owner, ?int $bonusAmount = null, ?int $maxUses = null, ?\DateTimeInterface $expiresAt = null): ReferralCode
    {
        $bonus = $bonusAmount ?? config('referral.bonus_amount');
        return $owner->referralCodes()->create([
            'code'         => $this->generateUniqueCode(config('referral.code_length')),
            'bonus_amount' => $bonus,
            'max_uses'     => $maxUses,
            'expires_at'   => $expiresAt,
            'is_active'    => true,
        ]);
    }

    /**
     * يطبّق مكافأة الإحالة عند تسجيل مستخدم جديد مستخدمًا كود صالح.
     * - يقيد العملية داخل Transaction
     * - يزيد uses_count
     * - يغذي محفظة المستخدم وصاحب الكود
     */
    public function redeemOnRegistration(ReferralCode $code, User $newUser): ReferralRedemption
    {
        if (!$code->isUsable()) {
            throw new \RuntimeException('Referral code is not usable.');
        }

        // منع الاستخدام الذاتي لو كان صاحب الكود User وحاول يسجل لنفسه بنفس الإيميل/الجهاز
        if (method_exists($code->owner, 'getKey') && $code->owner instanceof User) {
            if ($code->owner->getKey() === $newUser->getKey()) {
                throw new \RuntimeException('Self-referral is not allowed.');
            }
        }

        return DB::transaction(function () use ($code, $newUser) {
            $bonus = (int) $code->bonus_amount;

            // 1) سجّل الاسترداد (redemption)
            $redemption = ReferralRedemption::create([
                'referral_code_id' => $code->id,
                'user_id'          => $newUser->id,
                'bonus_to_user'    => $bonus,
                'bonus_to_owner'   => $bonus,
            ]);

            // 2) جدّد العداد
            $code->increment('uses_count');

            // 3) قيّد معاملات المحفظة للطرفين
            app(WalletService::class)->credit($newUser, $bonus, 'referral_bonus', [
                'code' => $code->code,
                'by'   => 'registration',
            ]);

            $owner = $code->owner; // Admin أو User
            app(WalletService::class)->credit($owner, $bonus, 'referral_bonus_owner', [
                'code' => $code->code,
                'by'   => 'registration',
                'user_id' => $newUser->id,
            ]);

            return $redemption;
        });
    }
}
