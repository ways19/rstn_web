<?php

namespace App\Modules\Navigation\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Service;
use App\Models\Setting;
use App\Modules\Content\Services\BannerService;
use App\Modules\Content\Services\PostService;
use App\Modules\Medical\Services\BedService;
use App\Modules\Medical\Services\DoctorService;
use App\Modules\Medical\Services\ServiceService;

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
        $unggulanServices = \App\Models\Service::where('is_active', true)
            ->where('category', 'unggulan')
            ->where('show_in_slider_unggulan', true)
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        if (!empty($featuredServiceIds)) {
            // Urutkan sesuai slot pilihan admin (hanya jika memang berkategori unggulan)
            $featuredServices = collect($featuredServiceIds)
                ->map(fn($id) => $unggulanServices->firstWhere('id', (int) $id))
                ->filter();
            $remainingServices = $unggulanServices->whereNotIn('id', $featuredServices->pluck('id'));
            $services = $featuredServices->concat($remainingServices)->values();
        } else {
            $services = $unggulanServices;
        }

        // 2. Dokter Rekomendasi: Tempatkan yang dipilih admin di urutan paling depan
        if (!empty($featuredDoctorIds)) {
            $featuredDoctors = collect($featuredDoctorIds)
                ->map(fn($id) => $allDoctors->firstWhere('id', (int) $id))
                ->filter();
            $remainingDoctors = $allDoctors->whereNotIn('id', $featuredDoctors->pluck('id'));
            $doctors = $featuredDoctors->concat($remainingDoctors)->values();
        } else {
            $doctors = $allDoctors;
        }

        // 3. Berita Pilihan: hanya kategori yang juga masuk Daftar Berita RS di CMS.
        if (!empty($featuredPostIds)) {
            $featuredPosts = collect($featuredPostIds)
                ->map(fn($id) => Post::where('is_published', true)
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
        if (!empty($featuredEdukasiIds)) {
            $featuredEdukasi = collect($featuredEdukasiIds)
                ->map(fn($id) => Post::where('is_published', true)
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

        $poliCount = \App\Models\Service::where('slug', 'like', 'poli-%')
            // ->orWhere('type', 'poliklinik')
            ->count();
        if ($poliCount <= 0) {
            $rawatJalan = \App\Models\Service::where('slug', 'rawat-jalan')->first();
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

        if (!empty($rawFeaturedOffers)) {
            $allServicesById = Service::where('is_active', true)->get()->keyBy('id');

            foreach ($rawFeaturedOffers as $rawVal) {
                $rawValStr = (string)$rawVal;
                $sId = 0;
                if (str_starts_with($rawValStr, 'service:')) {
                    $sId = (int)substr($rawValStr, 8);
                } elseif (str_starts_with($rawValStr, 'offer:')) {
                    $sId = (int)substr($rawValStr, 6);
                } elseif (is_numeric($rawValStr)) {
                    $sId = (int)$rawValStr;
                }

                if ($sId > 0 && ($item = $allServicesById->get($sId))) {
                    $offers->push($item);
                }
            }
        }

        return view('public.home.index', compact('banners', 'services', 'doctors', 'news', 'stats', 'offers', 'beritaArticles', 'edukasiArticles'));
    }

    /**
     * Profil & Tentang Kami (Dinamis dari Jenis Referensi & Referensi)
     */
    public function about()
    {
        $jenis = \App\Models\JenisReferensi::with(['activeReferensi.page'])
            ->where('slug', 'tentang-rs')
            ->first();

        $tabs = $jenis?->activeReferensi ?? collect();

        return view('public.home.about', compact('jenis', 'tabs'));
    }

    /**
     * Dynamic SEO Sitemap XML
     */
    public function sitemap()
    {
        $services = $this->serviceService->getActiveOrdered();
        $news = $this->postService->getLatestPublished(200);
        $doctors = $this->doctorService->getActiveOrdered();
        $offers = \App\Models\Offer::where('is_active', true)->orderByDesc('updated_at')->get();
        $diklatPrograms = \App\Models\DiklatProgram::where('is_active', true)->orderByDesc('updated_at')->get();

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
            if (\Illuminate\Support\Facades\Route::has($def['route'])) {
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
            'Sitemap: ' . url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines) . "\n", 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
