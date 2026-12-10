<?php

namespace App\Modules\Content\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PublicOfferController extends Controller
{
    /**
     * Halaman Direktori Seluruh Penawaran & Brosur
     * Tersinkronisasi penuh dengan konfigurasi CMS Admin Konten Beranda (home_featured_offers)
     */
    public function index(Request $request)
    {
        $search = $request->query('q');

        // Muat urutan penawaran terbaru sesuai yang dikonfigurasi di CMS Kelola Konten Beranda
        $rawFeaturedOffers = json_decode(Setting::get('home_featured_offers', '[]'), true) ?: [];

        $allServicesById = Service::where('is_active', true)->get()->keyBy('id');
        $allOffersById = Offer::where('is_active', true)->get()->keyBy('id');

        $configuredItems = collect();

        foreach ($rawFeaturedOffers as $rawVal) {
            $rawValStr = (string)$rawVal;
            if (str_starts_with($rawValStr, 'service:')) {
                $id = (int)substr($rawValStr, 8);
                if ($s = $allServicesById->get($id)) {
                    $configuredItems->push((object)[
                        'id' => 'service_' . $s->id,
                        'title' => $s->title,
                        'slug' => $s->slug,
                        'excerpt' => $s->excerpt ?: 'Pelayanan medis terpadu dan profesional.',
                        'image_url' => $s->image_card ?: $s->image_url,
                        'cta_text' => 'Selengkapnya',
                        'url' => route('services.detail', $s->slug),
                        'type' => 'service',
                    ]);
                }
            } elseif (str_starts_with($rawValStr, 'offer:')) {
                $id = (int)substr($rawValStr, 6);
                if ($o = $allOffersById->get($id)) {
                    $configuredItems->push((object)[
                        'id' => 'offer_' . $o->id,
                        'title' => $o->title,
                        'slug' => $o->slug,
                        'excerpt' => $o->excerpt ?: 'Penawaran dan paket layanan kesehatan RSUD R.A.A. Tjokronegoro.',
                        'image_url' => $o->image_url,
                        'cta_text' => $o->cta_text ?: 'Selengkapnya',
                        'url' => !empty($o->cta_url) ? $o->cta_url : route('offers.show', $o->slug),
                        'type' => 'offer',
                    ]);
                }
            } elseif (is_numeric($rawValStr)) {
                $numId = (int)$rawValStr;
                if ($s = $allServicesById->get($numId)) {
                    $configuredItems->push((object)[
                        'id' => 'service_' . $s->id,
                        'title' => $s->title,
                        'slug' => $s->slug,
                        'excerpt' => $s->excerpt ?: 'Pelayanan medis terpadu dan profesional.',
                        'image_url' => $s->image_card ?: $s->image_url,
                        'cta_text' => 'Selengkapnya',
                        'url' => route('services.detail', $s->slug),
                        'type' => 'service',
                    ]);
                } elseif ($o = $allOffersById->get($numId)) {
                    $configuredItems->push((object)[
                        'id' => 'offer_' . $o->id,
                        'title' => $o->title,
                        'slug' => $o->slug,
                        'excerpt' => $o->excerpt ?: 'Penawaran dan paket layanan kesehatan RSUD R.A.A. Tjokronegoro.',
                        'image_url' => $o->image_url,
                        'cta_text' => $o->cta_text ?: 'Selengkapnya',
                        'url' => !empty($o->cta_url) ? $o->cta_url : route('offers.show', $o->slug),
                        'type' => 'offer',
                    ]);
                }
            }
        }

        // Filter pencarian
        if (!empty($search)) {
            $configuredItems = $configuredItems->filter(function ($item) use ($search) {
                return str_contains(strtolower($item->title), strtolower($search))
                    || str_contains(strtolower($item->excerpt ?? ''), strtolower($search));
            });
        }

        // Paginasi koleksi yang tersinkronisasi
        $page = (int) $request->get('page', 1);
        $perPage = 12;
        $total = $configuredItems->count();
        $itemsForCurrentPage = $configuredItems->slice(($page - 1) * $perPage, $perPage)->values();

        $offers = new LengthAwarePaginator(
            $itemsForCurrentPage,
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('public.content.offers.index', compact('offers', 'search'));
    }

    /**
     * Halaman Detail Pratinjau Brosur Full
     */
    public function show(string $slug)
    {
        $offer = Offer::with('service')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (! $offer && is_numeric($slug)) {
            $offer = Offer::with('service')
                ->where('id', (int) $slug)
                ->where('is_active', true)
                ->first();
        }

        // Jika bukan dari tabel offers, cek apakah ini slug dari service
        if (! $offer) {
            $service = Service::where('slug', $slug)
                ->where('is_active', true)
                ->first();

            if ($service) {
                return redirect()->route('services.detail', $service->slug);
            }

            abort(404);
        }

        // Penawaran lainnya untuk rekomendasi
        $relatedOffers = Offer::where('is_active', true)
            ->where('id', '!=', $offer->id)
            ->orderBy('order')
            ->take(4)
            ->get();

        return view('public.content.offers.show', compact('offer', 'relatedOffers'));
    }
}