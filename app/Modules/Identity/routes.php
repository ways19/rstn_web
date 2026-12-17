<?php

use App\Modules\Identity\Controllers\AdminAuthController;
use App\Modules\Identity\Controllers\AdminPasswordController;
use App\Modules\Identity\Controllers\AdminRoleController;
use App\Modules\Identity\Controllers\AdminTwoFactorController;
use App\Modules\Identity\Controllers\AdminUserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Module Routes: Identity & RBAC
|--------------------------------------------------------------------------
*/

// Auth & Captcha Public Routes
Route::get('/login', [AdminAuthController::class, 'showLogin'])
    ->middleware('throttle:captcha-refresh')
    ->name('login');
Route::get('/captcha/refresh', [AdminAuthController::class, 'refreshCaptcha'])
    ->middleware('throttle:captcha-refresh')
    ->name('captcha.refresh');

Route::prefix('admin')->group(function () {
    // Admin Auth Actions
    Route::get('/login', [AdminAuthController::class, 'showLogin'])
        ->middleware('throttle:captcha-refresh')
        ->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:admin-login')
        ->name('admin.login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::get('/forgot-password', [AdminPasswordController::class, 'showLinkRequestForm'])
        ->name('admin.password.request');
    Route::post('/forgot-password', [AdminPasswordController::class, 'sendResetLink'])
        ->middleware('throttle:password-reset')
        ->name('admin.password.email');
    Route::get('/reset-password/{token}', [AdminPasswordController::class, 'showResetForm'])
        ->name('admin.password.reset');
    Route::post('/reset-password', [AdminPasswordController::class, 'reset'])
        ->middleware('throttle:password-reset')
        ->name('admin.password.update');

    Route::get('/two-factor', [AdminTwoFactorController::class, 'showChallenge'])
        ->name('admin.two-factor.challenge');
    Route::post('/two-factor', [AdminTwoFactorController::class, 'verifyChallenge'])
        ->middleware('throttle:admin-mfa')
        ->name('admin.two-factor.verify');
    Route::get('/two-factor/enroll', [AdminTwoFactorController::class, 'showEnrollment'])
        ->name('admin.two-factor.enroll');
    Route::post('/two-factor/enroll', [AdminTwoFactorController::class, 'confirmEnrollment'])
        ->middleware('throttle:admin-mfa')
        ->name('admin.two-factor.confirm');
    Route::post('/two-factor/cancel', [AdminTwoFactorController::class, 'cancelEnrollment'])
        ->name('admin.two-factor.cancel');

    // Admin User & Role Management (RBAC)
    Route::middleware('auth')->name('admin.')->group(function () {
        Route::get('/two-factor/recovery-codes', [AdminTwoFactorController::class, 'showRecoveryCodes'])
            ->name('two-factor.recovery-codes');
        Route::post('/two-factor/recovery-codes/dismiss', [AdminTwoFactorController::class, 'dismissRecoveryCodes'])
            ->name('two-factor.recovery-codes.dismiss');

        Route::middleware('can:manage_users')->group(function () {
            Route::resource('users', AdminUserController::class);
        });

        Route::middleware('can:manage_roles')->group(function () {
            Route::resource('roles', AdminRoleController::class);
        });
    });
});
