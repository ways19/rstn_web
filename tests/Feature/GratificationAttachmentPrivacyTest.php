<?php

namespace Tests\Feature;

use App\Models\GratificationReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GratificationAttachmentPrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_public_gratification_files_move_to_private_storage_only_on_apply(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        $path = 'gratification-reports/evidence.pdf';
        Storage::disk('public')->put($path, 'confidential evidence');
        $this->createReport($path);

        $this->assertSame(0, Artisan::call('upg:secure-files'));
        Storage::disk('public')->assertExists($path);
        Storage::disk('local')->assertMissing($path);

        $this->assertSame(0, Artisan::call('upg:secure-files', ['--apply' => true]));
        Storage::disk('public')->assertMissing($path);
        Storage::disk('local')->assertExists($path);
        $this->assertSame('confidential evidence', Storage::disk('local')->get($path));
    }

    public function test_public_tracking_does_not_expose_gratification_attachment_urls(): void
    {
        Storage::fake('public');
        $path = 'gratification-reports/confidential-evidence.pdf';
        Storage::disk('public')->put($path, 'confidential evidence');
        $report = $this->createReport($path);

        $this->post(route('aduan.lacak.search'), ['ticket' => $report->ticket_number])
            ->assertOk()
            ->assertDontSee($path)
            ->assertDontSee('attachment_url');
    }

    private function createReport(string $attachmentPath): GratificationReport
    {
        return GratificationReport::create([
            'ticket_number' => GratificationReport::generateTicketNumber(),
            'recipient_name' => 'Recipient',
            'recipient_nik_nip' => '1234567890',
            'recipient_birth_place' => 'Purworejo',
            'recipient_birth_date' => '1980-01-01',
            'recipient_address' => 'Private address',
            'recipient_position' => 'Staff',
            'receipt_date' => '2026-01-01',
            'gratification_type' => 'Gift',
            'gratification_description' => 'Description',
            'giver_name' => 'Giver',
            'giver_address' => 'Private giver address',
            'giver_institution' => 'Institution',
            'relationship' => 'Professional',
            'giving_reason' => 'Reason',
            'chronology' => 'Private chronology',
            'follow_up' => 'Follow-up',
            'has_attachment' => true,
            'attachment_path' => $attachmentPath,
            'status' => 'baru',
        ]);
    }
}
