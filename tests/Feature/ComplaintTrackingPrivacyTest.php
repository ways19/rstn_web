<?php

namespace Tests\Feature;

use App\Models\ConflictOfInterest;
use App\Models\WhistleblowingReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComplaintTrackingPrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_wbs_ticket_requires_contact_and_only_reveals_status(): void
    {
        $this->post(route('aduan.whistle.blowing.system.store'), [
            'is_anonymous' => '1',
            'reporter_contact' => 'whistleblower@example.test',
            'category' => 'Sensitive category',
            'incident_date' => '2026-12-10',
            'reported_party' => 'Sensitive reported person',
            'incident_location' => 'Sensitive location',
            'chronology' => 'Sensitive chronology that must remain private.',
            'consent' => '1',
        ])->assertRedirect(route('aduan.whistle.blowing.system'));

        $report = WhistleblowingReport::query()->firstOrFail();
        $this->assertMatchesRegularExpression('/^WBS-\d{8}-[A-Z0-9]{24}$/', $report->ticket_number);

        $this->post(route('aduan.lacak.search'), [
            'ticket' => $report->ticket_number,
            'contact' => 'wrong@example.test',
        ])->assertOk()
            ->assertSee('Tiket tidak ditemukan atau verifikasi kontak gagal')
            ->assertDontSee('Sensitive chronology')
            ->assertDontSee('Sensitive reported person');

        $this->post(route('aduan.lacak.search'), [
            'ticket' => $report->ticket_number,
            'contact' => 'whistleblower@example.test',
        ])->assertOk()
            ->assertSee('Laporan Masuk (Pending)')
            ->assertDontSee('Sensitive chronology')
            ->assertDontSee('Sensitive category')
            ->assertDontSee('Sensitive reported person');

        $this->get(route('aduan.lacak', ['ticket' => $report->ticket_number]))
            ->assertOk()
            ->assertDontSee($report->ticket_number)
            ->assertDontSee('Sensitive chronology');
    }

    public function test_conflict_of_interest_ticket_uses_high_entropy_and_contact_verification(): void
    {
        $this->post(route('aduan.lapor.benturan.kepentingan.store'), [
            'reporter_name' => 'Reporter',
            'reporter_type' => 'Masyarakat Umum',
            'reporter_nip_nik' => '123456789',
            'reporter_phone' => '+628123456789',
            'reported_party_name' => 'Sensitive reported person',
            'chronology' => 'Sensitive conflict chronology.',
            'report_type' => 'laporan',
            'category' => 'Sensitive conflict category',
        ])->assertRedirect(route('aduan.lapor.benturan.kepentingan'));

        $report = ConflictOfInterest::query()->firstOrFail();
        $this->assertMatchesRegularExpression('/^COI-\d{8}-[A-Z0-9]{24}$/', $report->ticket_number);

        $this->post(route('aduan.lacak.search'), [
            'ticket' => $report->ticket_number,
            'contact' => '+628123456789',
        ])->assertOk()
            ->assertSee('Laporan Masuk (Pending)')
            ->assertDontSee('Sensitive conflict chronology')
            ->assertDontSee('Sensitive conflict category')
            ->assertDontSee('Sensitive reported person');
    }
}
