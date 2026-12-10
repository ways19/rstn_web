<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        if (Schema::hasTable('menus')) {
            $layananMenu = DB::table('menus')
                ->where('location', 'public')
                ->whereNull('parent_id')
                ->where('title', 'Layanan')
                ->first();

            if ($layananMenu) {
                $menuExists = DB::table('menus')
                    ->where('location', 'public')
                    ->where('parent_id', $layananMenu->id)
                    ->where('url', '/layanan?kategori=penunjang-non-medis')
                    ->exists();

                if (! $menuExists) {
                    $nextOrder = ((int) DB::table('menus')->where('parent_id', $layananMenu->id)->max('order')) + 1;

                    DB::table('menus')->insert([
                        'location' => 'public',
                        'parent_id' => $layananMenu->id,
                        'title' => 'Penunjang Non Medis',
                        'url' => '/layanan?kategori=penunjang-non-medis',
                        'order' => $nextOrder,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }

        if (! Schema::hasTable('services')) {
            return;
        }

        // 1. Pastikan Instalasi Sanitasi tersedia sebagai layanan induk Penunjang Non Medis
        $sanitasi = DB::table('services')->where('slug', 'sanitasi')->first();
        if (! $sanitasi) {
            $nextParentOrder = ((int) DB::table('services')->whereNull('parent_id')->max('order')) + 1;
            $sanitasiId = DB::table('services')->insertGetId([
                'parent_id' => null,
                'title' => 'Sanitasi',
                'slug' => 'sanitasi',
                'category' => 'penunjang-non-medis',
                'tag' => 'Penunjang Non Medis',
                'excerpt' => 'Instalasi Sanitasi meliputi layanan CSSD (Sterilisasi Sentral), Laundry & Linen, serta Kesehatan Lingkungan (Kesling) rumah sakit.',
                'description' => 'Instalasi Sanitasi RSUD R.A.A. Tjokronegoro berperan menjaga mutu kebersihan, sterilitas alat medis, pengelolaan linen, serta kesehatan lingkungan rumah sakit sesuai standar pencegahan dan pengendalian infeksi (PPI).',
                'facilities' => json_encode([
                    ['title' => 'CSSD (Sterilisasi Sentral)', 'description' => 'Pemrosesan, dekontaminasi, pengemasan, dan sterilisasi instrumen medis secara terpusat.'],
                    ['title' => 'Laundry & Pengelolaan Linen', 'description' => 'Pencucian, disinfeksi, dan distribusi linen bersih higienis untuk seluruh ruang perawatan.'],
                    ['title' => 'Kesling (Kesehatan Lingkungan)', 'description' => 'Pengelolaan limbah medis dan non-medis, IPAL, kualitas air, udara, serta pengendalian vektor.'],
                ], JSON_UNESCAPED_UNICODE),
                'order' => $nextParentOrder,
                'is_active' => true,
                'show_in_slider_unggulan' => false,
                'show_in_slider_penawaran' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        } else {
            $sanitasiId = $sanitasi->id;
        }

        // 2. Sub-layanan di bawah Sanitasi: CSSD, Laundry, Kesling
        $sanitasiChildren = [
            [
                'slug' => 'cssd',
                'title' => 'CSSD',
                'tag' => 'Sanitasi',
                'excerpt' => 'Central Sterile Supply Department — layanan sterilisasi sentral instrumen dan bahan medis habis pakai.',
                'description' => 'Unit CSSD (Central Sterile Supply Department) bertanggung jawab menerima, mendekontaminasi, membersihkan, mengemas, mensterilkan, menyimpan, dan mendistribusikan instrumen serta bahan medis steril ke seluruh unit pelayanan rumah sakit dengan standar mutu PPI.',
                'facilities' => [
                    ['title' => 'Dekontaminasi & Pencucian Instrumen', 'description' => 'Pembersihan instrumen medis bekas pakai menggunakan prosedur dan cairan disinfektan standar.'],
                    ['title' => 'Sterilisasi Autoklaf Tervalidasi', 'description' => 'Proses sterilisasi uap bertekanan tinggi dengan pemantauan indikator kimia dan biologi.'],
                    ['title' => 'Distribusi Instrumen Steril', 'description' => 'Penyimpanan di ruang steril terkendali dan pendistribusian aman ke ruang operasi serta rawat inap.'],
                ],
                'order' => 1,
            ],
            [
                'slug' => 'laundry',
                'title' => 'Laundry',
                'tag' => 'Sanitasi',
                'excerpt' => 'Pengelolaan, pencucian, disinfeksi, dan distribusi linen rumah sakit yang higienis dan aman.',
                'description' => 'Unit Laundry melayani pencucian, penyetrikaan, penyimpanan, dan pendistribusian seluruh linen rumah sakit dengan pemisahan ketat antara linen infeksius dan non-infeksius guna mencegah infeksi silang.',
                'facilities' => [
                    ['title' => 'Pemisahan Linen Infeksius & Non-Infeksius', 'description' => 'Alur penanganan terpisah mulai dari pengambilan hingga pencucian untuk mencegah kontaminasi silang.'],
                    ['title' => 'Pencucian & Disinfeksi Standar RS', 'description' => 'Penggunaan mesin cuci industri dengan suhu dan bahan kimia disinfektan sesuai standar kesehatan.'],
                    ['title' => 'Distribusi Linen Bersih Terjadwal', 'description' => 'Pengantaran linen bersih dan siap pakai secara rutin ke ruang rawat inap, IGD, dan ruang tindakan.'],
                ],
                'order' => 2,
            ],
            [
                'slug' => 'kesling',
                'title' => 'Kesling',
                'tag' => 'Sanitasi',
                'excerpt' => 'Kesehatan Lingkungan — pengelolaan limbah medis, IPAL, kualitas air, udara, dan sanitasi lingkungan RS.',
                'description' => 'Unit Kesehatan Lingkungan (Kesling) menyelenggarakan penyehatan lingkungan rumah sakit meliputi pengelolaan limbah B3 medis dan domestik, pengoperasian Instalasi Pengolahan Air Limbah (IPAL), pemantauan kualitas air bersih, udara ruangan, serta pengendalian vektor dan binatang pengganggu.',
                'facilities' => [
                    ['title' => 'Pengelolaan Limbah Medis & B3', 'description' => 'Pemilahan, penyimpanan sementara di TPS B3 berizin, dan pengelolaan limbah medis sesuai regulasi.'],
                    ['title' => 'Instalasi Pengolahan Air Limbah (IPAL)', 'description' => 'Pengolahan air limbah cair rumah sakit secara terpadu agar memenuhi baku mutu lingkungan.'],
                    ['title' => 'Pemantauan Kualitas Air, Udara & Vektor', 'description' => 'Pengawasan rutin kualitas air bersih, suhu/kelembapan ruangan, serta pengendalian serangga dan tikus.'],
                ],
                'order' => 3,
            ],
        ];

        foreach ($sanitasiChildren as $child) {
            if (DB::table('services')->where('slug', $child['slug'])->exists()) {
                continue;
            }

            DB::table('services')->insert([
                'parent_id' => $sanitasiId,
                'title' => $child['title'],
                'slug' => $child['slug'],
                'category' => 'penunjang-non-medis',
                'tag' => $child['tag'],
                'excerpt' => $child['excerpt'],
                'description' => $child['description'],
                'facilities' => json_encode($child['facilities'], JSON_UNESCAPED_UNICODE),
                'order' => $child['order'],
                'is_active' => true,
                'show_in_slider_unggulan' => false,
                'show_in_slider_penawaran' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 3. Pindahkan Instalasi Gizi ke kategori Penunjang Non Medis (atau buat jika belum ada)
        $gizi = DB::table('services')->where('slug', 'instalasi-gizi')->first();
        if ($gizi) {
            DB::table('services')
                ->where('id', $gizi->id)
                ->update([
                    'category' => 'penunjang-non-medis',
                    'is_active' => true,
                    'updated_at' => $now,
                ]);
        } else {
            $nextParentOrder = ((int) DB::table('services')->whereNull('parent_id')->max('order')) + 1;
            DB::table('services')->insert([
                'parent_id' => null,
                'title' => 'Instalasi Gizi',
                'slug' => 'instalasi-gizi',
                'category' => 'penunjang-non-medis',
                'tag' => 'Penunjang Non Medis',
                'excerpt' => 'Penyelenggaraan makanan pasien, asuhan nutrisi klinis, dan konsultasi diet rumah sakit.',
                'description' => 'Instalasi Gizi RSUD R.A.A. Tjokronegoro menyelenggarakan pelayanan gizi rumah sakit yang meliputi penyelenggaraan makanan pasien sesuai standar diet, asuhan gizi rawat inap, serta konsultasi gizi rawat jalan.',
                'facilities' => json_encode([
                    ['title' => 'Penyelenggaraan Makanan Pasien', 'description' => 'Pengolahan dan penyajian makanan higienis sesuai kebutuhan kalori dan diet klinis pasien.'],
                    ['title' => 'Asuhan Gizi Rawat Inap', 'description' => 'Pemantauan status nutrisi pasien rawat inap oleh ahli gizi terlatih.'],
                    ['title' => 'Konsultasi Diet & Gizi', 'description' => 'Edukasi dan perencanaan pola makan khusus untuk pasien maupun keluarga.'],
                ], JSON_UNESCAPED_UNICODE),
                'order' => $nextParentOrder,
                'is_active' => true,
                'show_in_slider_unggulan' => false,
                'show_in_slider_penawaran' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        // Menu and service entries are editable in the CMS. Keep existing rows on rollback.
    }
};
