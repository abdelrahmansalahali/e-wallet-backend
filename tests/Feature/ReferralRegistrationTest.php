<?php// tests/Feature/ReferralRegistrationTest.php
namespace Tests\Feature;

use App\Models\User;
use App\Models\Admin;
use App\Services\ReferralService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferralRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_register_with_referral_grants_bonuses(): void
    {
        $this->artisan('migrate');

        $admin = \App\Models\Admin::factory()->create();
        $code = app(ReferralService::class)->createCodeForOwner($admin);

        $response = $this->postJson('/api/register', [
            'name' => 'Ahmed',
            'email' => 'ahmed@example.com',
            'password' => 'secret123',
            'referral_code' => $code->code,
        ])->assertCreated();

        // تأكد من زيادة uses_count، وتسجيل معاملات المحفظة… (اعمل Asserts حسب هيكلة محفظتك)
    }
}
