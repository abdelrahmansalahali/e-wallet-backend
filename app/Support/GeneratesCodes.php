<?php
namespace App\Support;

use Illuminate\Support\Str;

trait GeneratesCodes {
    protected function generateUniqueCode(int $length = 8): string {
        do {
            $code = Str::upper(Str::random($length));
        } while (\App\Models\ReferralCode::where('code',$code)->exists());
        return $code;
    }
}