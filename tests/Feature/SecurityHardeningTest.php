<?php

namespace Tests\Feature;

use App\Models\AdminActivityLog;
use App\Models\Page;
use App\Models\PpidInformationRequest;
use App\Models\User;
use App\Modules\Identity\Services\CaptchaService;
use App\Support\HtmlSanitizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_html_sanitizer_strips_xss_vectors_and_keeps_safe_markup(): void
    {
        $dirty = '<p>Halo <strong>RSUD</strong></p>'
            .'<script>alert("xss")</script>'
            .'<img src="x" onerror="alert(1)" alt="foto">'
            .'<a href="javascript:alert(1)" target="_blank">Jahat</a>'
            .'<a href="https://rsutjokronegoro.purworejokab.go.id" target="_blank">Resmi</a>';

        $clean = HtmlSanitizer::clean($dirty);

        $this->assertStringContainsString('<p>Halo <strong>RSUD</strong></p>', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringContainsString('rel="noopener noreferrer"', $clean);
    }

    public function test_ppid_tracking_requires_post_with_second_factor_verification(): void
    {
        Page::create([
            'title' => 'Lacak Permohonan',
            'slug' => 'lacak-permohonan',
            'category' => 'PPID',
            'content' => '<p>Lacak permohonan PPID.</p>',
            'is_active' => true,
        ]);

        PpidInformationRequest::create([
            'ticket_number' => 'PPID-20261216-ABCDEF',
            'applicant_category' => 'Perorangan',
            'nik' => '3306010101900001',
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'email' => 'budi@example.com',
            'address' => 'Purworejo',
            'information_detail' => 'Laporan kinerja',
            'purpose' => 'Penelitian',
            'delivery_method' => 'Email',
            'identity_file' => 'ppid/identity/test.pdf',
            'status' => 'diajukan',
        ]);

        // GET query tidak boleh membocorkan data pemohon (L2)
        $this->get(route('ppid.request.track', ['ticket' => 'PPID-20261216-ABCDEF']))
            ->assertOk()
            ->assertDontSee('Budi Santoso');

        // POST dengan verifikasi salah tidak boleh membocorkan data
        $this->post(route('ppid.request.track.search'), [
            'ticket' => 'PPID-20261216-ABCDEF',
            'verification' => '9999',
        ])->assertOk()->assertDontSee('Budi Santoso');

        // POST dengan 4 digit terakhir HP yang cocok menampilkan status
        $this->post(route('ppid.request.track.search'), [
            'ticket' => 'PPID-20261216-ABCDEF',
            'verification' => '7890',
        ])->assertOk()->assertSee('Budi Santoso');
    }

    public function test_unified_captcha_service_generates_and_validates_for_custom_session_key(): void
    {
        $service = app(CaptchaService::class);
        $binary = $service->generatePngBinary('tanya_admin_captcha');
        $code = (string) session('tanya_admin_captcha');

        $this->assertNotSame('', $binary);
        $this->assertSame(6, strlen($code));
        $this->assertTrue($service->validate(strtolower($code), 'tanya_admin_captcha', false));
        // Replay attack harus ditolak setelah dipakai sekali
        $this->assertFalse($service->validate($code, 'tanya_admin_captcha', false));
    }

    public function test_admin_activity_log_records_mutating_admin_requests_and_redacts_secrets(): void
    {
        $user = User::factory()->create(['name' => 'Admin Audit']);
        Gate::define('manage_inpatient_tariff', fn (User $authUser): bool => $authUser->id === $user->id);

        $this->actingAs($user)->put(route('admin.inpatient-tariff.update'), [
            'title' => 'Tarif Rawat Inap',
            'password' => 'RahasiaSangatKuat!123',
            'is_active' => '1',
        ]);

        $log = AdminActivityLog::latest('id')->first();

        $this->assertNotNull($log);
        $this->assertSame($user->id, $log->user_id);
        $this->assertSame('PUT', $log->method);
        $this->assertSame('admin.inpatient-tariff.update', $log->route_name);
        $this->assertArrayNotHasKey('password', $log->payload ?? []);
        $this->assertArrayNotHasKey('_token', $log->payload ?? []);
    }
}
