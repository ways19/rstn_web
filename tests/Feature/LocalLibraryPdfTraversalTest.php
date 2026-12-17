<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalLibraryPdfTraversalTest extends TestCase
{
    use RefreshDatabase;

    public function test_local_library_pdf_proxy_rejects_path_traversal(): void
    {
        Setting::set('media_library_books', json_encode([
            ['title' => 'Private file', 'download_url' => '../.env'],
        ]), 'media');

        $this->get(route('media.library.pdf', ['index' => 0]))
            ->assertNotFound();
    }
}
