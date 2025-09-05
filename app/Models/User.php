<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // 🔹 Create wallet automatically after user registers
    protected static function booted()
    {
        static::created(function ($user) {
            $user->wallet()->create();
        });
    }

    // 🔹 Relations
    public function wallet()
    {
        return $this->morphOne(Wallet::class, 'walletable');
    }

    public function topups()
    {
         return $this->hasMany(\App\Models\Topup::class);
    }

    public function withdrawals()
    {
           return $this->hasMany(\App\Models\Withdrawal::class);
    }
    public function referralCodes() {
    return $this->morphMany(\App\Models\ReferralCode::class, 'owner');
}
}
