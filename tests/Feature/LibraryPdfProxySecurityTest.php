<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LibraryPdfProxySecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_pdf_proxy_rejects_non_allowlisted_hosts_without_sending_a_request(): void
    {
        Setting::set('media_library_books', json_encode([
            [
                'title' => 'Untrusted document',
                'download_url' => 'https://attacker.example/document.pdf',
            ],
        ]));

        Http::fake();

        $this->get(route('media.library.pdf', 0))
            ->assertNotFound();

        Http::assertNothingSent();
    }

    public function test_pdf_proxy_does_not_accept_http_or_non_pdf_responses(): void
    {
        Setting::set('media_library_books', json_encode([
            ['title' => 'Insecure link', 'download_url' => 'http://drive.google.com/document.pdf'],
            ['title' => 'HTML response', 'download_url' => 'https://drive.google.com/file/d/security-test/view'],
        ]));

        Http::fake([
            '*' => Http::response('<html>not a PDF</html>', 200, [
                'Content-Type' => 'text/html',
            ]),
        ]);

        $this->get(route('media.library.pdf', 0))
            ->assertNotFound();

        $this->get(route('media.library.pdf', 1))
            ->assertStatus(415);
    }
}
