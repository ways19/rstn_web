<?php

namespace App\Modules\Ppid\Services;

use App\Models\Setting;

class PpidProfileDataService
{
    public const SETTING_KEY = 'ppid_profile_structured_json';

    public static function defaults(): array
    {
        return [
            'intro_paragraph_1' => 'Pejabat Pengelola Informasi dan Dokumentasi (PPID) Pelaksana RSUD R.A.A. Tjokronegoro Kabupaten Purworejo dibentuk berdasarkan Keputusan Direktur RSUD R.A.A. Tjokronegoro Nomor 400.7/227/2026.',
            'intro_paragraph_2' => 'PPID Pelaksana bertugas mengelola, menyimpan, mendokumentasikan, dan menyediakan pelayanan Informasi Publik yang akurat, terpercaya, serta dapat dipertanggungjawabkan di lingkungan rumah sakit sesuai dengan amanat Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik.',
            'sk_number' => 'SK Direktur No. 400.7/227/2026',
            'parent_institution' => 'Pemerintah Kabupaten Purworejo — Dinas Kesehatan Daerah',
            'service_principle' => 'Cepat, Tepat, Transparan & Akuntabel',
            'legal_bases' => [
                [
                    'title' => 'Undang-Undang Nomor 14 Tahun 2008',
                    'description' => 'Tentang Keterbukaan Informasi Publik.',
                ],
                [
                    'title' => 'Undang-Undang Nomor 25 Tahun 2009',
                    'description' => 'Tentang Pelayanan Publik.',
                ],
                [
                    'title' => 'Undang-Undang Nomor 27 Tahun 2022',
                    'description' => 'Tentang Perlindungan Data Pribadi.',
                ],
                [
                    'title' => 'Permendagri Nomor 9 Tahun 2017',
                    'description' => 'Tentang Pedoman Pengelolaan Pelayanan Informasi dan Dokumentasi.',
                ],
                [
                    'title' => 'Peraturan Komisi Informasi RI Nomor 1 Tahun 2021',
                    'description' => 'Tentang Standar Layanan Informasi Publik.',
                ],
                [
                    'title' => 'Keputusan Direktur RSUD R.A.A. Tjokronegoro',
                    'description' => 'Nomor 400.7/227/2026 tentang Pembentukan Tim PPID Pelaksana.',
                ],
            ],
            'atasan_name' => 'dr. Nunik Sulistyaningsih, M.Sc',
            'atasan_position' => 'Direktur RSUD R.A.A. Tjokronegoro',
            'pelaksana_name' => 'Heru Agung Prastowo, S.Kep., Ns., M.M',
            'pelaksana_position' => 'Kepala Bagian Sekretariat',
            'divisions' => [
                [
                    'title' => 'Bidang Pelayanan Informasi dan Dokumentasi',
                    'ketua_name' => 'Supadi, S.Kep., Ns',
                    'ketua_position' => 'Kasie Penunjang Medis',
                    'members' => [
                        ['name' => 'Duwi Yuliani, S.K.M', 'position' => 'Penyuluh Kesehatan Masyarakat Ahli Pertama'],
                        ['name' => 'Haryo Aji Wibowo, S.Kom.', 'position' => 'Pranata TIK'],
                        ['name' => 'Riski Setyaningrum, A.Md.Kep', 'position' => 'Perawat Terampil'],
                    ],
                ],
                [
                    'title' => 'Bidang Pengelola Data dan Klasifikasi Informasi',
                    'ketua_name' => 'Heru Kusworo, S.M',
                    'ketua_position' => 'Kasubbag Perencanaan',
                    'members' => [
                        ['name' => 'Muhammad Wahyu Khoirudin, A.Md', 'position' => 'Pengolah Data dan Informasi'],
                        ['name' => 'Binar Cipta Anggara, A.Md', 'position' => 'Pengolah Data dan Informasi'],
                    ],
                ],
                [
                    'title' => 'Bidang Penyelesaian Sengketa Informasi',
                    'ketua_name' => 'R. Agus Siswanto, S.Kep., M.H.Kes',
                    'ketua_position' => 'Kasubbag Umum dan Kepegawaian',
                    'members' => [
                        ['name' => 'Angga Karisma Putra, A.Md', 'position' => 'Pengolah Data dan Informasi'],
                        ['name' => 'Yuni Tri Kurdiyanti', 'position' => 'Operator Layanan Operasional'],
                    ],
                ],
            ],
            'portal_eppid' => 'rsutjokronegoro.purworejokab.go.id/ppid',
            'website_rsud' => 'rsutjokronegoro.purworejokab.go.id',
            'email' => 'rsutjokronegoro@purworejokab.go.id',
            'phone' => '(0275) 2973040',
            'address' => 'Jalan Soekarno Hatta No. 12, Purworejo, Jawa Tengah 54171',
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

        return array_merge($defaults, $decoded);
    }

    public static function save(array $input): array
    {
        $current = self::get();

        $legalBases = [];
        foreach (($input['legal_bases'] ?? []) as $row) {
            if (!is_array($row)) {
                continue;
            }
            $title = trim((string) ($row['title'] ?? ''));
            $desc = trim((string) ($row['description'] ?? ''));
            if ($title === '' && $desc === '') {
                continue;
            }
            $legalBases[] = [
                'title' => $title,
                'description' => $desc,
            ];
        }

        $divisions = [];
        foreach (($input['divisions'] ?? []) as $div) {
            if (!is_array($div)) {
                continue;
            }
            $divTitle = trim((string) ($div['title'] ?? ''));
            $ketuaName = trim((string) ($div['ketua_name'] ?? ''));
            $ketuaPos = trim((string) ($div['ketua_position'] ?? ''));

            $members = [];
            foreach (($div['members'] ?? []) as $m) {
                if (!is_array($m)) {
                    continue;
                }
                $mName = trim((string) ($m['name'] ?? ''));
                $mPos = trim((string) ($m['position'] ?? ''));
                if ($mName === '' && $mPos === '') {
                    continue;
                }
                $members[] = [
                    'name' => $mName,
                    'position' => $mPos,
                ];
            }

            if ($divTitle === '' && $ketuaName === '' && empty($members)) {
                continue;
            }

            $divisions[] = [
                'title' => $divTitle ?: 'Bidang PPID',
                'ketua_name' => $ketuaName,
                'ketua_position' => $ketuaPos,
                'members' => $members,
            ];
        }

        $payload = [
            'intro_paragraph_1' => trim((string) ($input['intro_paragraph_1'] ?? $current['intro_paragraph_1'])),
            'intro_paragraph_2' => trim((string) ($input['intro_paragraph_2'] ?? $current['intro_paragraph_2'])),
            'sk_number' => trim((string) ($input['sk_number'] ?? $current['sk_number'])),
            'parent_institution' => trim((string) ($input['parent_institution'] ?? $current['parent_institution'])),
            'service_principle' => trim((string) ($input['service_principle'] ?? $current['service_principle'])),
            'legal_bases' => $legalBases,
            'atasan_name' => trim((string) ($input['atasan_name'] ?? $current['atasan_name'])),
            'atasan_position' => trim((string) ($input['atasan_position'] ?? $current['atasan_position'])),
            'pelaksana_name' => trim((string) ($input['pelaksana_name'] ?? $current['pelaksana_name'])),
            'pelaksana_position' => trim((string) ($input['pelaksana_position'] ?? $current['pelaksana_position'])),
            'divisions' => $divisions,
            'portal_eppid' => trim((string) ($input['portal_eppid'] ?? $current['portal_eppid'])),
            'website_rsud' => trim((string) ($input['website_rsud'] ?? $current['website_rsud'])),
            'email' => trim((string) ($input['email'] ?? $current['email'])),
            'phone' => trim((string) ($input['phone'] ?? $current['phone'])),
            'address' => trim((string) ($input['address'] ?? $current['address'])),
        ];

        Setting::set(self::SETTING_KEY, json_encode($payload, JSON_UNESCAPED_UNICODE));

        return $payload;
    }
}
