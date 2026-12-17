<?php

namespace Tests\Feature;

use App\Modules\Identity\Services\CaptchaService;
use Tests\TestCase;

class CaptchaServiceTest extends TestCase
{
    public function test_admin_and_public_captchas_share_svg_generation_and_one_time_validation(): void
    {
        $service = app(CaptchaService::class);
        $adminImage = $service->generate();
        $adminCode = session('admin_login_captcha');

        $this->assertStringStartsWith('data:image/svg+xml;base64,', $adminImage);
        $this->assertMatchesRegularExpression('/^(?=.*[0-9])(?=.*[A-Z])(?=.*[a-z])[A-Za-z0-9]{6}$/', $adminCode);
        $this->assertTrue($service->validate($adminCode));
        $this->assertFalse($service->validate($adminCode));

        $publicResponse = $service->generateImageResponse('tanya_admin_captcha', 5);
        $publicCode = session('tanya_admin_captcha');

        $this->assertSame('image/svg+xml', $publicResponse->headers->get('Content-Type'));
        $this->assertStringContainsString('<svg', $publicResponse->getContent());
        $this->assertMatchesRegularExpression('/^[A-Z2-9]{5}$/', $publicCode);
        $this->assertTrue($service->validateFor(strtolower($publicCode), 'tanya_admin_captcha', false));
        $this->assertFalse($service->validateFor($publicCode, 'tanya_admin_captcha', false));
    }

    public function test_public_captcha_route_uses_the_shared_service_and_disables_caching(): void
    {
        $response = $this->get(route('tanya-admin.captcha'))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml');

        $cacheControl = $response->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('no-cache', $cacheControl);
    }
}
