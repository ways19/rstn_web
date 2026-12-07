<?php

namespace App\Modules\Content\Services;

use App\Models\Page;
use Illuminate\Support\Str;

class UpgDataService
{
    public const MARKER = '<!--UPG_JSON:';

    public static function defaults(): array
    {
        return [
            'intro' => 'Unit Pengendalian Gratifikasi (UPG) RSUD R.A.A. Tjokronegoro Purworejo berkomitmen mewujudkan pelayanan kesehatan yang bersih, transparan, dan bebas dari praktik gratifikasi.',
            'cards' => [
                [
                    'slug' => 'laporan-gratifikasi',
                    'type' => 'documents',
                    'title' => 'Laporan Gratifikasi',
                    'description' => 'Akses dokumen resmi terkait laporan dan transparansi pengendalian gratifikasi rumah sakit.',
                    'button_label' => 'Buka Dokumen',
                    'url' => '',
                    'color' => 'blue',
                ],
                [
                    'slug' => 'berita-acara-hibah',
                    'type' => 'documents',
                    'title' => 'Berita Acara Hibah',
                    'description' => 'Kumpulan dokumen dan berita acara terkait proses penerimaan hibah di lingkungan rumah sakit.',
                    'button_label' => 'Buka Dokumen',
                    'url' => '',
                    'color' => 'teal',
                ],
                [
                    'slug' => 'konflik-kepentingan',
                    'type' => 'documents',
                    'title' => 'Konflik Kepentingan',
                    'description' => 'Informasi, dokumen, dan kebijakan terkait pencegahan serta penanganan benturan kepentingan.',
                    'button_label' => 'Buka Dokumen',
                    'url' => '',
                    'color' => 'amber',
                ],
                [
                    'slug' => 'lapor-penerimaan-gratifikasi',
                    'type' => 'form',
                    'title' => 'Lapor Penerimaan Gratifikasi',
                    'description' => 'Formulir pelaporan online apabila Anda menerima atau mengetahui adanya indikasi gratifikasi.',
                    'button_label' => 'Isi Formulir',
                    'url' => '',
                    'color' => 'rose',
                ],
            ],
        ];
    }

    public static function getData(?Page $page): array
    {
        $defaults = self::defaults();
        $rawCards = $defaults['cards'];
        $intro = $defaults['intro'];

        if ($page && ! empty($page->content) && preg_match('/<!--UPG_JSON:(.*?)-->/s', (string) $page->content, $m)) {
            $decoded = json_decode(base64_decode(trim($m[1])), true);
            if (is_array($decoded)) {
                $intro = $decoded['intro'] ?? $defaults['intro'];
                if (! empty($decoded['cards']) && is_array($decoded['cards'])) {
                    $rawCards = array_values($decoded['cards']);
                }
            }
        }

        $cards = [];
        foreach ($rawCards as $card) {
            if (! is_array($card) || empty($card['title'])) {
                continue;
            }
            $url = trim((string) ($card['url'] ?? ''));
            $slug = trim((string) ($card['slug'] ?? ''));
            if ($slug === '') {
                $slug = Str::slug($card['title']);
            }
            $type = $card['type'] ?? (
                (str_contains($url, 'forms.gle') || str_contains($url, 'docs.google.com/forms'))
                    ? 'form'
                    : 'documents'
            );

            $cards[] = [
                'slug' => $slug,
                'type' => in_array($type, ['documents', 'form'], true) ? $type : 'documents',
                'title' => trim((string) $card['title']),
                'description' => trim((string) ($card['description'] ?? '')),
                'button_label' => trim((string) ($card['button_label'] ?? 'Buka Dokumen')) ?: 'Buka Dokumen',
                'url' => $url,
                'color' => in_array($card['color'] ?? '', ['blue', 'teal', 'amber', 'rose'], true) ? $card['color'] : 'teal',
            ];
        }

        return [
            'intro' => $intro,
            'cards' => ! empty($cards) ? $cards : $defaults['cards'],
        ];
    }

    public static function encode(array $input): string
    {
        $defaults = self::defaults();
        $intro = trim((string) ($input['intro'] ?? $defaults['intro']));
        $cards = [];
        $allowedColors = ['blue', 'teal', 'amber', 'rose'];

        foreach ($input['cards'] ?? [] as $card) {
            if (! is_array($card)) {
                continue;
            }
            $title = trim((string) ($card['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            $color = trim((string) ($card['color'] ?? 'teal'));
            if (! in_array($color, $allowedColors, true)) {
                $color = 'teal';
            }
            $url = trim((string) ($card['url'] ?? ''));
            $slug = trim((string) ($card['slug'] ?? ''));
            if ($slug === '') {
                $slug = Str::slug($title);
            }
            $type = trim((string) ($card['type'] ?? ''));
            if (! in_array($type, ['documents', 'form'], true)) {
                $type = (str_contains($url, 'forms.gle') || str_contains($url, 'docs.google.com/forms'))
                    ? 'form'
                    : 'documents';
            }

            $cards[] = [
                'slug' => $slug,
                'type' => $type,
                'title' => $title,
                'description' => trim((string) ($card['description'] ?? '')),
                'button_label' => trim((string) ($card['button_label'] ?? 'Buka Dokumen')) ?: 'Buka Dokumen',
                'url' => $url,
                'color' => $color,
            ];
        }

        $payload = [
            'intro' => $intro,
            'cards' => ! empty($cards) ? $cards : $defaults['cards'],
        ];

        return self::MARKER . base64_encode(json_encode($payload, JSON_UNESCAPED_UNICODE)) . '-->';
    }

    public static function findCard(array $upgData, string $slug): ?array
    {
        foreach ($upgData['cards'] ?? [] as $card) {
            if (($card['slug'] ?? '') === $slug) {
                return $card;
            }
        }

        return null;
    }

    public static function extractDriveFolderId(?string $url): ?string
    {
        if (! $url) {
            return null;
        }
        if (preg_match('#drive\.google\.com/drive/(?:u/\d+/)?folders/([a-zA-Z0-9_-]+)#', $url, $m)) {
            return $m[1];
        }
        if (preg_match('#drive\.google\.com/embeddedfolderview\?id=([a-zA-Z0-9_-]+)#', $url, $m)) {
            return $m[1];
        }

        return null;
    }

    public static function extractGoogleFormEmbedUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }
        if (str_contains($url, 'forms.gle/1wTpeua3xyj8X8SB6')) {
            return 'https://docs.google.com/forms/d/e/1FAIpQLSfr5ti5JNrWtPrQbcyLeCjm9YDWgCaA6n4Dfx0jrOEDQFi8_Q/viewform?embedded=true';
        }
        if (preg_match('#^(https://docs\.google\.com/forms/d/e/[a-zA-Z0-9_-]+/viewform)#', $url, $m)) {
            return $m[1] . '?embedded=true';
        }

        return null;
    }
}
