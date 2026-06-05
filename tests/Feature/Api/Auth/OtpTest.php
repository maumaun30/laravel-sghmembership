<?php

namespace Tests\Feature\Api\Auth;

use App\Models\OtpCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Api\CreatesApiFixtures;
use Tests\TestCase;

class OtpTest extends TestCase
{
    use RefreshDatabase;
    use CreatesApiFixtures;

    public function test_otp_request_creates_a_code(): void
    {
        $this->postJson('/api/v1/auth/otp/request', ['phone' => '09171234567'])
            ->assertOk()
            ->assertJson(['message' => 'OTP sent.']);

        $this->assertDatabaseHas('otp_codes', ['phone' => '09171234567']);
    }

    public function test_member_can_verify_otp_and_receive_a_token(): void
    {
        $member = $this->makeMember(['member_contactno' => '09171234567']);

        $this->postJson('/api/v1/auth/otp/request', ['phone' => '09171234567'])->assertOk();
        $code = OtpCode::where('phone', '09171234567')->latest()->first()->code;

        $this->postJson('/api/v1/auth/otp/verify', ['phone' => '09171234567', 'code' => $code])
            ->assertOk()
            ->assertJsonStructure(['token', 'member' => ['id', 'name', 'phone']])
            ->assertJsonPath('member.id', $member->id);
    }

    public function test_verify_rejects_a_wrong_code(): void
    {
        $this->makeMember(['member_contactno' => '09171234567']);
        $this->postJson('/api/v1/auth/otp/request', ['phone' => '09171234567'])->assertOk();

        $this->postJson('/api/v1/auth/otp/verify', ['phone' => '09171234567', 'code' => '000000'])
            ->assertStatus(422);
    }

    public function test_verify_without_a_matching_member_returns_404(): void
    {
        $this->postJson('/api/v1/auth/otp/request', ['phone' => '09990000000'])->assertOk();
        $code = OtpCode::where('phone', '09990000000')->latest()->first()->code;

        $this->postJson('/api/v1/auth/otp/verify', ['phone' => '09990000000', 'code' => $code])
            ->assertStatus(404);
    }
}
