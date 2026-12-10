<?php

namespace App\Modules\Content\Services;

use App\Models\Setting;

class FaqDataService
{
    public const SETTING_KEY = 'faq_structured_json';

    public static function defaults(): array
    {
        $emergencyPhone = '(0275) 2973040';
        try {
            $emergencyPhone = Setting::get('emergency_phone')
                ?: (Setting::get('phone') ?: '(0275) 2973040');
        } catch (\Throwable $e) {
            // Gunakan fallback jika tabel settings belum siap
        }

        return [
            'search_placeholder' => 'Cari pertanyaan... (misal: BPJS, IGD, jadwal dokter, parkir)',
            'categories' => [
                'Poliklinik',
                'Rawat Inap',
                'Gawat Darurat',
                'BPJS & Asuransi',
                'Fasilitas',
            ],
            'items' => [
                [
                    'id' => 1,
                    'category' => 'Poliklinik',
                    'q' => 'Bagaimana cara mendaftar di poliklinik spesialis?',
                    'a' => 'Pasien umum dapat mendaftar secara online melalui portal SAPA RSTN atau datang langsung ke loket pendaftaran. Bagi peserta BPJS Kesehatan, pendaftaran dan pengambilan antrean online dilakukan melalui aplikasi Mobile JKN dengan membawa surat rujukan FKTP atau surat kontrol yang masih berlaku.',
                ],
                [
                    'id' => 2,
                    'category' => 'Poliklinik',
                    'q' => 'Apakah jadwal dokter spesialis bisa dicek secara online?',
                    'a' => 'Ya, Anda dapat melihat direktori dokter spesialis dan mengecek jadwal praktik harian secara real-time melalui menu Dokter / Jadwal Praktik di website ini.',
                ],
                [
                    'id' => 3,
                    'category' => 'Rawat Inap',
                    'q' => 'Apa saja persyaratan untuk pasien rawat inap?',
                    'a' => 'Siapkan KTP/KK pasien, kartu BPJS Kesehatan (JKN-KIS) atau kartu asuransi swasta jika menggunakan penjamin, serta surat pengantar rawat inap dari dokter IGD maupun poliklinik RSUD R.A.A. Tjokronegoro.',
                ],
                [
                    'id' => 4,
                    'category' => 'Rawat Inap',
                    'q' => 'Bagaimana cara mengecek ketersediaan tempat tidur rawat inap?',
                    'a' => 'Informasi kapasitas dan ketersediaan kamar rawat inap (Kelas III, II, I, VIP, ICU, hingga ruang isolasi) dapat dipantau langsung melalui menu Ketersediaan Tempat Tidur yang terhubung dengan data rumah sakit.',
                ],
                [
                    'id' => 5,
                    'category' => 'Gawat Darurat',
                    'q' => 'Apakah Instalasi Gawat Darurat (IGD) melayani 24 jam?',
                    'a' => 'Ya, IGD RSUD R.A.A. Tjokronegoro beroperasi 24 jam penuh setiap hari termasuk hari libur nasional, didukung dokter jaga, perawat terlatih, serta layanan ambulans siaga di hotline ' . $emergencyPhone . '.',
                ],
                [
                    'id' => 6,
                    'category' => 'Gawat Darurat',
                    'q' => 'Bagaimana prosedur penanganan pasien gawat darurat?',
                    'a' => 'Pasien yang tiba di IGD akan segera melalui proses triase untuk menilai tingkat kegawatan. Penanganan medis darurat diprioritaskan terlebih dahulu berdasarkan kondisi klinis pasien sebelum penyelesaian administrasi.',
                ],
                [
                    'id' => 7,
                    'category' => 'BPJS & Asuransi',
                    'q' => 'Bagaimana prosedur pendaftaran pasien BPJS Kesehatan?',
                    'a' => 'Pastikan kepesertaan BPJS Kesehatan aktif dan Anda memiliki rujukan berjenjang dari Faskes Tingkat Pertama (Puskesmas/Klinik), kecuali untuk kasus gawat darurat di IGD. Ambil antrean melalui aplikasi Mobile JKN sebelum datang ke rumah sakit.',
                ],
                [
                    'id' => 8,
                    'category' => 'Fasilitas',
                    'q' => 'Apakah tersedia area parkir yang memadai untuk pengunjung?',
                    'a' => 'RSUD R.A.A. Tjokronegoro menyediakan area parkir terpisah untuk kendaraan roda dua dan roda empat dengan penjagaan keamanan yang beroperasi 24 jam.',
                ],
                [
                    'id' => 9,
                    'category' => 'Fasilitas',
                    'q' => 'Apakah tersedia fasilitas ibadah dan kantin di lingkungan rumah sakit?',
                    'a' => 'Ya, tersedia mushola/tempat ibadah yang bersih serta area kantin untuk memenuhi kebutuhan pasien, keluarga penunggu, dan pengunjung.',
                ],
            ],
            'cta_title' => 'Masih Punya Pertanyaan Lain?',
            'cta_description' => 'Tim layanan informasi kami siap membantu menjawab pertanyaan Anda.',
            'cta_contact_label' => 'Hubungi Kami',
            'cta_contact_url' => '/hubungi',
            'cta_whatsapp_label' => '💬 WhatsApp CS',
        ];
    }

