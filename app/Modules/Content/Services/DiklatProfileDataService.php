<?php

namespace App\Modules\Content\Services;

use App\Models\Setting;

class DiklatProfileDataService
{
    public const SETTING_KEY = 'diklat_profile_structured_json';

    public static function defaults(): array
    {
        return [
            'intro_title' => 'Profil Singkat Unit Diklat',
            'intro_subtitle' => 'Mengenal peran dan tanggung jawab Unit Pendidikan & Pelatihan RSUD R.A.A. Tjokronegoro.',
            'intro_text' => 'Unit Pendidikan dan Pelatihan (Diklat) RSUD R.A.A. Tjokronegoro bertugas menyelenggarakan, memfasilitasi, serta mengevaluasi program pendidikan klinis profesi kesehatan dan pengembangan keprofesian berkelanjutan guna mendukung mutu pelayanan rumah sakit yang berorientasi pada keselamatan pasien.',
            'highlights' => [
                'Kepaniteraan Klinik & Praktik Profesi',
                'Pelatihan & Workshop Ber-SKP Kemenkes',
                'Kemitraan Institusi Pendidikan (MoU/PKO)',
            ],
            'functions' => [
                [
                    'title' => 'Perencanaan, Evaluasi, dan Mutu Pendidikan & Pelatihan Internal',
                    'description' => 'Merumuskan rencana kerja pelatihan SDM internal, audit mutu kepaniteraan klinik, serta evaluasi pencapaian kompetensi tenaga kesehatan rumah sakit.',
                    'tag' => 'Perencanaan & Evaluasi',
                ],
                [
                    'title' => 'Penyelenggaraan Pendidikan dan Pelatihan',
                    'description' => 'Melaksanakan kepaniteraan klinik dokter muda (Co-Ass), praktik profesi perawat/bidan dan tenaga kesehatan lainnya, kursus klinis, seminar, serta workshop ber-SKP Kemenkes.',
                    'tag' => 'Pendidikan & Pengembangan',
                ],
                [
                    'title' => 'Administrasi Kerja Sama Pendidikan dan Pelatihan',
                    'description' => 'Mengelola legalitas nota kesepahaman (MoU), perjanjian kerja sama operasional (PKO), registrasi peserta didik eksternal, dan koordinasi dengan institusi pendidikan mitra.',
                    'tag' => 'Administrasi & Kemitraan',
                ],
            ],
            'commitment_title' => 'Mendukung Pendidikan Kesehatan yang Berkualitas',
            'commitment_text' => 'Unit Diklat senantiasa berkomitmen menyelenggarakan kegiatan edukatif berstandar etik tinggi, profesional, dan akuntabel demi kemajuan dunia kesehatan di Purworejo dan Indonesia.',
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
        return is_array($decoded) ? array_merge($defaults, $decoded) : $defaults;
    }

    public static function save(array $input): array
    {
        $current = self::get();

        $highlights = [];
        foreach (($input['highlights'] ?? []) as $h) {
            $v = trim((string) $h);
            if ($v !== '') {
                $highlights[] = $v;
            }
        }

        $functions = [];
        foreach (($input['functions'] ?? []) as $fn) {
            if (!is_array($fn)) continue;
            $t = trim((string) ($fn['title'] ?? ''));
            $d = trim((string) ($fn['description'] ?? ''));
            $tag = trim((string) ($fn['tag'] ?? ''));
            if ($t === '' && $d === '') continue;
            $functions[] = ['title' => $t, 'description' => $d, 'tag' => $tag];
        }

        $payload = [
            'intro_title' => trim((string) ($input['intro_title'] ?? $current['intro_title'])),
            'intro_subtitle' => trim((string) ($input['intro_subtitle'] ?? $current['intro_subtitle'])),
            'intro_text' => trim((string) ($input['intro_text'] ?? $current['intro_text'])),
            'highlights' => $highlights,
            'functions' => $functions,
            'commitment_title' => trim((string) ($input['commitment_title'] ?? $current['commitment_title'])),
            'commitment_text' => trim((string) ($input['commitment_text'] ?? $current['commitment_text'])),
        ];

        Setting::set(self::SETTING_KEY, json_encode($payload, JSON_UNESCAPED_UNICODE));

        return $payload;
    }
}
