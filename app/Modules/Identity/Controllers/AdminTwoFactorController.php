<?php

namespace App\Modules\Identity\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Identity\Services\AuthService;
use App\Modules\Identity\Services\TotpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminTwoFactorController extends Controller
{
    public function __construct(
        private AuthService $authService,
        private TotpService $totpService,
    ) {}

    public function showChallenge(Request $request): View|RedirectResponse
    {
        $user = $this->pendingUser($request);
        if (! $user) {
            return redirect()->route('admin.login');
        }

        if (! $user->totp_confirmed_at) {
            return redirect()->route('admin.two-factor.enroll');
        }

        return view('admin.identity.auth.two-factor-challenge');
    }

    public function verifyChallenge(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string', 'max:20']]);
        $user = $this->pendingUser($request);
        if (! $user) {
            return redirect()->route('admin.login');
        }

        $code = strtoupper(preg_replace('/[\s-]/', '', (string) $request->input('code')));
        $valid = $this->totpService->verify((string) $user->totp_secret, $code);

        if (! $valid) {
            $recoveryCodes = $user->totp_recovery_codes ?? [];
            foreach ($recoveryCodes as $index => $hashedCode) {
                if (Hash::check($code, $hashedCode)) {
                    unset($recoveryCodes[$index]);
                    $user->totp_recovery_codes = array_values($recoveryCodes);
                    $user->save();
                    $valid = true;
                    break;
                }
            }
        }

        if (! $valid) {
            return back()->withErrors(['code' => 'Kode autentikasi tidak valid.']);
        }

        return $this->completeLogin($request, $user);
    }

    public function showEnrollment(Request $request): View|RedirectResponse
    {
        $user = $this->pendingUser($request);
        if (! $user) {
            return redirect()->route('admin.login');
        }

        if ($user->totp_confirmed_at) {
            return redirect()->route('admin.two-factor.challenge');
        }

        if (! $user->totp_secret) {
            $user->totp_secret = $this->totpService->generateSecret();
            $user->save();
        }

        $provisioningUri = $this->totpService->provisioningUri($user->email, $user->totp_secret);

        return view('admin.identity.auth.two-factor-enroll', compact('user', 'provisioningUri'));
    }

    public function confirmEnrollment(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'digits:6']]);
        $user = $this->pendingUser($request);
        if (! $user) {
            return redirect()->route('admin.login');
        }

        if ($user->totp_confirmed_at || ! $user->totp_secret
            || ! $this->totpService->verify($user->totp_secret, (string) $request->input('code'))) {
            return back()->withErrors(['code' => 'Kode autentikasi tidak valid.']);
        }

        $recoveryCodes = $this->totpService->generateRecoveryCodes();
        $user->forceFill([
            'totp_confirmed_at' => now(),
            'totp_recovery_codes' => array_map(
                static fn (string $code): string => Hash::make($code),
                $recoveryCodes,
            ),
        ])->save();

        $this->completeLogin($request, $user);
        $request->session()->flash('mfa.recovery_codes', $recoveryCodes);

        return redirect()->route('admin.two-factor.recovery-codes');
    }

    public function showRecoveryCodes(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('mfa.recovery_codes')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.identity.auth.two-factor-recovery-codes', [
            'recoveryCodes' => $request->session()->get('mfa.recovery_codes'),
        ]);
    }

    public function dismissRecoveryCodes(Request $request): RedirectResponse
    {
        $request->session()->forget('mfa.recovery_codes');

        return redirect()->intended(route('admin.dashboard'));
    }

    public function cancelEnrollment(Request $request): RedirectResponse
    {
        $user = $this->pendingUser($request);
        if ($user && ! $user->totp_confirmed_at) {
            $user->forceFill(['totp_secret' => null])->save();
        }

        $request->session()->forget(['mfa.pending_user_id', 'mfa.remember', 'mfa.pending_at']);

        return redirect()->route('admin.login');
    }

    private function pendingUser(Request $request): ?User
    {
        $userId = $request->session()->get('mfa.pending_user_id');
        $pendingAt = (int) $request->session()->get('mfa.pending_at', 0);

        if (! $userId || $pendingAt < time() - 600) {
            $request->session()->forget(['mfa.pending_user_id', 'mfa.remember', 'mfa.pending_at']);

            return null;
        }

        return User::find($userId);
    }

    private function completeLogin(Request $request, User $user): RedirectResponse
    {
        $remember = (bool) $request->session()->get('mfa.remember');
        $request->session()->forget(['mfa.pending_user_id', 'mfa.remember', 'mfa.pending_at']);
        $this->authService->login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }
}
