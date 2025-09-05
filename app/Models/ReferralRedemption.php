<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReferralRedemption extends Model
{
    use HasFactory;

    protected $fillable = [
        'referral_code_id',
        'user_id',
        'bonus_to_user',
        'bonus_to_owner',
    ];

    protected $casts = [
        'bonus_to_user'  => 'decimal:2',
        'bonus_to_owner' => 'decimal:2',
    ];

    public function referralCode()
    {
        return $this->belongsTo(ReferralCode::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
