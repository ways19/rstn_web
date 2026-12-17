<?php

namespace Tests\Feature;

use App\Models\PpidInformationRequest;
use App\Models\PpidObjection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurePpidFilesCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_ppid_files_are_only_moved_when_apply_is_requested(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $paths = [
            'ppid/identity/identity.pdf' => 'identity contents',
            'ppid/information/request.webm' => 'request audio',
            'ppid/objection/objection.webm' => 'objection audio',
        ];

        PpidInformationRequest::create([
            'ticket_number' => 'PPID-20260101-AAAAAA',
            'name' => 'Applicant',
            'phone' => '08123456789',
            'information_detail' => 'Information requested',
            'identity_file' => 'ppid/identity/identity.pdf',
            'voice_recording' => 'ppid/information/request.webm',
        ]);

        PpidObjection::create([
            'ticket_number' => 'PPID-20260101-AAAAAA',
            'applicant_name' => 'Applicant',
            'applicant_phone' => '08123456789',
            'applicant_address' => 'Address',
            'voice_recording' => 'ppid/objection/objection.webm',
        ]);

        foreach ($paths as $path => $contents) {
            Storage::disk('public')->put($path, $contents);
        }

        $this->assertSame(0, Artisan::call('ppid:secure-files'));

        foreach ($paths as $path => $contents) {
            Storage::disk('public')->assertExists($path);
            Storage::disk('local')->assertMissing($path);
        }

        $this->assertSame(0, Artisan::call('ppid:secure-files', ['--apply' => true]));

        foreach ($paths as $path => $contents) {
            Storage::disk('public')->assertMissing($path);
            Storage::disk('local')->assertExists($path);
            $this->assertSame($contents, Storage::disk('local')->get($path));
        }
    }
}
