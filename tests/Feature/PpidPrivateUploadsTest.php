<?php

namespace Tests\Feature;

use App\Models\PpidInformationRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PpidPrivateUploadsTest extends TestCase
{
    use RefreshDatabase;

    public function test_identity_document_is_stored_on_private_disk(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $response = $this->post(route('ppid.request.information.submit'), $this->validRequestData([
            'identity_file' => UploadedFile::fake()->createWithContent(
                'identity.pdf',
                "%PDF-1.4\nprivate test document"
            ),
        ]));
        $response->assertRedirect();

        $request = PpidInformationRequest::query()->firstOrFail();

        Storage::disk('local')->assertExists($request->identity_file);
        Storage::disk('public')->assertMissing($request->identity_file);
    }

    public function test_non_audio_voice_recording_is_rejected_without_saving_files(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $this->post(route('ppid.request.information.submit'), $this->validRequestData([
            'identity_file' => UploadedFile::fake()->createWithContent(
                'identity.pdf',
                "%PDF-1.4\nprivate test document"
            ),
            'voice_recording' => UploadedFile::fake()->createWithContent(
                'recording.html',
                '<script>alert(1)</script>'
            ),
        ]))->assertSessionHasErrors('voice_recording');

        $this->assertSame([], Storage::disk('local')->allFiles());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    private function validRequestData(array $overrides = []): array
    {
        return array_merge([
            'kategori_pemohon' => 'individu',
            'nik' => '1234567890123456',
            'applicant_name' => 'Applicant',
            'applicant_phone' => '08123456789',
            'email' => 'applicant@example.test',
            'applicant_address' => 'Test address',
            'rincian_informasi' => 'Requested information',
            'tujuan' => 'Research',
            'cara_memperoleh' => 'Email',
            'cara_pengiriman' => 'Email',
            'persetujuan' => '1',
        ], $overrides);
    }
}
