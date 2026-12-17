<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class RateLimitSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_is_limited_by_ip_even_when_email_changes(): void
    {
        $ip = '192.0.2.' . random_int(1, 254);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->post(route('admin.login.submit'), [
                    'email' => Str::uuid() . '@example.test',
                    'password' => 'invalid-password',
                    'captcha' => 'ABCDEF',
                ])->assertSessionHasErrors('captcha');
        }

        $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->post(route('admin.login.submit'), [
                'email' => 'another@example.test',
                'password' => 'invalid-password',
                'captcha' => 'ABCDEF',
            ])->assertStatus(429);
    }

    public function test_admin_login_is_limited_by_email_across_client_ips(): void
    {
        $email = Str::uuid() . '@example.test';

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.' . $attempt])
                ->post(route('admin.login.submit'), [
                    'email' => $email,
                    'password' => 'invalid-password',
                    'captcha' => 'ABCDEF',
                ])->assertSessionHasErrors('captcha');
        }

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->post(route('admin.login.submit'), [
                'email' => $email,
                'password' => 'invalid-password',
                'captcha' => 'ABCDEF',
            ])->assertStatus(429);
    }

    public function test_public_tracking_lookups_are_rate_limited(): void
    {
        $ip = '192.0.2.' . random_int(1, 254);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->get(route('ppid.request.track'))
                ->assertNotFound();
        }

        $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->get(route('ppid.request.track'))
            ->assertStatus(429);
    }
}
