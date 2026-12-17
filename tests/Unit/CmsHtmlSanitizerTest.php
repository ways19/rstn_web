<?php

namespace Tests\Unit;

use App\Support\CmsHtmlSanitizer;
use PHPUnit\Framework\TestCase;

class CmsHtmlSanitizerTest extends TestCase
{
    public function test_it_preserves_basic_formatting_and_removes_executable_markup(): void
    {
        $html = (new CmsHtmlSanitizer)->sanitize(
            '<p onclick="alert(1)">A <strong>safe</strong> paragraph</p><script>alert(2)</script>'
            .'<a href="javascript:alert(3)" target="_blank">unsafe link</a>'
            .'<img src="data:text/html,alert(4)" onerror="alert(5)">',
        );

        $this->assertStringContainsString('<p>A <strong>safe</strong> paragraph</p>', $html);
        $this->assertStringNotContainsString('onclick', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringNotContainsString('data:', $html);
        $this->assertStringNotContainsString('onerror', $html);
    }

    public function test_it_keeps_safe_links_and_sets_safe_external_target_attributes(): void
    {
        $html = (new CmsHtmlSanitizer)->sanitize(
            '<a href="https://example.test/page" target="_blank" rel="opener">External link</a>',
        );

        $this->assertStringContainsString('href="https://example.test/page"', $html);
        $this->assertStringContainsString('rel="noopener noreferrer"', $html);
        $this->assertStringNotContainsString('rel="opener"', $html);
    }
}
