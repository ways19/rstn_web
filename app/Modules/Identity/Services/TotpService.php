<?php

namespace App\Modules\Identity\Services;

use InvalidArgumentException;

class TotpService
{
    private const BASE32_ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    public function generateSecret(): string
    {
        return $this->base32Encode(random_bytes(20));
    }

    public function provisioningUri(string $email, string $secret): string
    {
        $issuer = (string) config('app.name');
        $label = rawurlencode($issuer.':'.$email);

        return 'otpauth://totp/'.$label.'?secret='.$secret
            .'&issuer='.rawurlencode($issuer)
            .'&algorithm=SHA1&digits=6&period=30';
    }

    public function verify(string $secret, string $code, ?int $timestamp = null): bool
    {
        if ($secret === '' || !preg_match('/^\d{6}$/', $code)) {
            return false;
        }

        $key = $this->base32Decode($secret);
        $counter = intdiv($timestamp ?? time(), 30);

        foreach ([$counter - 1, $counter, $counter + 1] as $window) {
            if ($window < 0) {
                continue;
            }

            if (hash_equals($this->codeForCounter($key, $window), $code)) {
                return true;
            }
        }

        return false;
    }

    public function generateRecoveryCodes(int $count = 8): array
    {
        $codes = [];

        for ($i = 0; $i < $count; $i++) {
            $codes[] = strtoupper(bin2hex(random_bytes(5)));
        }

        return $codes;
    }

    private function codeForCounter(string $key, int $counter): string
    {
        $message = pack('N2', ($counter >> 32) & 0xffffffff, $counter & 0xffffffff);
        $hash = hash_hmac('sha1', $message, $key, true);
        $offset = ord($hash[19]) & 0x0f;
        $binary = ((ord($hash[$offset]) & 0x7f) << 24)
            | ((ord($hash[$offset + 1]) & 0xff) << 16)
            | ((ord($hash[$offset + 2]) & 0xff) << 8)
            | (ord($hash[$offset + 3]) & 0xff);

        return str_pad((string) ($binary % 1_000_000), 6, '0', STR_PAD_LEFT);
    }

    private function base32Encode(string $value): string
    {
        $buffer = 0;
        $bits = 0;
        $encoded = '';

        for ($i = 0, $length = strlen($value); $i < $length; $i++) {
            $buffer = ($buffer << 8) | ord($value[$i]);
            $bits += 8;

            while ($bits >= 5) {
                $bits -= 5;
                $encoded .= self::BASE32_ALPHABET[($buffer >> $bits) & 0x1f];
            }

            $buffer &= (1 << $bits) - 1;
        }

        if ($bits > 0) {
            $encoded .= self::BASE32_ALPHABET[($buffer << (5 - $bits)) & 0x1f];
        }

        return $encoded;
    }

    private function base32Decode(string $value): string
    {
        $value = strtoupper(str_replace([' ', '-', '='], '', $value));
        $buffer = 0;
        $bits = 0;
        $decoded = '';

        for ($i = 0, $length = strlen($value); $i < $length; $i++) {
            $digit = strpos(self::BASE32_ALPHABET, $value[$i]);
            if ($digit === false) {
                throw new InvalidArgumentException('Invalid Base32 TOTP secret.');
            }

            $buffer = ($buffer << 5) | $digit;
            $bits += 5;

            if ($bits >= 8) {
                $bits -= 8;
                $decoded .= chr(($buffer >> $bits) & 0xff);
                $buffer &= (1 << $bits) - 1;
            }
        }

        return $decoded;
    }
}
