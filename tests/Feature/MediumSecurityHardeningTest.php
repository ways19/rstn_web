<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Content\Requests\BannerRequest;
use App\Modules\Content\Requests\PageRequest;
use App\Modules\Content\Requests\PageSectionRequest;
use App\Modules\Content\Requests\PostRequest;
use App\Modules\Content\Requests\PpidDocumentRequest;
use App\Modules\Identity\Requests\StoreUserRequest;
use App\Modules\Identity\Requests\UpdateUserRequest;
use App\Modules\Medical\Requests\DoctorRequest;
use App\Modules\Medical\Requests\ServiceRequest;
use App\Modules\Medical\Requests\UpdateBedRequest;
use App\Modules\Navigation\Requests\MenuRequest;
use App\Modules\Navigation\Requests\ModuleRequest;
use App\Modules\Patient\Requests\ReplyComplaintRequest;
use App\Modules\Patient\Requests\UpdateRegistrationStatusRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class MediumSecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_form_requests_enforce_their_feature_permissions(): void
    {
        $permissions = [
            BannerRequest::class => 'manage_banners',
            PageRequest::class => 'manage_pages',
            PageSectionRequest::class => 'manage_pages',
            PostRequest::class => 'manage_posts',
            PpidDocumentRequest::class => 'manage_ppid_public_info',
            DoctorRequest::class => 'manage_doctors',
            ServiceRequest::class => 'manage_services',
            UpdateBedRequest::class => 'manage_beds',
            MenuRequest::class => 'manage_menus',
            ModuleRequest::class => 'manage_modules',
            ReplyComplaintRequest::class => 'manage_complaints',
            UpdateRegistrationStatusRequest::class => 'manage_registrations',
        ];
        $user = User::factory()->create();

        foreach ($permissions as $requestClass => $ability) {
            Gate::define($ability, fn () => false);
            $request = new $requestClass;
            $request->setUserResolver(fn () => $user);

            $this->assertFalse($request->authorize(), "{$requestClass} must deny {$ability}.");
        }

        foreach ($permissions as $requestClass => $ability) {
            Gate::define($ability, fn () => true);
            $request = new $requestClass;
            $request->setUserResolver(fn () => $user);

            $this->assertTrue($request->authorize(), "{$requestClass} must allow {$ability}.");
        }
    }

    public function test_private_local_disk_does_not_register_signed_file_routes(): void
    {
        $this->assertFalse(Route::has('storage.local'));
        $this->assertFalse(Route::has('storage.local.upload'));
    }

    public function test_security_headers_deny_framing_and_stage_csp_in_report_only_mode(): void
    {
        $this->get(route('admin.login'))
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Content-Security-Policy', "frame-ancestors 'none'")
            ->assertHeader('Content-Security-Policy-Report-Only');
    }

    public function test_admin_mutations_are_audited_without_storing_request_bodies(): void
    {
        $user = User::factory()->create();
        Route::middleware('web')
            ->post('/admin/audit-test/{subject}', fn () => response('', 204))
            ->name('admin.audit-test');

        $this->actingAs($user)
            ->post('/admin/audit-test/123', ['private_note' => 'must not be logged'])
            ->assertNoContent();

        $this->assertDatabaseHas('admin_audit_logs', [
            'actor_id' => $user->id,
            'action' => 'mutation',
            'route_name' => 'admin.audit-test',
            'subject_id' => '123',
            'outcome' => 'succeeded',
            'status_code' => 204,
        ]);
        $this->assertStringNotContainsString('must not be logged', json_encode(
            \Illuminate\Support\Facades\DB::table('admin_audit_logs')->first(),
        ));
    }

    public function test_failed_admin_login_attempt_is_audited(): void
    {
        $this->post(route('admin.login.submit'), [
            'email' => 'unknown@example.test',
            'password' => 'invalid-password',
            'captcha' => 'WRONG1',
        ])->assertRedirect();

        $this->assertDatabaseHas('admin_audit_logs', [
            'actor_id' => null,
            'action' => 'login',
            'route_name' => 'admin.login.submit',
            'outcome' => 'failed',
        ]);
    }

    public function test_admin_user_password_rules_require_a_strong_password(): void
    {
        $user = User::factory()->create();

        foreach ([StoreUserRequest::class, UpdateUserRequest::class] as $requestClass) {
            $request = new $requestClass;
            $request->setUserResolver(fn () => $user);
            $passwordRules = $request->rules()['password'];

            $this->assertTrue(Validator::make(['password' => 'Short1!'], ['password' => $passwordRules])->fails());
            $this->assertFalse(Validator::make(['password' => 'LongEnough1!'], ['password' => $passwordRules])->fails());
        }
    }

    public function test_configured_proxy_can_report_https_for_hsts(): void
    {
        config(['trustedproxy.proxies' => ['10.0.0.8']]);
        Route::get('/_test/trusted-proxy', fn (Request $request) => response()->json([
            'ip' => $request->ip(),
            'secure' => $request->isSecure(),
        ]))->middleware('web');

        $this->withServerVariables([
            'REMOTE_ADDR' => '10.0.0.8',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '198.51.100.8',
        ])->get('/_test/trusted-proxy')
            ->assertOk()
            ->assertExactJson(['ip' => '198.51.100.8', 'secure' => true]);
    }

    public function test_untrusted_forwarded_https_does_not_mark_request_secure(): void
    {
        config(['trustedproxy.proxies' => ['10.0.0.8']]);
        Route::get('/_test/untrusted-proxy', fn (Request $request) => response()->json([
            'ip' => $request->ip(),
            'secure' => $request->isSecure(),
        ]))->middleware('web');

        $this->withServerVariables([
            'REMOTE_ADDR' => '203.0.113.8',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '198.51.100.8',
        ])->get('/_test/untrusted-proxy')
            ->assertOk()
            ->assertExactJson(['ip' => '203.0.113.8', 'secure' => false]);
    }
}
