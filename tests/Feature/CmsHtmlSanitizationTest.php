<?php

namespace Tests\Feature;

use App\Models\Offer;
use App\Models\Page;
use App\Models\Referensi;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class CmsHtmlSanitizationTest extends TestCase
{
    public function test_cms_models_sanitize_html_when_content_is_assigned(): void
    {
        $maliciousHtml = '<p onclick="alert(1)">Public text</p><script>alert(2)</script>';

        foreach ([
            new Page(['content' => $maliciousHtml]),
            new Offer(['description' => $maliciousHtml]),
            new Referensi(['konten' => $maliciousHtml]),
        ] as $model) {
            $content = $model instanceof Page
                ? $model->content
                : ($model instanceof Offer ? $model->description : $model->konten);

            $this->assertStringContainsString('<p>Public text</p>', $content);
            $this->assertStringNotContainsString('onclick', $content);
            $this->assertStringNotContainsString('<script', $content);
        }
    }

    public function test_cms_html_blade_directive_sanitizes_legacy_content_when_rendered(): void
    {
        $output = Blade::render('@cmsHtml($content)', [
            'content' => '<img src=x onerror=alert(1)><p>Safe content</p>',
        ]);

        $this->assertStringContainsString('<p>Safe content</p>', $output);
        $this->assertStringNotContainsString('onerror', $output);
    }
}
