<?php

namespace App\Modules\Navigation\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\DiklatProgram;
use App\Models\Offer;
use App\Models\Post;
use App\Models\Service;
use App\Models\Setting;
use App\Modules\Content\Services\BannerService;
use App\Modules\Content\Services\PostService;
use App\Modules\Medical\Services\BedService;
use App\Modules\Medical\Services\DoctorService;
use App\Modules\Medical\Services\ServiceService;
use App\Modules\Navigation\Controllers\AdminHospitalProfileController;
use Illuminate\Support\Facades\Route;

class PublicHomeController extends Controller
{
    public function __construct(
        protected BannerService $bannerService,
        protected ServiceService $serviceService,
        protected DoctorService $doctorService,
        protected PostService $postService,
        protected BedService $bedService
    ) {}

    /**
     * Beranda Publik
     */
    public function home()
    {
        $banners = $this->bannerService->getActiveOrdered();
        $allServices = $this->serviceService->getActiveOrdered();
        $allDoctors = $this->doctorService->getActiveOrdered();

        // Ambil konfigurasi item unggulan beranda yang dipilih admin
        $featuredServiceIds = json_decode(Setting::get('home_featured_services', '[]'), true) ?: [];
        $featuredDoctorIds = json_decode(Setting::get('home_featured_doctors', '[]'), true) ?: [];
        $featuredPostIds = json_decode(Setting::get('home_featured_posts', '[]'), true) ?: [];

        // 1. Layanan Unggulan: Khusus layanan kategori 'unggulan' yang dipilih tampil di slider unggulan
        $unggulanServices = Service::where('is_active', true)
            ->where('category', 'unggulan')
            ->where('show_in_slider_unggulan', true)
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        if (! empty($featuredServiceIds)) {
            // Urutkan sesuai slot pilihan admin (hanya jika memang berkategori unggulan)
            $featuredServices = collect($featuredServiceIds)
                ->map(fn ($id) => $unggulanServices->firstWhere('id', (int) $id))
                ->filter();
            $remainingServices = $unggulanServices->whereNotIn('id', $featuredServices->pluck('id'));
            $services = $featuredServices->concat($remainingServices)->values();
        } else {
            $services = $unggulanServices;
        }

        // 2. Dokter Rekomendasi: Tempatkan yang dipilih admin di urutan paling depan
        if (! empty($featuredDoctorIds)) {
            $featuredDoctors = collect($featuredDoctorIds)
                ->map(fn ($id) => $allDoctors->firstWhere('id', (int) $id))
                ->filter();
            $remainingDoctors = $allDoctors->whereNotIn('id', $featuredDoctors->pluck('id'));
            $doctors = $featuredDoctors->concat($remainingDoctors)->values();
        } else {
            $doctors = $allDoctors;
        }

        // 3. Berita Pilihan: hanya kategori yang juga masuk Daftar Berita RS di CMS.
        if (! empty($featuredPostIds)) {
            $featuredPosts = collect($featuredPostIds)
                ->map(fn ($id) => Post::where('is_published', true)
                    ->where('id', (int) $id)
                    ->where(function ($q) {
                        $q->where('category', 'like', '%Berita%')
                            ->orWhere(function ($sub) {
                                $sub->where('category', 'not like', '%Artikel%')
                                    ->where('category', 'not like', '%Edukasi%');
                            });
                    })
                    ->first())
                ->filter();
            $remainingBerita = Post::where('is_published', true)
                ->where(function ($q) {
                    $q->where('category', 'like', '%Berita%')
                        ->orWhere(function ($sub) {
                            $sub->where('category', 'not like', '%Artikel%')
                                ->where('category', 'not like', '%Edukasi%');
                        });
                })
                ->whereNotIn('id', $featuredPosts->pluck('id'))
                ->latest('published_at')
                ->take(4)
                ->get();
            $beritaArticles = $featuredPosts->concat($remainingBerita)->take(4)->values();
        } else {
            $beritaArticles = Post::where('is_published', true)
                ->where(function ($q) {
                    $q->where('category', 'like', '%Berita%')
                        ->orWhere(function ($sub) {
                            $sub->where('category', 'not like', '%Artikel%')
                                ->where('category', 'not like', '%Edukasi%');
                        });
                })
                ->latest('published_at')
                ->take(4)
                ->get();
        }

        $featuredEdukasiIds = json_decode(Setting::get('home_featured_edukasi', '[]'), true) ?: [];
        if (! empty($featuredEdukasiIds)) {
            $featuredEdukasi = collect($featuredEdukasiIds)
                ->map(fn ($id) => Post::where('is_published', true)
                    ->where('id', (int) $id)
                    ->where(function ($q) {
                        $q->where('category', 'Artikel Kesehatan')
                            ->orWhere('category', 'like', '%Edukasi%')
                            ->orWhere('category', 'like', '%Kesehatan%')
                            ->orWhere('category', 'like', '%Artikel%');
                    })
                    ->first())
                ->filter();
            $remainingEdukasi = Post::where('is_published', true)
                ->where(function ($q) {
                    $q->where('category', 'Artikel Kesehatan')
                        ->orWhere('category', 'like', '%Edukasi%')
                        ->orWhere('category', 'like', '%Kesehatan%')
                        ->orWhere('category', 'like', '%Artikel%');
                })
                ->whereNotIn('id', $featuredEdukasi->pluck('id'))
                ->latest('published_at')
                ->take(4)
                ->get();
            $edukasiArticles = $featuredEdukasi->concat($remainingEdukasi)->take(4)->values();
        } else {
            $edukasiArticles = Post::where('is_published', true)
                ->where(function ($q) {
                    $q->where('category', 'Artikel Kesehatan')
                        ->orWhere('category', 'like', '%Edukasi%')
                        ->orWhere('category', 'like', '%Kesehatan%')
                        ->orWhere('category', 'like', '%Artikel%');
                })
                ->latest('published_at')
                ->take(4)
                ->get();
        }

        $news = $beritaArticles;

        // Data statistik riil RSUD R.A.A. Tjokronegoro
        $simrsBeds = $this->bedService->getSimrsBedAvailability();
        $totalBeds = $simrsBeds['summary']['total_kapasitas'] ?? 0;
        if ($totalBeds <= 0) {
            $totalBeds = $this->bedService->getTotalBedsCount() ?: 108;
        }

        $doctorCount = $this->doctorService->countActive() ?: $doctors->count();

        $poliCount = Service::where('slug', 'like', 'poli-%')
            ->orWhere('type', 'poliklinik')
            ->count();
        if ($poliCount <= 0) {
            $rawatJalan = Service::where('slug', 'rawat-jalan')->first();
            $poliCount = $rawatJalan ? $rawatJalan->children()->count() : 16;
        }

        $stats = [
            ['number' => (string) $totalBeds, 'label' => 'Tempat Tidur', 'icon' => 'bed'],
            ['number' => (string) $doctorCount, 'label' => 'Dokter Spesialis', 'icon' => 'stethoscope'],
            ['number' => (string) $poliCount, 'label' => 'Poliklinik', 'icon' => 'building-2'],
            ['number' => '24/7', 'label' => 'IGD & Ambulans', 'icon' => 'ambulance'],
        ];

        // Penawaran Terbaru & Brosur Promo Beranda Depan (Murni dari Layanan RS yang Dipilih Admin)
        $rawFeaturedOffers = json_decode(Setting::get('home_featured_offers', '[]'), true) ?: [];
        $offers = collect();

        if (! empty($rawFeaturedOffers)) {
            $allServicesById = Service::where('is_active', true)->get()->keyBy('id');

            foreach ($rawFeaturedOffers as $rawVal) {
                $rawValStr = (string) $rawVal;
                $sId = 0;
                if (str_starts_with($rawValStr, 'service:')) {
                    $sId = (int) substr($rawValStr, 8);
                } elseif (str_starts_with($rawValStr, 'offer:')) {
                    $sId = (int) substr($rawValStr, 6);
                } elseif (is_numeric($rawValStr)) {
                    $sId = (int) $rawValStr;
                }

                if ($sId > 0 && ($item = $allServicesById->get($sId))) {
                    $offers->push($item);
                }
            }
        }

        return view('public.home.index', compact('banners', 'services', 'doctors', 'news', 'stats', 'offers', 'beritaArticles', 'edukasiArticles'));
    }

