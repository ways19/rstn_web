<?php

namespace App\Modules\Identity\Services;

use InvalidArgumentException;
use Illuminate\Http\Response;

class CaptchaService
{
    private const SESSION_KEY = 'admin_login_captcha';

    public function generate(): string
    {
        return $this->generateFor(self::SESSION_KEY, 6, true);
    }

    public function generateFor(string $sessionKey, int $length = 5, bool $mixedCase = false): string
    {
        $code = $this->generateCode($length, $mixedCase);
        session([$sessionKey => $code]);

        return 'data:image/svg+xml;base64,'.base64_encode($this->renderSvg($code));
    }

    public function generateImageResponse(string $sessionKey, int $length = 5, bool $mixedCase = false): Response
    {
        $code = $this->generateCode($length, $mixedCase);
        session([$sessionKey => $code]);

        return response($this->renderSvg($code), 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }

    public function validate(?string $input): bool
    {
        return $this->validateFor($input, self::SESSION_KEY);
    }

    public function validateFor(?string $input, string $sessionKey, bool $caseSensitive = true): bool
    {
        $sessionCode = session($sessionKey);
        if (! is_string($sessionCode) || $sessionCode === '' || $input === null || trim($input) === '') {
            return false;
        }

        session()->forget($sessionKey);
        $provided = trim($input);

        if (! $caseSensitive) {
            $sessionCode = strtoupper($sessionCode);
            $provided = strtoupper($provided);
        }

        return hash_equals($sessionCode, $provided);
    }

    private function generateCode(int $length, bool $mixedCase): string
    {
        if ($length < 4 || $length > 8) {
            throw new InvalidArgumentException('Captcha length must be between 4 and 8 characters.');
        }

        if (! $mixedCase) {
            $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
            $code = '';

            for ($i = 0; $i < $length; $i++) {
                $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }

            return $code;
        }

        $numbers = '1234567890';
        $uppers = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $lowers = 'abcdefghjkmnpqrstuvwxyz';
        $alphabet = $numbers.$uppers.$lowers;
        $characters = [
            $numbers[random_int(0, strlen($numbers) - 1)],
            $uppers[random_int(0, strlen($uppers) - 1)],
            $lowers[random_int(0, strlen($lowers) - 1)],
        ];

        for ($i = count($characters); $i < $length; $i++) {
            $characters[] = $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        shuffle($characters);

        return implode('', $characters);
    }

    private function renderSvg(string $code): string
    {
        $width = 180;
        $height = 48;
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="'.$width.'" height="'.$height.'" viewBox="0 0 '.$width.' '.$height.'">';
        $svg .= '<rect width="100%" height="100%" rx="8" fill="#f1f5f9"/>';

        $lineColors = ['#94a3b8', '#0d9488', '#64748b', '#cbd5e1'];
        for ($i = 0; $i < 5; $i++) {
            $svg .= '<line x1="'.random_int(0, $width).'" y1="'.random_int(0, $height)
                .'" x2="'.random_int(0, $width).'" y2="'.random_int(0, $height)
                .'" stroke="'.$lineColors[array_rand($lineColors)].'" stroke-width="1.2" opacity=".45"/>';
        }

        for ($i = 0; $i < 18; $i++) {
            $svg .= '<circle cx="'.random_int(5, $width - 5).'" cy="'.random_int(5, $height - 5)
                .'" r="1.2" fill="#007b83" opacity=".25"/>';
        }

        $textColors = ['#0f172a', '#005b64', '#007b83', '#1e293b'];
        for ($i = 0; $i < strlen($code); $i++) {
            $x = 20 + ($i * 27) + random_int(-2, 2);
            $y = 33 + random_int(-3, 3);
            $svg .= '<text x="'.$x.'" y="'.$y.'" font-family="monospace,sans-serif" font-size="24" font-weight="800" fill="'
                .$textColors[array_rand($textColors)].'" transform="rotate('.random_int(-14, 14).' '.$x.' '.$y.')">'
                .$code[$i].'</text>';
        }

        return $svg.'</svg>';
    }
}
