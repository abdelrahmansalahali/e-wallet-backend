<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserReferral extends Model
{
    use HasFactory;

    protected $fillable = ['referral_code_id','new_user_id','used_at'];

    protected $casts = ['used_at' => 'datetime'];

    public function referralCode()
    {
        return $this->belongsTo(ReferralCode::class);
    }

    public function newUser()
    {
        return $this->belongsTo(User::class, 'new_user_id');
    }
}
