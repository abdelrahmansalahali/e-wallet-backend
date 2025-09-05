<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name','email','password'];
    protected $hidden = ['password','remember_token'];

    // create wallet automatically when created
    protected static function booted()
    {
        static::created(function ($admin) {
            $admin->wallet()->create();
        });
    }

    public function wallet()
    {
        return $this->morphOne(Wallet::class, 'walletable');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'admin_permission');
    }

    public function referralCodes() {
    return $this->morphMany(\App\Models\ReferralCode::class, 'owner');
}


}
