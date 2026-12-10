<?php

namespace App\Modules\Navigation\Controllers\Public;

use App\Http\Controllers\Controller;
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
        $services = $this->serviceService->getActiveOrdered();
        $doctors = $this->doctorService->getActiveOrdered();
        $news = $this->postService->getLatestPublished(3);

        $stats = [
            ['number' => $this->bedService->getTotalBedsCount() . '+', 'label' => 'Tempat Tidur', 'icon' => 'bed'],
            ['number' => $this->doctorService->countActive() . '+', 'label' => 'Dokter Spesialis & Umum', 'icon' => 'stethoscope'],
            ['number' => '18+', 'label' => 'Poliklinik Rawat Jalan', 'icon' => 'building-2'],
            ['number' => '24/7', 'label' => 'Layanan IGD & Ambulans', 'icon' => 'ambulance'],
        ];

        return view('public.home.index', compact('banners', 'services', 'doctors', 'news', 'stats'));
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
        $news = $this->postService->getLatestPublished(50);
        $doctors = $this->doctorService->getActiveOrdered();

        $content = view('sitemap', compact('services', 'news', 'doctors'));
        return response($content, 200)->header('Content-Type', 'text/xml');
    }

    /**
     * Dynamic robots.txt
     */
    public function robots()
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin\nSitemap: " . url('/sitemap.xml') . "\n";
        return response($content, 200)->header('Content-Type', 'text/plain');
    }
}
