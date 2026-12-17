<?php

namespace Tests\Unit;

use App\Modules\Identity\Services\TotpService;
use PHPUnit\Framework\TestCase;

class TotpServiceTest extends TestCase
{
    public function test_totp_codes_match_the_rfc4226_hotp_vectors(): void
    {
        $service = new TotpService;
        $secret = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';

        $this->assertTrue($service->verify($secret, '755224', 0));
        $this->assertTrue($service->verify($secret, '287082', 30));
        $this->assertFalse($service->verify($secret, '123456', 0));
        $this->assertFalse($service->verify($secret, '75522', 0));
        $this->assertFalse($service->verify('', '287082', 30));
    }

    public function test_generated_secrets_and_recovery_codes_have_expected_entropy_shape(): void
    {
        $service = new TotpService;
        $secret = $service->generateSecret();
        $recoveryCodes = $service->generateRecoveryCodes();

        $this->assertMatchesRegularExpression('/^[A-Z2-7]{32}$/', $secret);
        $this->assertCount(8, $recoveryCodes);
        $this->assertCount(8, array_unique($recoveryCodes));
        $this->assertSame(10, strlen($recoveryCodes[0]));
    }
}
