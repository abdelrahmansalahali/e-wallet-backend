<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReferralCodeResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'code'       => $this->code,
            'bonus'      => $this->bonus_amount,
            'uses'       => $this->uses_count,
            'max_uses'   => $this->max_uses,
            'is_active'  => $this->is_active,
            'expires_at' => optional($this->expires_at)->toIso8601String(),
        ];
    }
}