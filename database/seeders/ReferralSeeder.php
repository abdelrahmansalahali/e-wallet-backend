<?php
// database/seeders/ReferralSeeder.php
use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Services\ReferralService;

class ReferralSeeder extends Seeder {
    public function run(): void {
        $admin = Admin::first();
        if ($admin) {
            app(ReferralService::class)->createCodeForOwner($admin, config('referral.bonus_amount'));
        }
    }
}
