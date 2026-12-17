<?php

namespace App\Modules\Identity\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Identity\Requests\LoginRequest;
use App\Modules\Identity\Services\AuthService;
use App\Modules\Identity\Services\CaptchaService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function __construct(
        protected AuthService $authService,
        protected CaptchaService $captchaService
    ) {}

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        $captchaImage = $this->captchaService->generate();

        return view('admin.identity.auth.login', compact('captchaImage'));
    }

    public function login(LoginRequest $request)
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        // 1. Validasi Captcha
        if (!$this->captchaService->validate($request->input('captcha'))) {
            return back()->withErrors([
                'captcha' => 'Kode captcha yang Anda masukkan tidak sesuai.',
            ])->onlyInput('email');
        }

        $request->session()->forget(['mfa.pending_user_id', 'mfa.remember', 'mfa.pending_at']);
        $credentials = $request->only('email', 'password');
        $user = $this->authService->validateCredentials($credentials);

        if ($user instanceof User) {
            $request->session()->regenerate();
            $request->session()->put([
                'mfa.pending_user_id' => $user->id,
                'mfa.remember' => $request->boolean('remember'),
                'mfa.pending_at' => time(),
            ]);

            return redirect()->route(
                $user->totp_confirmed_at ? 'admin.two-factor.challenge' : 'admin.two-factor.enroll',
            );
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    public function refreshCaptcha()
    {
        return response()->json([
            'captcha' => $this->captchaService->generate()
        ]);
    }

    public function logout(Request $request)
    {
        $this->authService->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
