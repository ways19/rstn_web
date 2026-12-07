<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class RuangRawatInapSeeder extends Seeder
{
    public function run(): void
    {
        $rawatInap = Service::where('slug', 'rawat-inap')->first();

        if (! $rawatInap) {
            return;
        }

        $defaultImage = $rawatInap->image ?: '/images/hospital-room-360.jpg';

        $rooms = [
            [
                'title' => 'Ruang Cendrawasih',
                'slug' => 'ruang-cendrawasih',
                'tag' => 'VVIP',
                'excerpt' => 'Kamar 1 pasien yang tenang dengan fasilitas lengkap.',
                'description' => 'Ruang Cendrawasih (VVIP) menghadirkan ruang perawatan privat untuk 1 pasien dengan interior modern dan nyaman. Sangat ideal bagi pasien yang mengutamakan ketenangan selama proses pemulihan kesehatan.',
                'facilities' => [
                    '1 Tempat Tidur Pasien Elektrik',
                    'Sofa Bed untuk Penunggu Pasien',
                    'Kamar Mandi Dalam dengan Water Heater',
                    'AC, TV LED, Kulkas & Lemari Pakaian',
                    'Nurse Call System di Samping Ranjang',
                    'Konsultasi Gizi & Menu Pasien Berkualitas',
                ],
                'order' => 1,
            ],
            [
                'title' => 'Ruang Kolibri',
                'slug' => 'ruang-kolibri',
                'tag' => 'VIP',
                'excerpt' => 'Kamar perawatan privat (1 bed) nyaman dan higienis.',
                'description' => 'Ruang Kolibri (VIP) menyediakan akomodasi 1 tempat tidur dalam suasana yang tenang dan higienis. Dilengkapi berbagai fasilitas pendukung untuk memudahkan pendamping dan mempercepat masa pemulihan pasien.',
                'facilities' => [
                    '1 Tempat Tidur Pasien Adjustable',
                    'Kursi / Sofa Istirahat Penunggu',
                    'Kamar Mandi Dalam',
                    'AC, TV LED & Lemari Pasien',
                    'Nurse Call 24 Jam',
                    'Asuhan Keperawatan Profesional',
                ],
                'order' => 2,
            ],
            [
                'title' => 'Ruang Jalak',
                'slug' => 'ruang-jalak',
                'tag' => 'Kelas I',
                'excerpt' => 'Kamar semi-privat (2 bed) bersih dan nyaman.',
                'description' => 'Ruang Jalak merupakan ruang perawatan Kelas I dengan kapasitas 2 ranjang pasien per kamar. Dikelola dengan standar kebersihan tinggi dan sirkulasi udara yang baik untuk kenyamanan bersama.',
                'facilities' => [
                    '2 Tempat Tidur Pasien per Ruangan',
                    'Tirai Penyekat Antar Tempat Tidur',
                    'Kamar Mandi Dalam',
                    'Pendingin Ruangan (AC) & TV',
                    'Meja Makan Pasien (Overbed Table) & Kursi Penunggu',
                    'Nurse Call di Masing-masing Ranjang',
                ],
                'order' => 3,
            ],
            [
                'title' => 'Ruang Gelatik',
                'slug' => 'ruang-gelatik',
                'tag' => 'Kelas II',
                'excerpt' => 'Ruang perawatan (3–4 bed) rapi berpendingin AC.',
                'description' => 'Ruang Gelatik melayani pasien rawat inap Kelas II dengan fasilitas kamar yang memadai, higienis, dan teratur. Setiap tempat tidur memiliki tirai penyekat untuk tetap menjaga privasi pasien.',
                'facilities' => [
                    '3–4 Tempat Tidur Pasien per Ruangan',
                    'Tirai Penyekat di Setiap Ranjang',
                    'Kamar Mandi Bersih dalam Ruangan',
                    'Pendingin Udara (AC) & Kipas',
                    'Nurse Call System & Meja Pasien',
                    'Pengawasan Tenaga Perawat 24 Jam',
                ],
                'order' => 4,
            ],
            [
                'title' => 'Ruang Kenari',
                'slug' => 'ruang-kenari',
                'tag' => 'Kelas III',
                'excerpt' => 'Ruang rawat inap reguler standar pelayanan BPJS.',
                'description' => 'Ruang Kenari melayani perawatan rawat inap Kelas III dengan standar pelayanan medis yang sama unggulnya, mengutamakan kebersihan, keamanan, dan keselamatan pasien tanpa diskriminasi.',
                'facilities' => [
                    'Tempat Tidur Pasien Standar Medis',
                    'Tirai Pemisah Antar Pasien',
                    'Kamar Mandi Pasien Bersih & Terawat',
                    'Sirkulasi Udara Baik & Ventilasi Luas',
                    'Nurse Call di Dekat Pasien',
                    'Layanan Medis & Keperawatan Penuh 24 Jam',
                ],
                'order' => 5,
            ],
            [
                'title' => 'Ruang Nuri',
                'slug' => 'ruang-nuri',
                'tag' => 'Kelas III (Anak)',
                'excerpt' => 'Ruang rawat inap anak yang ramah, nyaman, dan bersahabat.',
                'description' => 'Ruang Nuri merupakan ruang perawatan rawat inap khusus anak (pediatrik) di RSUD R.A.A. Tjokronegoro yang dirancang dengan lingkungan ramah anak, bersih, dan menenangkan. Didukung oleh dokter spesialis anak (Sp.A) dan tim perawat anak yang hangat untuk mempercepat proses pemulihan si kecil.',
                'facilities' => [
                    'Tempat Tidur Pasien Anak Berpengaman (Pediatric Bed)',
                    'Sofa & Tempat Istirahat Penunggu Pasien',
                    'Kamar Mandi Dalam Bersih & Ramah Anak',
                    'Pendingin Ruangan (AC) & TV LED',
                    'Nurse Call System di Samping Ranjang Pasien',
                    'Pengawasan Dokter Spesialis Anak & Perawat 24 Jam',
                ],
                'order' => 6,
            ],
            [
                'title' => 'Ruang Kasuari',
                'slug' => 'ruang-kasuari',
                'tag' => 'Kebidanan',
                'excerpt' => 'Ruang perawatan bersalin dan pemulihan ibu.',
                'description' => 'Ruang Kasuari merupakan instalasi perawatan khusus ibu melahirkan dan pemulihan pasca bersalin. Didukung bidan dan dokter spesialis obstetri-ginekologi (Sp.OG) yang siaga mendampingi ibu dan bayi.',
                'facilities' => [
                    'Ruang Perawatan Ibu Pasca Melahirkan',
                    'Fasilitas Rawat Gabung (Rooming-in) Ibu & Bayi',
                    'Dukungan Inisiasi Menyusu Dini (IMD) & Konseling ASI',
                    'Ruang Pemeriksaan & Pemantauan Bidan 24 Jam',
                    'Kamar Mandi Khusus Pasien Nifas',
                    'Sistem Keamanan & Kunjungan Terpantau',
                ],
                'order' => 7,
            ],
            [
                'title' => 'Ruang Perinatologi',
                'slug' => 'ruang-perinatologi',
                'tag' => 'Perawatan Bayi Baru Lahir',
                'excerpt' => 'Perawatan khusus dan observasi bayi baru lahir.',
                'description' => 'Ruang Perinatologi menyediakan perawatan khusus bagi bayi baru lahir dengan kondisi medis tertentu, seperti kelahiran prematur, bayi berat lahir rendah (BBLR), ikterus (kuning), atau gangguan pernapasan neonatus dengan fasilitas inkubator dan fototerapi canggih.',
                'facilities' => [
                    'Inkubator Bayi Modern Berstandar Medis',
                    'Lampu Fototerapi (Blue Light) untuk Bayi Kuning',
                    'Alat Pemantau Tanda Vital Neonatus (Infant Monitor)',
                    'Suction & Oksigen Terpusat Khusus Neonatus',
                    'Pengawasan Intensif Dokter Spesialis Anak & Perawat Terlatih',
                    'Area Steril dengan Pembatasan Akses Kunjungan',
                ],
                'order' => 8,
            ],
            [
                'title' => 'Ruang ICU',
                'slug' => 'ruang-icu',
                'tag' => 'Perawatan Intensif',
                'excerpt' => 'Perawatan intensif (ICU) dengan monitor dan ventilator.',
                'description' => 'Ruang ICU (Intensive Care Unit) RSUD R.A.A. Tjokronegoro melayani pasien kritis yang membutuhkan pemantauan ketat tanda vital dan penunjang organ tubuh. Ditangani oleh tim dokter spesialis anestesiologi & terapi intensif serta perawat bersertifikasi ICU.',
                'facilities' => [
                    'Tempat Tidur ICU Elektrik Khusus Pasien Kritis',
                    'Ventilator Mekanik Canggih',
                    'Bedside Monitor Multi-Parameter Terintegrasi',
                    'Defibrilator & Crash Cart Darurat',
                    'Syringe Pump & Infusion Pump Digital',
                    'Pengawasan Dokter Spesialis & Rasio Perawat 1:1 / 1:2',
                ],
                'order' => 9,
            ],
        ];

        foreach ($rooms as $room) {
            Service::updateOrCreate(
                ['slug' => $room['slug']],
                [
                    'parent_id' => $rawatInap->id,
                    'title' => $room['title'],
                    'category' => 'rawat-inap',
                    'tag' => $room['tag'],
                    'excerpt' => $room['excerpt'],
                    'description' => $room['description'],
                    'facilities' => $room['facilities'],
                    'image' => $defaultImage,
                    'image_360' => $defaultImage,
                    'order' => $room['order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
