<?php

namespace Database\Seeders;

use App\Models\Offer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OfferSeeder extends Seeder
{
    public function run(): void
    {
        $offers = [
            [
                'title' => 'Paket Tindakan & Pemeriksaan Spesialis Mata',
                'slug' => 'paket-pemeriksaan-spesialis-mata',
                'badge' => 'Tarif Khusus',
                'image' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Pemeriksaan kesehatan mata komprehensif dan deteksi dini gangguan penglihatan bersama dokter spesialis mata.',
                'description' => '<p>RSUD R.A.A. Tjokronegoro Purworejo menghadirkan <strong>Paket Pemeriksaan Kesehatan Mata Terpadu</strong> untuk mendukung kesehatan penglihatan Anda dan keluarga.</p><p>Dilengkapi dengan peralatan diagnostik optometri mutakhir dan didukung oleh dokter spesialis mata berpengalaman.</p>',
                'cta_text' => 'Selengkapnya',
                'cta_url' => null,
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Program Layanan Kesehatan Ibu & Tumbuh Kembang Anak',
                'slug' => 'program-kesehatan-ibu-dan-anak',
                'badge' => 'Prioritas Ibu & Anak',
                'image' => 'https://images.unsplash.com/photo-1555252333-9f8e92e65df9?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Pendampingan tumbuh kembang optimal buah hati bersama tim dokter spesialis anak dan ginekologi terpadu.',
                'description' => '<p>Layanan komprehensif untuk mendukung proses kehamilan hingga pemantauan tumbuh kembang anak.</p>',
                'cta_text' => 'Selengkapnya',
                'cta_url' => null,
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Pemeriksaan Diagnostik & Radiologi Presisi Tinggi',
                'slug' => 'pemeriksaan-diagnostik-radiologi-presisi-tinggi',
                'badge' => 'Teknologi Canggih',
                'image' => 'https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Evaluasi diagnostik akurat dengan teknologi radiologi digital dan CT-Scan untuk penanganan medis tepat sasaran.',
                'description' => '<p>Pemeriksaan radiologi modern beresolusi tinggi dengan radiasi minimal dan hasil cepat.</p>',
                'cta_text' => 'Selengkapnya',
                'cta_url' => null,
                'order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Layanan Perawatan Hemodialisa & Terpadu Ginjal',
                'slug' => 'layanan-perawatan-hemodialisa-terpadu-ginjal',
                'badge' => 'Fasilitas Nyaman',
                'image' => 'https://images.unsplash.com/photo-1584515979956-d9f6e5d09982?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Pelayanan cuci darah (hemodialisis) yang aman, nyaman, dan higienis berstandar tinggi dengan pendampingan perawat ahli.',
                'description' => '<p>Unit Hemodialisa dengan mesin mutakhir dan suasana ruangan yang bersih serta nyaman.</p>',
                'cta_text' => 'Selengkapnya',
                'cta_url' => null,
                'order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Paket Medical Check Up (MCU) Eksekutif',
                'slug' => 'paket-medical-check-up-mcu-eksekutif',
                'badge' => 'MCU Eksekutif',
                'image' => 'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Pemeriksaan kesehatan menyeluruh untuk pencegahan dini penyakit degeneratif dan evaluasi kondisi organ vital.',
                'description' => '<p>Paket MCU Eksekutif mencakup pemeriksaan darah lengkap, rekam jantung, rontgen, dan konsultasi spesialis.</p>',
                'cta_text' => 'Selengkapnya',
                'cta_url' => null,
                'order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Layanan Vaksinasi Internasional & Umroh',
                'slug' => 'layanan-vaksinasi-internasional-umroh',
                'badge' => 'Sertifikasi Resmi',
                'image' => 'https://images.unsplash.com/photo-1631815589968-fdb09a223b1e?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Vaksinasi meningitis dan influenza resmi dengan penerbitan International Certificate of Vaccination (Buku Kuning).',
                'description' => '<p>Pelayanan vaksinasi bagi calon jemaah haji, umroh, dan pelaku perjalanan internasional.</p>',
                'cta_text' => 'Selengkapnya',
                'cta_url' => null,
                'order' => 6,
                'is_active' => true,
            ],
            [
                'title' => 'Skrining Komprehensif Jantung & Pembuluh Darah',
                'slug' => 'skrining-komprehensif-jantung-pembuluh-darah',
                'badge' => 'Jantung Sehat',
                'image' => 'https://images.unsplash.com/photo-1628348068343-c6a848d2b6dd?auto=format&fit=crop&w=800&q=80',
                'excerpt' => 'Deteksi risiko penyakit jantung koroner melalui EKG, Treadmill Test, dan Echocardiografi bersama dokter spesialis jantung.',
                'description' => '<p>Evaluasi menyeluruh kesehatan sistem kardiovaskular dengan fasilitas lengkap dan dokter spesialis jantung.</p>',
                'cta_text' => 'Selengkapnya',
                'cta_url' => null,
                'order' => 7,
                'is_active' => true,
            ],
        ];

        foreach ($offers as $offerData) {
            Offer::updateOrCreate(['slug' => $offerData['slug']], $offerData);
        }
    }
}