    /**
     * Profil & Tentang Kami
     */
    public function about()
    {
        // Data Profil Dinamis dari CMS Setting
        $profile = [
            'page_title' => Setting::get('about_page_title', 'Tentang RSUD R.A.A. Tjokronegoro'),
            'hero_badge' => Setting::get('about_hero_badge', 'Akreditasi Paripurna (KARS) • RSUD Kelas C Purworejo'),
            'hero_title' => Setting::get('about_hero_title', 'Handal, Modern, dan Berbudaya dalam Setiap Pelayanan'),
            'hero_description' => Setting::get('about_hero_description', 'Rumah sakit milik Pemkab Purworejo yang menghadirkan pelayanan kesehatan paripurna (rawat jalan, rawat inap, dan gawat darurat) secara profesional, bermutu, dan terjangkau.'),
            'stat_beds_label' => Setting::get('about_stat_beds_label', 'Tempat Tidur Siaga'),
            'stat_beds_sub' => Setting::get('about_stat_beds_sub', 'Rawat Inap & Khusus'),
            'stat_doctors_label' => Setting::get('about_stat_doctors_label', 'Dokter Spesialis'),
            'stat_doctors_sub' => Setting::get('about_stat_doctors_sub', 'Tim Medis Ahli & Ramah'),
            'stat_polis_label' => Setting::get('about_stat_polis_label', 'Klinik Rawat Jalan'),
            'stat_polis_sub' => Setting::get('about_stat_polis_sub', 'Pelayanan Spesialistik'),
            'stat_emergency_label' => Setting::get('about_stat_emergency_label', 'IGD & Ambulans'),
            'stat_emergency_sub' => Setting::get('about_stat_emergency_sub', 'Siap Tanggap Darurat'),

            'director_name' => Setting::get('about_director_name', 'dr. Nunik Sulistyaningsih, M.Sc.'),
            'director_nip' => Setting::get('about_director_nip', '197911122010012009'),
            'director_role' => Setting::get('about_director_role', 'Direktur RSUD R.A.A. Tjokronegoro'),
            'director_division' => Setting::get('about_director_division', 'Pimpinan Rumah Sakit'),
            'director_photo' => Setting::get('about_director_photo', 'https://images.unsplash.com/photo-1594824813601-e2a2202611a5?auto=format&fit=crop&w=600&q=80'),
            'director_welcome_title' => Setting::get('about_director_welcome_title', 'Komitmen Menghadirkan Pelayanan Kesehatan yang Profesional, Berkualitas, dan Berbasis Teknologi'),
            'director_welcome_p1' => Setting::get('about_director_welcome_p1', 'Puji dan syukur kita panjatkan ke hadirat Tuhan Yang Maha Esa. Sejak mulai diresmikan pada 31 Agustus 2020 dan beroperasi penuh melayani masyarakat pada 1 September 2020, RSUD R.A.A. Tjokronegoro berdedikasi mewujudkan visi menjadi rumah sakit umum daerah yang Handal, Modern, dan Berbudaya.'),
            'director_welcome_p2' => Setting::get('about_director_welcome_p2', 'Sesuai dengan janji layanan kami yaitu SIAP (Sigap, Inovatif, Akuntabel, Profesional), seluruh jajaran tenaga medis dan penunjang berfokus pada keselamatan pasien, penerapan teknologi rekam medis terpadu, serta keramahan yang meneladani nilai luhur R.A.A. Tjokronegoro I.'),

            'history_title' => Setting::get('about_history_title', 'Meningkatkan Akses dan Pemerataan Pelayanan Kesehatan di Kabupaten Purworejo'),
            'hospital_photo' => Setting::get('about_hospital_photo', asset('images/rsud-building.png')),
            'history_text' => Setting::get('about_history_text', "RSUD R.A.A. Tjokronegoro berlokasi di Jalan Soekarno Hatta, Kelurahan Borokulon, Kecamatan Banyuurip, Kabupaten Purworejo, Jawa Tengah (Kode Pos 54171).\n\nRumah sakit kelas C milik Pemerintah Kabupaten Purworejo ini mulai diresmikan pada tanggal 31 Agustus 2020 dan mulai memberikan pelayanan kesehatan secara penuh bagi masyarakat pada tanggal 1 September 2020.\n\nNama Raden Adipati Arya (R.A.A.) Tjokronegoro I diabadikan untuk meneladani jasa besar Bupati pertama Purworejo yang bijaksana dan mempelopori pembangunan tata kota daerah."),
            'inauguration_date' => Setting::get('about_inauguration_date', '31 Agustus 2020'),
            'operational_date' => Setting::get('about_operational_date', '1 September 2020'),

            'vision' => Setting::get('about_vision', 'Terwujudnya Rumah Sakit Umum Daerah yang Handal, Modern dan Berbudaya.'),
            'missions' => json_decode(Setting::get('about_missions', '[]'), true) ?: [
                'Memberikan pelayanan yang profesional dan berkualitas.',
                'Mengembangkan pelayanan berbasis teknologi.',
                'Menyediakan pelayanan yang terjangkau.',
                'Menciptakan lingkungan yang aman dan nyaman.',
            ],
            'tugas_intro' => Setting::get('about_tugas_intro', 'Dalam rangka melaksanakan peran dan kewajibannya, RSUD R.A.A. Tjokronegoro Kabupaten Purworejo memiliki tugas pokok dan fungsi sebagai berikut:'),
            'tugas_pokok' => Setting::get('about_tugas_pokok', 'RSUD R.A.A. Tjokronegoro Kabupaten Purworejo bertugas menyelenggarakan pelayanan kesehatan perorangan secara paripurna yang menyediakan pelayanan rawat inap, rawat jalan, dan gawat darurat.'),
            'fungsi_title' => Setting::get('about_fungsi_title', 'FUNGSI RSUD R.A.A. TJOKRONEGORO'),
            'fungsi_intro' => Setting::get('about_fungsi_intro', 'Dalam melaksanakan tugas pokok tersebut, RSUD R.A.A. Tjokronegoro menyelenggarakan fungsi-fungsi berikut:'),
            'fungsi_items' => json_decode(Setting::get('about_fungsi_items', '[]'), true) ?: AdminHospitalProfileController::getDefaultFunctions(),

            'maklumat_image' => Setting::get('about_maklumat_image', ''),
            'maklumat_text' => Setting::get('about_maklumat_text', 'Dengan ini kami pimpinan dan segenap pegawai RSUD R.A.A. Tjokronegoro Kabupaten Purworejo menyatakan sanggup menyelenggarakan pelayanan kesehatan sesuai standar pelayanan yang telah ditetapkan, dan apabila tidak menepati janji ini, kami siap menerima sanksi sesuai ketentuan peraturan perundang-undangan yang berlaku.'),
            'org_chart_image' => Setting::get('about_org_chart_image', ''),

            'contact_title' => Setting::get('about_contact_title', 'Kontak & Lokasi Kami'),
            'contact_subtitle' => Setting::get('about_contact_subtitle', 'Hubungi kami atau temukan lokasi RSUD R.A.A. Tjokronegoro Purworejo pada peta berikut.'),
            'contact_map_label' => Setting::get('about_contact_map_label', 'Peta Lokasi RSUD R.A.A. Tjokronegoro'),
            'contact_coordinates' => Setting::get('about_contact_coordinates', '-7.7403, 109.9958'),
            'contact_address' => Setting::get('about_contact_address', 'Jl. Soekarno Hatta No. 12, Borokulon, Banyuurip, Kabupaten Purworejo, Jawa Tengah - 54171'),
            'contact_phone' => Setting::get('about_contact_phone', '(0275) 2973 040'),
            'contact_phone_note' => Setting::get('about_contact_phone_note', 'Layanan 24 Jam (UGD)'),
            'contact_email' => Setting::get('about_contact_email', 'rsutjokronegoro@purworejokab.go.id'),
            'contact_whatsapp' => Setting::get('about_contact_whatsapp', '628112521118'),
            'contact_info_title' => Setting::get('about_contact_info_title', 'Layanan Informasi'),
            'contact_info_desc' => Setting::get('about_contact_info_desc', 'Punya pertanyaan mengenai jadwal dokter, fasilitas, atau pendaftaran? Tim Customer Service kami siap melayani Anda setiap hari kerja.'),
            'contact_hours_igd' => Setting::get('about_contact_hours_igd', '24 Jam'),
            'contact_hours_poli' => Setting::get('about_contact_hours_poli', '07:30 - 14:00'),
            'contact_hours_admin' => Setting::get('about_contact_hours_admin', 'Senin - Jumat'),
        ];

        // Data Pejabat Struktural Resmi RSUD R.A.A. Tjokronegoro (Berdasarkan SOTK RSUD Kelas C)
        $direktur = [
            'is_active' => Setting::get('about_director_is_active', '1') !== '0',
            'name' => $profile['director_name'],
            'nip' => Setting::get('about_director_nip', '197911122010012009'),
            'pangkat' => Setting::get('about_director_pangkat', 'Pembina Tingkat I (IV/b)'),
            'ttl' => Setting::get('about_director_ttl', 'Kebumen, 12 November 1979'),
            'role' => $profile['director_role'],
            'division' => $profile['director_division'],
            'photo' => Setting::get('about_director_bagan_photo') ?: $profile['director_photo'],
            'welcome_photo' => $profile['director_photo'],
            'bio' => Setting::get('about_director_bio', 'Memimpin pelaksanaan tugas rumah sakit dalam menyelenggarakan pelayanan kesehatan perorangan secara paripurna, peningkatan mutu layanan, keselamatan pasien, dan tata kelola rumah sakit yang akuntabel.'),
            'career_history' => ($rawDirectorCareers = Setting::get('about_director_career_history')) !== null
                ? (json_decode($rawDirectorCareers, true) ?? [])
                : [
                    [
                        'position' => 'Direktur',
                        'institution' => 'RSUD R.A.A. Tjokronegoro Kabupaten Purworejo',
                        'period' => '2020 – Sekarang',
                        'is_current' => true,
                    ],
                    [
                        'position' => 'Wakil Direktur Pelayanan',
                        'institution' => 'RSUD dr. Tjitrowardojo Kabupaten Purworejo',
                        'period' => '',
                        'is_current' => false,
                    ],
                    [
                        'position' => 'Kepala Bidang Penunjang',
                        'institution' => 'RSUD R.A.A. Tjokronegoro Kabupaten Purworejo',
                        'period' => '',
                        'is_current' => false,
                    ],
                    [
                        'position' => 'Kepala UPT Puskesmas Bener',
                        'institution' => 'Dinas Kesehatan Kabupaten Purworejo',
                        'period' => '',
                        'is_current' => false,
                    ],
                    [
                        'position' => 'Jabatan Fungsional Dokter',
                        'institution' => 'Dinas Kesehatan Kabupaten Purworejo / RSUD',
                        'period' => '',
                        'is_current' => false,
                        'details' => [
                            'Dokter Ahli Madya',
                            'Dokter Ahli Muda',
                            'Dokter Ahli Pertama',
                        ],
                    ],
                ],
            'education_history' => ($rawDirectorEducations = Setting::get('about_director_education_history')) !== null
                ? (json_decode($rawDirectorEducations, true) ?? [])
                : [
                    [
                        'degree' => 'Magister Ilmu Kedokteran Klinis',
                        'year' => '2018',
                        'institution' => 'Universitas Gadjah Mada Yogyakarta',
                    ],
                    [
                        'degree' => 'Profesi Dokter',
                        'year' => '2005',
                        'institution' => 'Universitas Muhammadiyah Yogyakarta',
                    ],
                    [
                        'degree' => 'Sarjana Kedokteran',
                        'year' => '2002',
                        'institution' => 'Universitas Muhammadiyah Yogyakarta',
                    ],
                    [
                        'degree' => 'SMU Negeri 1 Gombong Kebumen',
                        'year' => '1998',
                        'institution' => '',
                    ],
                    [
                        'degree' => 'SMP Negeri 2 Gombong Kebumen',
                        'year' => '1995',
                        'institution' => '',
                    ],
                    [
                        'degree' => 'SD Negeri Kedungpuji Kebumen',
                        'year' => '1992',
                        'institution' => '',
                    ],
                ],
        ];

        // 1. Bagian Sekretariat
        $pejabatSekretariat = array_values(array_filter(
            json_decode(Setting::get('about_pejabat_sekretariat', '[]'), true)
                ?: AdminHospitalProfileController::getDefaultSekretariat(),
            fn ($p) => ($p['is_active'] ?? true) !== false
        ));

        // 2. Bidang Pelayanan
        $pejabatPelayanan = array_values(array_filter(
            json_decode(Setting::get('about_pejabat_pelayanan', '[]'), true)
                ?: AdminHospitalProfileController::getDefaultPelayanan(),
            fn ($p) => ($p['is_active'] ?? true) !== false
        ));

        // 3. Bidang Penunjang
        $pejabatPenunjang = array_values(array_filter(
            json_decode(Setting::get('about_pejabat_penunjang', '[]'), true)
                ?: AdminHospitalProfileController::getDefaultPenunjang(),
            fn ($p) => ($p['is_active'] ?? true) !== false
        ));

        // Unsur Pendukung & Pelaksana Fungsional (Sesuai Bagan Resmi)
        $pejabatDiklat = json_decode(Setting::get('about_pejabat_diklat', '[]'), true)
            ?: AdminHospitalProfileController::getDefaultDiklat();

        $unsurPendukung = [
            'komite' => [
                'Komite Medik',
                'Komite Keperawatan',
                'Komite Tenaga Kesehatan Lain',
                'Komite Etik dan Hukum',
                'Komite PPI (Pencegahan & Pengendalian Infeksi)',
                'Komite Mutu (PMKP)',
                'Kelompok Staf Medis (KSM)',
                'Satuan Pengawas Intern (SPI)',
            ],
            'diklat' => $pejabatDiklat,
        ];

        // Statistik riil
        $totalBeds = $this->bedService->getTotalBedsCount() ?: 108;
        $doctorCount = $this->doctorService->countActive() ?: 20;

        return view('public.home.about', compact(
            'profile',
            'direktur',
            'pejabatSekretariat',
            'pejabatPelayanan',
            'pejabatPenunjang',
            'unsurPendukung',
            'totalBeds',
            'doctorCount'
        ));
    }