    public static function get(): array
    {
        $defaults = self::defaults();
        $raw = Setting::get(self::SETTING_KEY);
        if (!$raw) {
            return $defaults;
        }

        $decoded = json_decode((string) $raw, true);
        if (!is_array($decoded)) {
            return $defaults;
        }

        $merged = array_merge($defaults, $decoded);

        // Pastikan categories & items selalu berupa array terindeks rapi
        $merged['categories'] = array_values(array_filter(
            array_map(fn ($c) => trim((string) $c), (array) ($merged['categories'] ?? [])),
            fn ($c) => $c !== ''
        ));

        $items = [];
        $seq = 1;
        foreach ((array) ($merged['items'] ?? []) as $item) {
            if (!is_array($item)) {
                continue;
            }
            $q = trim((string) ($item['q'] ?? ''));
            $a = trim((string) ($item['a'] ?? ''));
            if ($q === '' && $a === '') {
                continue;
            }
            $cat = trim((string) ($item['category'] ?? ''));
            if ($cat === '') {
                $cat = $merged['categories'][0] ?? 'Umum';
            }
            $items[] = [
                'id' => $seq++,
                'category' => $cat,
                'q' => $q,
                'a' => $a,
            ];
            if (!in_array($cat, $merged['categories'], true)) {
                $merged['categories'][] = $cat;
            }
        }

        $merged['items'] = $items;

        return $merged;
    }

    public static function save(array $input): array
    {
        $current = self::get();

        $categories = [];
        foreach (($input['categories'] ?? []) as $cat) {
            $v = trim((string) $cat);
            if ($v !== '' && !in_array($v, $categories, true)) {
                $categories[] = $v;
            }
        }

        $items = [];
        $seq = 1;
        foreach (($input['items'] ?? []) as $item) {
            if (!is_array($item)) {
                continue;
            }
            $q = trim((string) ($item['q'] ?? ''));
            $a = trim((string) ($item['a'] ?? ''));
            if ($q === '' && $a === '') {
                continue;
            }
            $cat = trim((string) ($item['category'] ?? ''));
            if ($cat === '') {
                $cat = $categories[0] ?? 'Umum';
            }
            if (!in_array($cat, $categories, true)) {
                $categories[] = $cat;
            }
            $items[] = [
                'id' => $seq++,
                'category' => $cat,
                'q' => $q,
                'a' => $a,
            ];
        }

        $contactUrl = trim((string) ($input['cta_contact_url'] ?? $current['cta_contact_url']));
        if ($contactUrl === '') {
            $contactUrl = '/hubungi';
        }

        $payload = [
            'search_placeholder' => trim((string) ($input['search_placeholder'] ?? $current['search_placeholder'])),
            'categories' => $categories,
            'items' => $items,
            'cta_title' => trim((string) ($input['cta_title'] ?? $current['cta_title'])),
            'cta_description' => trim((string) ($input['cta_description'] ?? $current['cta_description'])),
            'cta_contact_label' => trim((string) ($input['cta_contact_label'] ?? $current['cta_contact_label'])),
            'cta_contact_url' => $contactUrl,
            'cta_whatsapp_label' => trim((string) ($input['cta_whatsapp_label'] ?? $current['cta_whatsapp_label'])),
        ];

        Setting::set(self::SETTING_KEY, json_encode($payload, JSON_UNESCAPED_UNICODE));

        return $payload;
    }
}
