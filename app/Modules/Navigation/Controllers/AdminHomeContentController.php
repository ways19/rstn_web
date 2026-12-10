<?php

namespace App\Modules\Navigation\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Post;
use App\Models\Service;
use App\Models\Setting;
use App\Modules\Content\Services\BannerService;
use Illuminate\Http\Request;

class AdminHomeContentController extends Controller
{
    public function __construct(
        protected BannerService $bannerService
    ) {}

    public function index(Request $request)
    {
        $banners = $this->bannerService->getAllOrdered();

        // Opsi A (Satu Pintu): Hanya tampilkan layanan yang berkategori 'unggulan'
        $services = Service::where('is_active', true)
            ->where('category', 'unggulan')
            ->orderBy('order')
            ->orderBy('title')
            ->get();

        $allServices = Service::where('is_active', true)
            ->orderBy('title')
            ->get();

        $offers = \App\Models\Offer::where('is_active', true)
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        if ($offers->isEmpty()) {
            $offers = Service::where('is_active', true)
                ->where('show_in_slider_penawaran', true)
                ->orderBy('order')
                ->orderBy('id')
                ->get();
        }

        $doctors = Doctor::where('is_active', true)
            ->orderBy('name')
            ->get();

        $posts = Post::where('is_published', true)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        $beritaPosts = Post::where('is_published', true)
            ->where(function ($q) {
                $q->where('category', 'like', '%Berita%')
                  ->orWhere(function ($sub) {
                      $sub->where('category', 'not like', '%Artikel%')
                          ->where('category', 'not like', '%Edukasi%');
                  });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        $edukasiPosts = Post::where('is_published', true)
            ->where(function ($q) {
                $q->where('category', 'Artikel Kesehatan')
                  ->orWhere('category', 'like', '%Edukasi%')
                  ->orWhere('category', 'like', '%Kesehatan%')
                  ->orWhere('category', 'like', '%Artikel%');
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        // Muat urutan yang disimpan, atau isi otomatis dengan 4 layanan unggulan pertama jika belum diatur manual
        $rawFeaturedServices = json_decode(Setting::get('home_featured_services', '[]'), true) ?: [];
        $validUnggulanIds = $services->pluck('id')->toArray();
        $featuredServices = array_values(array_filter($rawFeaturedServices, fn($id) => in_array((int)$id, $validUnggulanIds)));

        // Otomatis isi slot dari layanan unggulan yang ada jika belum diatur
        if (empty($featuredServices)) {
            $featuredServices = $validUnggulanIds;
        } else {
            $remaining = array_values(array_diff($validUnggulanIds, $featuredServices));
            $featuredServices = array_merge($featuredServices, $remaining);
        }

        // Muat urutan penawaran & brosur yang dipilih admin murni dari Layanan RS
        $rawFeaturedOffers = json_decode(Setting::get('home_featured_offers', '[]'), true) ?: [];
        $servicesById = $allServices->keyBy('id');

        $orderedOffersList = [];
        $featuredOffers = [];

        foreach ($rawFeaturedOffers as $rawVal) {
            $rawValStr = (string)$rawVal;
            $id = 0;
            if (str_starts_with($rawValStr, 'service:')) {
                $id = (int)substr($rawValStr, 8);
            } elseif (str_starts_with($rawValStr, 'offer:')) {
                $id = (int)substr($rawValStr, 6);
            } elseif (is_numeric($rawValStr)) {
                $id = (int)$rawValStr;
            }

            if ($id > 0 && ($s = $servicesById->get($id))) {
                $orderedOffersList[] = [
                    'id' => 'service:' . $s->id,
                    'title' => $s->title,
                    'image' => $s->image_url,
                    'is_active' => (bool)$s->is_active,
                    'slug' => $s->slug,
                    'order' => $s->order,
                    'type' => 'service',
                    'category' => isset($s->category) ? ucfirst(str_replace('-', ' ', $s->category)) : 'Layanan RS',
                ];
                $featuredOffers[] = 'service:' . $s->id;
            }
        }

        // Muat urutan dokter yang disimpan atau isi otomatis dengan 4 dokter pertama
        $rawFeaturedDoctors = json_decode(Setting::get('home_featured_doctors', '[]'), true) ?: [];
        $validDoctorIds = $doctors->pluck('id')->toArray();
        $featuredDoctors = array_values(array_filter($rawFeaturedDoctors, fn($id) => in_array((int)$id, $validDoctorIds)));
        if (empty($featuredDoctors)) {
            $featuredDoctors = array_slice($validDoctorIds, 0, 4);
        } else {
            $remainingDoctors = array_values(array_diff($validDoctorIds, $featuredDoctors));
            while (count($featuredDoctors) < 4 && !empty($remainingDoctors)) {
                $featuredDoctors[] = array_shift($remainingDoctors);
            }
        }

        // Muat urutan Berita Pilihan (4 slot sesuai Tab Berita di Beranda)
        $rawFeaturedPosts = json_decode(Setting::get('home_featured_posts', '[]'), true) ?: [];
        $validBeritaIds = $beritaPosts->pluck('id')->toArray();
        $featuredPosts = array_values(array_unique(array_filter(
            array_map('intval', $rawFeaturedPosts),
            fn($id) => in_array($id, $validBeritaIds)
        )));
        if (empty($featuredPosts)) {
            $featuredPosts = array_slice($validBeritaIds, 0, 4);
        } else {
            $remainingBerita = array_values(array_diff($validBeritaIds, $featuredPosts));
            while (count($featuredPosts) < 4 && !empty($remainingBerita)) {
                $featuredPosts[] = array_shift($remainingBerita);
            }
            $featuredPosts = array_slice($featuredPosts, 0, 4);
        }

        // Muat urutan Edukasi Kesehatan Pilihan (4 slot sesuai Tab Edukasi Kesehatan di Beranda)
        $rawFeaturedEdukasi = json_decode(Setting::get('home_featured_edukasi', '[]'), true) ?: [];
        $validEdukasiIds = $edukasiPosts->pluck('id')->toArray();
        $featuredEdukasi = array_values(array_unique(array_filter(
            array_map('intval', $rawFeaturedEdukasi),
            fn($id) => in_array($id, $validEdukasiIds)
        )));
        if (empty($featuredEdukasi)) {
            $featuredEdukasi = array_slice($validEdukasiIds, 0, 4);
        } else {
            $remainingEdukasi = array_values(array_diff($validEdukasiIds, $featuredEdukasi));
            while (count($featuredEdukasi) < 4 && !empty($remainingEdukasi)) {
                $featuredEdukasi[] = array_shift($remainingEdukasi);
            }
            $featuredEdukasi = array_slice($featuredEdukasi, 0, 4);
        }

        $activeTab = $request->query('tab', 'banners');

        return view('admin.navigation.home-content.index', compact(
            'banners',
            'services',
            'allServices',
            'orderedOffersList',
            'offers',
            'doctors',
            'posts',
            'beritaPosts',
            'edukasiPosts',
            'featuredServices',
            'featuredOffers',
            'featuredDoctors',
            'featuredPosts',
            'featuredEdukasi',
            'activeTab'
        ));
    }

    public function update(Request $request)
    {
        // Filter agar hanya ID layanan yang memang berkategori 'unggulan' yang disimpan
        $validUnggulanIds = Service::where('is_active', true)
            ->where('category', 'unggulan')
            ->pluck('id')
            ->toArray();

        $allActiveServiceIds = Service::where('is_active', true)->pluck('id')->toArray();

        $services = array_values(array_filter(
            $request->input('featured_services', []),
            fn($val) => !empty($val) && in_array((int)$val, $validUnggulanIds)
        ));

        // Format Penawaran Terbaru (Bisa memilih dari Offer maupun Service)
        $validOfferModelIds = \App\Models\Offer::where('is_active', true)->pluck('id')->toArray();
        $allActiveServiceIds = Service::where('is_active', true)->pluck('id')->toArray();

        $rawOffers = $request->input('featured_offers', []);
        $cleanedOffers = [];
        foreach ($rawOffers as $val) {
            if (empty($val)) continue;
            $valStr = (string)$val;
            if (str_starts_with($valStr, 'offer:')) {
                $id = (int)substr($valStr, 6);
                if (in_array($id, $validOfferModelIds)) {
                    $cleanedOffers[] = 'offer:' . $id;
                }
            } elseif (str_starts_with($valStr, 'service:')) {
                $id = (int)substr($valStr, 8);
                if (in_array($id, $allActiveServiceIds)) {
                    $cleanedOffers[] = 'service:' . $id;
                }
            } elseif (is_numeric($valStr)) {
                $id = (int)$valStr;
                if (in_array($id, $validOfferModelIds)) {
                    $cleanedOffers[] = 'offer:' . $id;
                } elseif (in_array($id, $allActiveServiceIds)) {
                    $cleanedOffers[] = 'service:' . $id;
                }
            }
        }
        $cleanedOffers = array_values(array_unique($cleanedOffers));

        $doctors = array_values(array_filter($request->input('featured_doctors', []), fn($val) => !empty($val)));
        $posts = array_values(array_unique(array_map('intval', array_filter($request->input('featured_posts', []), fn($val) => !empty($val)))));
        $edukasi = array_values(array_unique(array_map('intval', array_filter($request->input('featured_edukasi', []), fn($val) => !empty($val)))));

        Setting::set('home_featured_services', json_encode(array_map('intval', $services)), 'home_content');
        Setting::set('home_featured_offers', json_encode($cleanedOffers), 'home_content');
        Setting::set('home_featured_doctors', json_encode(array_map('intval', $doctors)), 'home_content');
        Setting::set('home_featured_posts', json_encode(array_slice($posts, 0, 4)), 'home_content');
        Setting::set('home_featured_edukasi', json_encode(array_slice($edukasi, 0, 4)), 'home_content');

        // Sinkronkan juga flag show_in_slider_penawaran di tabel services
        $serviceIdsToPromote = [];
        foreach ($cleanedOffers as $co) {
            if (str_starts_with($co, 'service:')) {
                $serviceIdsToPromote[] = (int)substr($co, 8);
            }
        }
        if (!empty($serviceIdsToPromote)) {
            Service::whereIn('id', $serviceIdsToPromote)->update(['show_in_slider_penawaran' => true]);
            Service::whereNotIn('id', $serviceIdsToPromote)->where('show_in_slider_penawaran', true)->update(['show_in_slider_penawaran' => false]);
        } else {
            Service::where('show_in_slider_penawaran', true)->update(['show_in_slider_penawaran' => false]);
        }

        $activeTab = $request->input('active_tab', 'services');

        return redirect()->route('admin.home-content.index', ['tab' => $activeTab])
            ->with('success', 'Konten unggulan beranda berhasil disimpan dan langsung diterapkan di halaman beranda depan!');
    }
}