    /**
     * Dynamic SEO Sitemap XML
     */
    public function sitemap()
    {
        $services = $this->serviceService->getActiveOrdered();
        $news = $this->postService->getLatestPublished(200);
        $doctors = $this->doctorService->getActiveOrdered();
        $offers = Offer::where('is_active', true)->orderByDesc('updated_at')->get();
        $diklatPrograms = DiklatProgram::where('is_active', true)->orderByDesc('updated_at')->get();

        $staticRouteDefs = [
            ['route' => 'home', 'changefreq' => 'daily', 'priority' => '1.0'],
            ['route' => 'about', 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['route' => 'services', 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['route' => 'doctors', 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['route' => 'registration', 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['route' => 'beds', 'changefreq' => 'hourly', 'priority' => '0.8'],
            ['route' => 'information', 'changefreq' => 'daily', 'priority' => '0.8'],
            ['route' => 'information.emergency-referral', 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['route' => 'information.registration-flow', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['route' => 'information.visiting-rules', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['route' => 'information.faq', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['route' => 'information.quality-indicators', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['route' => 'information.training', 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['route' => 'news', 'changefreq' => 'daily', 'priority' => '0.8'],
            ['route' => 'offers.index', 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['route' => 'media.education', 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['route' => 'media.gallery', 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['route' => 'media.library', 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['route' => 'siputri.index', 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['route' => 'ppid.profile', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['route' => 'ppid.profile.structure', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['route' => 'ppid.profile.duties', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['route' => 'ppid.profile.statement', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['route' => 'ppid.profile.team', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['route' => 'ppid.information.periodic', 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['route' => 'ppid.information.immediate', 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['route' => 'ppid.information.anytime', 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['route' => 'ppid.information.excluded', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['route' => 'ppid.request.information', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['route' => 'ppid.request.objection', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['route' => 'ppid.request.statistics', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['route' => 'aduan.pengaduan.online.pasien', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['route' => 'aduan.lapor.benturan.kepentingan', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['route' => 'aduan.whistle.blowing.system', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['route' => 'contact', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ];

        $staticUrls = [];
        foreach ($staticRouteDefs as $def) {
            if (Route::has($def['route'])) {
                $staticUrls[] = [
                    'loc' => route($def['route']),
                    'lastmod' => date('Y-m-d'),
                    'changefreq' => $def['changefreq'],
                    'priority' => $def['priority'],
                ];
            }
        }

        $content = view('sitemap', compact('staticUrls', 'services', 'news', 'doctors', 'offers', 'diklatPrograms'));

        return response($content, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * Dynamic robots.txt
     */
    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Disallow: /login',
            'Disallow: /logout',
            '',
            'Sitemap: '.url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines)."\n", 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
