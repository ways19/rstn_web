<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AdminPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_link_response_does_not_disclose_account_existence(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post(route('admin.password.email'), ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHas('status', 'Jika alamat email terdaftar, instruksi untuk mengatur ulang kata sandi akan dikirim.');
        Notification::assertSentTo($user, ResetPassword::class);

        $this->post(route('admin.password.email'), ['email' => 'missing@example.test'])
            ->assertRedirect()
            ->assertSessionHas('status', 'Jika alamat email terdaftar, instruksi untuk mengatur ulang kata sandi akan dikirim.');
    }

    public function test_password_reset_applies_the_strong_password_policy(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->post(route('admin.password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'weak',
            'password_confirmation' => 'weak',
        ])->assertSessionHasErrors('password');

        $this->post(route('admin.password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewSecurePassword123!',
            'password_confirmation' => 'NewSecurePassword123!',
        ])->assertRedirect(route('admin.login'))
            ->assertSessionHas('status', 'Kata sandi berhasil diperbarui. Silakan masuk.');

        $this->assertTrue(password_verify('NewSecurePassword123!', $user->fresh()->password));
    }
}
