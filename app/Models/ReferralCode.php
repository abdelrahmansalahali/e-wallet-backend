<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReferralCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'reward_amount',
        'max_uses',
        'uses_count',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'expires_at'   => 'datetime',
        'is_active'    => 'boolean',
        'reward_amount'=> 'decimal:2',
    ];

    public function generatedBy()
    {
        return $this->morphTo('generated_by');
    }

    public function referrals()
    {
        return $this->hasMany(UserReferral::class);
    }

    /**
     * التحقق من أن الكود صالح للاستخدام
     */
    public function isUsable(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->expires_at && now()->greaterThan($this->expires_at)) {
            return false;
        }

        if (!is_null($this->max_uses) && $this->uses_count >= $this->max_uses) {
            return false;
        }

        return true;
    }
}
