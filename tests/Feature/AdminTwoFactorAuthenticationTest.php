<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Identity\Services\CaptchaService;
use App\Modules\Identity\Services\TotpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTwoFactorAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_requires_totp_enrollment_before_authentication(): void
    {
        $user = User::factory()->create(['password' => 'AdminPassword123!']);
        $this->mock(CaptchaService::class, fn ($mock) => $mock->shouldReceive('validate')->with('ABCDEF')->andReturn(true));
        $this->mock(TotpService::class, function ($mock) {
            $mock->shouldReceive('generateSecret')->once()->andReturn('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ');
            $mock->shouldReceive('provisioningUri')->once()->andReturn('otpauth://totp/admin');
            $mock->shouldReceive('verify')->once()->with('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ', '123456')->andReturn(true);
            $mock->shouldReceive('generateRecoveryCodes')->once()->andReturn([
                '1111111111', '2222222222', '3333333333', '4444444444',
                '5555555555', '6666666666', '7777777777', '8888888888',
            ]);
        });

        $this->post(route('admin.login.submit'), [
            'email' => $user->email,
            'password' => 'AdminPassword123!',
            'captcha' => 'ABCDEF',
        ])->assertRedirect(route('admin.two-factor.enroll'));
        $this->assertGuest();
        $this->assertDatabaseHas('admin_audit_logs', [
            'route_name' => 'admin.login.submit',
            'outcome' => 'pending_mfa',
        ]);

        $this->get(route('admin.two-factor.enroll'))
            ->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertHeader('Referrer-Policy', 'no-referrer')
            ->assertSee('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ');

        $this->post(route('admin.two-factor.confirm'), ['code' => '123456'])
            ->assertRedirect(route('admin.two-factor.recovery-codes'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->totp_confirmed_at);
        $this->assertStringNotContainsString(
            'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ',
            (string) \Illuminate\Support\Facades\DB::table('users')->where('id', $user->id)->value('totp_secret'),
        );
        $this->get(route('admin.two-factor.recovery-codes'))
            ->assertOk()
            ->assertSee('1111111111');
        $this->post(route('admin.two-factor.recovery-codes.dismiss'))
            ->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.two-factor.recovery-codes'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_a_recovery_code_authenticates_once_and_is_removed(): void
    {
        $recoveryCode = 'ABCDEF1234';
        $user = User::factory()->create(['password' => 'AdminPassword123!']);
        $user->forceFill([
            'totp_secret' => 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ',
            'totp_confirmed_at' => now(),
            'totp_recovery_codes' => [Hash::make($recoveryCode)],
        ])->save();
        $this->mock(CaptchaService::class, fn ($mock) => $mock->shouldReceive('validate')->with('ABCDEF')->andReturn(true));
        $this->mock(TotpService::class, fn ($mock) => $mock->shouldReceive('verify')->andReturn(false));

        $this->post(route('admin.login.submit'), [
            'email' => $user->email,
            'password' => 'AdminPassword123!',
            'captcha' => 'ABCDEF',
        ])->assertRedirect(route('admin.two-factor.challenge'));
        $this->assertGuest();

        $this->post(route('admin.two-factor.verify'), ['code' => $recoveryCode])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertSame([], $user->fresh()->totp_recovery_codes);
    }

    public function test_expired_pending_mfa_session_cannot_access_enrollment(): void
    {
        $this->withSession([
            'mfa.pending_user_id' => User::factory()->create()->id,
            'mfa.pending_at' => time() - 601,
        ])->get(route('admin.two-factor.enroll'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }
}
