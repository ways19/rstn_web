<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class PoliklinikRawatJalanSeeder extends Seeder
{
    public function run(): void
    {
        $rawatJalan = Service::where('slug', 'rawat-jalan')->first();

        if (! $rawatJalan) {
            return;
        }

        $rawatJalan->update([
            'tag' => '16 Poliklinik Spesialis',
            'is_active' => true,
        ]);

        $defaultImage = $rawatJalan->image ?: '/images/hospital-room-360.jpg';

        $polis = [
            [
                'title' => 'Poli Mata',
                'slug' => 'poli-mata',
                'tag' => null,
                'excerpt' => 'Pemeriksaan ketajaman mata, skrining katarak, dan glaukoma.',
                'description' => "Poliklinik Mata RSUD R.A.A. Tjokronegoro memberikan pelayanan kesehatan mata yang komprehensif, mulai dari pemeriksaan kesehatan mata umum, skrining tajam penglihatan dan uji refraksi, evaluasi katarak dan glaukoma, penanganan infeksi serta alergi mata, hingga konsultasi dan persiapan tindakan bedah mata.\n\nDilengkapi fasilitas diagnostik yang modern dan terpadu serta didukung oleh dokter spesialis mata (oftalmologi) dan staf medis berpengalaman, Poliklinik Mata berkomitmen menyediakan layanan pemeriksaan yang akurat, efektif, dan mengutamakan kenyamanan serta keselamatan pasien.",
                'facilities' => [
                    'Pemeriksaan Refraksi & Ketajaman Penglihatan',
                    'Skrining & Konsultasi Katarak',
                    'Pemeriksaan Tekanan Bola Mata (Glaukoma)',
                    'Penanganan Infeksi & Gangguan Mata',
                ],
                'order' => 1,
            ],
            [
                'title' => 'Poli Jiwa',
                'slug' => 'poli-jiwa',
                'tag' => null,
                'excerpt' => 'Konsultasi kesehatan jiwa, penanganan stres, dan depresi.',
                'description' => 'Poliklinik Jiwa (Psikiatri) memberikan pendampingan, konseling, terapi farmakologis maupun psikoterapi medis secara profesional dengan menjaga privasi dan kenyamanan pasien.',
                'facilities' => [
                    'Konsultasi Dokter Spesialis Kedokteran Jiwa (Psikiater)',
                    'Penanganan Kecemasan, Depresi & Gangguan Tidur',
                    'Psikoterapi & Konseling Medis',
                    'Pemeriksaan & Surat Keterangan Kesehatan Jiwa',
                ],
                'order' => 2,
            ],
            [
                'title' => 'Poli Orthopedi',
                'slug' => 'poli-orthopedi',
                'tag' => null,
                'excerpt' => 'Penanganan cedera tulang, sendi, dan patah tulang.',
                'description' => 'Poliklinik Orthopedi melayani konsultasi dan penatalaksanaan cedera muskuloskeletal, patah tulang, nyeri sendi, cedera olahraga, serta kontrol pasca tindakan operasi orthopedi.',
                'facilities' => [
                    'Konsultasi Dokter Spesialis Orthopedi & Traumatologi',
                    'Penanganan Cedera Tulang & Sendi',
                    'Kontrol Pasca Operasi Patah Tulang',
                    'Evaluasi Nyeri Lutut & Tulang Belakang',
                ],
                'order' => 3,
            ],
            [
                'title' => 'Poli THT-KL',
                'slug' => 'poli-tht-kl',
                'tag' => null,
                'excerpt' => 'Pemeriksaan gangguan telinga, hidung, dan tenggorok.',
                'description' => 'Poliklinik THT-KL melayani pemeriksaan, diagnosis, dan tindakan medis untuk gangguan pendengaran, infeksi telinga, sinusitis, alergi hidung, gangguan tenggorok, serta kelainan kepala leher.',
                'facilities' => [
                    'Konsultasi Dokter Spesialis THT-KL',
                    'Pemeriksaan Telinga, Hidung & Tenggorok',
                    'Tindakan Pembersihan Telinga & Benda Asing',
                    'Penanganan Sinusitis, Rhinitis & Amandel',
                ],
                'order' => 4,
            ],
            [
                'title' => 'Poli Penyakit Dalam',
                'slug' => 'poli-penyakit-dalam',
                'tag' => null,
                'excerpt' => 'Diagnosis dan penanganan penyakit organ dalam dewasa.',
                'description' => 'Poliklinik Penyakit Dalam melayani konsultasi dan penatalaksanaan komprehensif penyakit metabolik, endokrin, kardiovaskular non-invasif, gangguan saluran cerna, hati, ginjal, serta penyakit infeksi dewasa oleh dokter spesialis penyakit dalam berpengalaman.',
                'facilities' => [
                    'Konsultasi Dokter Spesialis Penyakit Dalam',
                    'Manajemen Diabetes Melitus & Tiroid',
                    'Penanganan Hipertensi & Gangguan Ginjal',
                    'Pemeriksaan & Terapi Gangguan Saluran Cerna',
                    'Skrining Penyakit Kronis & Metabolik',
                ],
                'order' => 5,
            ],
            [
                'title' => 'Poli Anak',
                'slug' => 'poli-anak',
                'tag' => null,
                'excerpt' => 'Pelayanan kesehatan anak, imunisasi, dan tumbuh kembang.',
                'description' => 'Poliklinik Anak memberikan pelayanan kesehatan terpadu bagi bayi baru lahir hingga remaja, mencakup imunisasi dasar & lanjutan, pemantauan tumbuh kembang dan gizi anak, serta penanganan berbagai penyakit infeksi dan alergi anak.',
                'facilities' => [
                    'Konsultasi Dokter Spesialis Anak',
                    'Imunisasi Dasar & Lanjutan',
                    'Pemantauan Tumbuh Kembang & Gizi Anak',
                    'Penanganan Alergi & Asma Anak',
                    'Konsultasi Kesehatan Bayi Baru Lahir',
                ],
                'order' => 6,
            ],
            [
                'title' => 'Poli Obgyn (Kebidanan & Kandungan)',
                'slug' => 'poli-obgyn',
                'tag' => null,
                'excerpt' => 'Pemeriksaan kehamilan, USG, dan kesehatan kandungan.',
                'description' => 'Poliklinik Obgyn (Kebidanan & Kandungan) melayani pemeriksaan kehamilan terpadu (ANC), pemeriksaan USG kandungan, konsultasi program kehamilan, pelayanan kontrasepsi (KB), serta penanganan berbagai gangguan kesehatan reproduksi wanita.',
                'facilities' => [
                    'Pemeriksaan Kehamilan Berkala (ANC)',
                    'Pemeriksaan USG Kandungan',
                    'Konsultasi Persalinan & Program Hamil',
                    'Pelayanan KB & Kesehatan Reproduksi Wanita',
                ],
                'order' => 7,
            ],
            [
                'title' => 'Poli Saraf',
                'slug' => 'poli-saraf',
                'tag' => null,
                'excerpt' => 'Penanganan stroke, saraf terjepit, dan nyeri kepala.',
                'description' => 'Poliklinik Saraf (Neurologi) melayani pemeriksaan dan terapi gangguan sistem saraf pusat maupun tepi, termasuk pencegahan & kontrol pasca stroke, migrain, nyeri pinggang/saraf terjepit, serta gangguan kejang.',
                'facilities' => [
                    'Konsultasi Dokter Spesialis Saraf (Neurologi)',
                    'Penanganan & Kontrol Pasca Stroke',
                    'Terapi Nyeri Kepala & Saraf Terjepit',
                    'Penanganan Epilepsi & Gangguan Saraf Tepi',
                ],
                'order' => 8,
            ],
            [
                'title' => 'Poli Rehabilitasi Medik',
                'slug' => 'poli-rehabilitasi-medik',
                'tag' => null,
                'excerpt' => 'Fisioterapi dan pemulihan fungsi fisik serta gerak.',
                'description' => 'Poliklinik Kedokteran Fisik & Rehabilitasi membantu pemulihan kemampuan fungsional pasien pasca stroke, pasca operasi, cedera otot/sendi, maupun gangguan gerak melalui program terapi terukur.',
                'facilities' => [
                    'Konsultasi Dokter Spesialis Kedokteran Fisik & Rehabilitasi',
                    'Layanan Fisioterapi & Latihan Gerak Fungsional',
                    'Rehabilitasi Pasca Stroke & Pasca Trauma',
                    'Terapi Modalitas Nyeri Otot & Sendi',
                ],
                'order' => 9,
            ],
            [
                'title' => 'Poli Bedah',
                'slug' => 'poli-bedah',
                'tag' => null,
                'excerpt' => 'Konsultasi bedah umum dan tindakan bedah minor.',
                'description' => 'Poliklinik Bedah melayani konsultasi pra-operasi, perawatan luka pasca operasi, tindakan bedah minor rawat jalan, serta evaluasi dan persiapan tindakan operatif bedah umum.',
                'facilities' => [
                    'Konsultasi Dokter Spesialis Bedah Umum',
                    'Perawatan Luka Kronis & Pasca Operasi',
                    'Tindakan Bedah Minor Rawat Jalan',
                    'Evaluasi Hernia, Lipoma & Tumor Jinak',
                ],
                'order' => 10,
            ],
            [
                'title' => 'Poli Jantung dan Pembuluh Darah',
                'slug' => 'poli-jantung-dan-pembuluh-darah',
                'tag' => null,
                'excerpt' => 'Pemeriksaan kesehatan jantung dan rekam EKG.',
                'description' => 'Poliklinik Jantung dan Pembuluh Darah melayani konsultasi, deteksi dini, serta pengelolaan penyakit kardiovaskular seperti hipertensi, penyakit jantung koroner, gagal jantung, dan gangguan irama jantung.',
                'facilities' => [
                    'Konsultasi Dokter Spesialis Jantung & Pembuluh Darah',
                    'Pemeriksaan Rekam Jantung (EKG)',
                    'Evaluasi & Kontrol Penyakit Jantung Koroner',
                    'Manajemen Hipertensi & Gagal Jantung',
                ],
                'order' => 11,
            ],
            [
                'title' => 'Poli Psikologi',
                'slug' => 'poli-psikologi',
                'tag' => null,
                'excerpt' => 'Konseling psikologis dan asesmen kesehatan mental.',
                'description' => 'Poliklinik Psikologi menyediakan layanan konseling individu maupun keluarga, asesmen psikologis klinis, evaluasi kesiapan sekolah & tumbuh kembang, serta pendampingan pengelolaan stres dan emosi.',
                'facilities' => [
                    'Konseling Psikologi Individu & Keluarga',
                    'Asesmen & Tes Psikologi Klinis',
                    'Evaluasi Tumbuh Kembang Anak & Remaja',
                    'Pendampingan Manajemen Stres & Regulasi Emosi',
                ],
                'order' => 12,
            ],
            [
                'title' => 'Poli Kulit dan Kelamin',
                'slug' => 'poli-kulit-dan-kelamin',
                'tag' => null,
                'excerpt' => 'Konsultasi kesehatan kulit, alergi, dan dermatologi.',
                'description' => 'Poliklinik Kulit dan Kelamin (Dermatologi & Venereologi) melayani konsultasi dan terapi berbagai masalah kulit, alergi, infeksi jamur/bakteri/virus, eksim, jerawat, serta kesehatan kulit lainnya.',
                'facilities' => [
                    'Konsultasi Dokter Spesialis Kulit & Kelamin (Dermatologi & Venereologi)',
                    'Penanganan Alergi & Infeksi Kulit',
                    'Terapi Dermatitis & Gangguan Kulit Kronis',
                    'Tindakan Medis Dermatologi Rawat Jalan',
                ],
                'order' => 13,
            ],
            [
                'title' => 'Poli Gigi Bedah Mulut',
                'slug' => 'poli-gigi-bedah-mulut',
                'tag' => null,
                'excerpt' => 'Bedah mulut, gigi bungsu, dan penanganan rahang.',
                'description' => 'Poliklinik Gigi Bedah Mulut melayani penanganan khusus bedah rongga mulut, operasi odontektomi gigi bungsu impaksi, penatalaksanaan lesi/kista rahang, serta tindakan bedah maksilofasial.',
                'facilities' => [
                    'Konsultasi Dokter Gigi Spesialis Bedah Mulut & Maksilofasial',
                    'Operasi Pencabutan Gigi Bungsu Impaksi (Odontektomi)',
                    'Penanganan Kista & Tumor Rongga Mulut',
                    'Tindakan Bedah Mulut Minor Rawat Jalan',
                ],
                'order' => 14,
            ],
            [
                'title' => 'Poli Gigi Orthodonti',
                'slug' => 'poli-gigi-orthodonti',
                'tag' => null,
                'excerpt' => 'Perataan susunan gigi, behel, dan estetika senyum.',
                'description' => 'Poliklinik Gigi Orthodonti melayani perawatan perataan gigi (kawat gigi/behel), koreksi hubungan rahang dan gigitan (maloklusi), serta pembuatan dan kontrol alat retensi gigi pasca perawatan.',
                'facilities' => [
                    'Konsultasi Dokter Gigi Spesialis Orthodonti',
                    'Pemasangan Kawat Gigi (Behel) Logam & Estetik',
                    'Koreksi Susunan Gigi & Gigitan (Maloklusi)',
                    'Pembuatan & Kontrol Retainer Gigi',
                ],
                'order' => 15,
            ],
            [
                'title' => 'Poli Paru',
                'slug' => 'poli-paru',
                'tag' => null,
                'excerpt' => 'Pemeriksaan penyakit paru dan saluran pernapasan.',
                'description' => 'Poliklinik Paru melayani diagnosis dan penatalaksanaan komprehensif gangguan pernapasan akut maupun kronis termasuk asma, PPOK, infeksi paru, serta layanan pengobatan tuberkulosis (TBC) terpadu.',
                'facilities' => [
                    'Konsultasi Dokter Spesialis Paru (Pulmonologi)',
                    'Penanganan Asma & PPOK',
                    'Layanan Pengobatan TBC Terpadu (DOTS)',
                    'Evaluasi Infeksi Saluran Pernapasan & Batuk Kronis',
                ],
                'order' => 16,
            ],
        ];

        // Bersihkan data sub-layanan poli rawat jalan lama agar sinkron 16 poli baru
        Service::where('parent_id', $rawatJalan->id)->delete();

        foreach ($polis as $poli) {
            Service::create([
                'parent_id' => $rawatJalan->id,
                'title' => $poli['title'],
                'slug' => $poli['slug'],
                'category' => 'rawat-jalan',
                'tag' => $poli['tag'],
                'excerpt' => $poli['excerpt'],
                'description' => $poli['description'],
                'facilities' => $poli['facilities'],
                'image' => $defaultImage,
                'image_360' => $defaultImage,
                'order' => $poli['order'],
                'is_active' => true,
            ]);
        }
    }
}
