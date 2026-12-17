<?php

namespace Tests\Feature;

use App\Models\SiPutriArchive;
use Tests\TestCase;

class SiPutriPreviewAllowlistTest extends TestCase
{
    public function test_google_drive_previews_are_normalized_and_allowed(): void
    {
        config(['services.siputri.preview_allowed_hosts' => ['drive.google.com', 'docs.google.com']]);
        $archive = new SiPutriArchive([
            'external_url' => 'https://drive.google.com/file/d/DriveFile_123/view',
        ]);

        $this->assertSame(
            'https://drive.google.com/file/d/DriveFile_123/preview',
            $archive->embed_preview_url,
        );
        $this->assertSame(
            'https://drive.google.com/uc?export=download&id=DriveFile_123',
            $archive->direct_download_url,
        );
    }

    public function test_external_preview_urls_must_use_https_and_an_exact_allowlisted_host(): void
    {
        config(['services.siputri.preview_allowed_hosts' => ['drive.google.com']]);

        foreach ([
            'http://drive.google.com/file/d/id/view',
            'https://drive.google.com.attacker.example/file/d/id/view',
            'https://drive.google.com@attacker.example/file/d/id/view',
            'https://drive.google.com:8443/file/d/id/view',
        ] as $url) {
            $archive = new SiPutriArchive(['external_url' => $url]);

            $this->assertNull($archive->embed_preview_url);
            $this->assertNull($archive->direct_download_url);
        }
    }
}
