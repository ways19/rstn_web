<?php

namespace App\Modules\Medical\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Modules\Medical\Services\BedService;
use App\Modules\Medical\Services\DoctorService;
use App\Modules\Medical\Services\ServiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicMedicalController extends Controller
{
    public function __construct(
        protected ServiceService $serviceService,
        protected DoctorService $doctorService,
        protected BedService $bedService
    ) {}

    /**
     * Layanan Poliklinik & Medis RS
     */
    public function services(Request $request)
    {
        $category = $request->query('kategori', 'semua');

        $directRedirects = [
            'darurat' => 'igd-24-jam',
            'igd' => 'igd-24-jam',
            'bedah-sentral' => 'bedah-sentral',
            'ibs' => 'bedah-sentral',
            'hemodialisa' => 'hemodialisa',
            'mcu' => 'medical-check-up',
            'medical-check-up' => 'medical-check-up',
            'farmasi' => 'farmasi',
            'gizi' => 'instalasi-gizi',
            'instalasi-gizi' => 'instalasi-gizi',
        ];

        if (isset($directRedirects[$category])) {
            return redirect()->route('services.detail', $directRedirects[$category]);
        }

        if ($category === 'penawaran') {
            return redirect()->route('services');
        }

        $services = $this->serviceService->getByCategory($category);
        $allServices = $this->serviceService->getActiveOrdered();

        $rawatJalanService = Service::where('slug', 'rawat-jalan')->first();
        $rawatJalanPolis = $rawatJalanService
            ? $rawatJalanService->activeChildren()->get()->map(function ($child) {
                $theme = $child->getTheme();

                return [
                    'id' => $child->id,
                    'title' => $child->title,
                    'slug' => $child->slug,
                    'tag' => $child->tag,
                    'icon_bg' => $theme['bg'],
                    'icon_svg' => $theme['svg'],
                    'doctors_count' => $child->getMatchingDoctors()->count(),
                    'url' => route('services.detail', $child->slug),
                ];
            })
            : collect();

        $rawInapService = Service::where('slug', 'rawat-inap')->first();
        $rawatInapRooms = $rawInapService
            ? $rawInapService->activeChildren()->get()->map(function ($child) {
                $theme = $child->getTheme();

                return [
                    'id' => $child->id,
                    'title' => $child->title,
                    'slug' => $child->slug,
                    'tag' => $child->tag,
                    'icon_bg' => $theme['bg'],
                    'icon_svg' => $theme['svg'],
                    'facilities' => is_array($child->facilities) ? array_slice($child->facilities, 0, 3) : [],
                    'url' => route('services.detail', $child->slug),
                ];
            })
            : collect();

        return view('public.medical.services.index', compact('services', 'category', 'allServices', 'rawatJalanPolis', 'rawatInapRooms'));
    }

    /**
     * Detail Layanan Medis
     */
    public function serviceDetail(Request $request, string $slug)
    {
        if ($slug === 'rawat-inap') {
            return redirect()->route('services', ['kategori' => 'rawat-inap']);
        }
        if ($slug === 'rawat-jalan') {
            return redirect()->route('services', ['kategori' => 'rawat-jalan']);
        }

        $from = $request->query('from');
        $cameFromHome = false;

        if ($from === 'beranda') {
            $cameFromHome = true;
        } elseif ($from !== 'layanan') {
            $referer = $request->headers->get('referer');
            if ($referer) {
                $parsed = parse_url($referer);
                $refererHost = $parsed['host'] ?? null;
                $refererPath = trim($parsed['path'] ?? '', '/');

                if ($refererHost === $request->getHost() && $refererPath === '') {
                    $cameFromHome = true;
                }
            }
        }

        $data = $this->serviceService->getServiceDetailWithRelated($slug, 3);
        $data['cameFromHome'] = $cameFromHome;

        return view('public.medical.services.detail', $data);
    }

    /**
     * Jadwal & Direktori Dokter Spesialis
     */
    public function doctors(Request $request)
    {
        // Parameter tanggal opsional (jika tidak difilter, tampilkan direktori Semua Dokter)
        $date = $request->query('tanggal', null);
        $simrsData = $date ? $this->doctorService->getSimrsSchedules($date) : ['status' => 'success', 'data' => []];
        $doctors = $this->doctorService->getActiveOrdered();
        $specialities = $this->doctorService->getSpecialities();

        return view('public.medical.doctors.index', compact('doctors', 'specialities', 'simrsData', 'date'));
    }

    /**
     * Endpoint API JSON untuk jadwal dokter SIMRS (dipanggil saat user ganti tanggal)
     */
    public function apiSimrsSchedules(Request $request)
    {
        $date = $request->query('tanggal', now()->format('Y-m-d'));
        $data = $this->doctorService->getSimrsSchedules($date);

        return response()->json($data);
    }

    /**
     * Detail Profil Dokter
     */
    public function doctorDetail(int|string $identifier)
    {
        $doctor = $this->doctorService->getDoctorDetail($identifier);

        return view('public.medical.doctors.detail', compact('doctor'));
    }

    /**
     * Ketersediaan Tempat Tidur & Kamar Inap (Live SIMRS GOS2 RSUD)
     */
    public function information(Request $request)
    {
        $forceRefresh = $request->boolean('refresh');
        $simrsData = $this->bedService->getSimrsBedAvailability($forceRefresh);

        $beds = $simrsData['beds'] ?? [];
        $summary = $simrsData['summary'] ?? [];
        $classes = $simrsData['classes'] ?? [];
        $lastUpdated = $simrsData['last_updated'] ?? now()->format('d M Y, H:i').' WIB';
        $isLive = $simrsData['is_live'] ?? false;
        $isFallback = $simrsData['is_fallback'] ?? false;

        return view('public.medical.beds.index', compact('beds', 'summary', 'classes', 'lastUpdated', 'isLive', 'isFallback'));
    }

    /**
     * API JSON Ketersediaan Tempat Tidur (Untuk Auto-refresh / Real-Time Client Side)
     */
    public function apiBedAvailability(Request $request)
    {
        $forceRefresh = $request->boolean('refresh');
        $data = $this->bedService->getSimrsBedAvailability($forceRefresh);

        return response()->json($data);
    }

    /**
     * Halaman Jelajah Virtual Tour 360° (Daftar & Viewer Ruangan Fullscreen)
     */
    public function virtualTour()
    {
        return $this->renderVirtualTour(null);
    }

    /**
     * Halaman Jelajah Virtual Tour 360° untuk Ruangan Tertentu
     */
    public function virtualTourRoom(string $slug)
    {
        return $this->renderVirtualTour($slug);
    }

    /**
     * Susun data seluruh ruangan yang memiliki foto 360° untuk viewer layar penuh.
     */
    protected function renderVirtualTour(?string $slug)
    {
        $categoryLabels = [
            'rawat-inap' => 'Rawat Inap',
            'rawat-jalan' => 'Rawat Jalan',
            'unggulan' => 'Layanan Unggulan',
            'darurat' => 'IGD & Gawat Darurat',
            'penunjang' => 'Penunjang Medis',
            'penunjang-non-medis' => 'Penunjang Non Medis',
            'bedah-sentral' => 'Bedah Sentral',
        ];

        $services = Service::query()
            ->with('parent:id,title,slug,category')
            ->where('is_active', true)
            ->orderBy('order')
            ->orderBy('title')
            ->get();

        $rooms = $services->map(function (Service $service) use ($categoryLabels) {
            $rawPanoramas = $service->getPanoramaItems();
            if (empty($rawPanoramas)) {
                return null;
            }

            $panoramas = collect($rawPanoramas)->values()->map(function ($item, $idx) {
                $src = trim((string) ($item['src'] ?? ''));

                $isEmbed = str_contains($src, 'google.com/maps/embed')
                    || str_contains($src, 'kuula.co')
                    || str_contains($src, 'matterport.com')
                    || str_contains($src, 'panoraven.com')
                    || str_contains($src, '360go.id')
                    || str_contains($src, '<iframe');

                if (! $isEmbed && $src !== '' && ! str_starts_with($src, 'http://') && ! str_starts_with($src, 'https://')) {
                    $src = asset(ltrim($src, '/'));
                }

                return [
                    'src' => $src,
                    'label' => trim((string) ($item['label'] ?? '')) ?: ('Sudut '.($idx + 1)),
                    'is_embed' => $isEmbed,
                    'is_iframe_html' => str_contains($src, '<iframe'),
                ];
            })->filter(fn ($i) => $i['src'] !== '')->values()->all();

            if (empty($panoramas)) {
                return null;
            }

            $catKey = $service->parent?->category ?: ($service->category ?: 'lainnya');
            $catLabel = $categoryLabels[$catKey]
                ?? ($service->parent?->title ?: ucwords(str_replace('-', ' ', $catKey)));

            $thumb = $service->card_image_url;
            if (! $thumb) {
                $firstNonEmbed = collect($panoramas)->first(fn ($p) => ! $p['is_embed']);
                $thumb = $firstNonEmbed['src'] ?? null;
            }

            $metaParts = array_filter([
                $service->parent?->title ?: $catLabel,
                $service->tag ?: null,
            ]);

            return [
                'id' => $service->id,
                'slug' => $service->slug,
                'title' => $service->title,
                'category' => $catLabel,
                'tag' => $service->tag ?: '',
                'meta' => implode(' · ', array_unique($metaParts)),
                'excerpt' => $service->excerpt ?: Str::limit(strip_tags((string) $service->description), 220),
                'facilities' => is_array($service->facilities) ? array_values($service->facilities) : [],
                'thumb' => $thumb,
                'detail_url' => route('services.detail', $service->slug),
                'tour_url' => route('virtual-tour.room', $service->slug),
                'panoramas' => $panoramas,
            ];
        })->filter()->values();

        $initialRoom = null;
        if ($slug !== null) {
            $initialRoom = $rooms->firstWhere('slug', $slug);
            if (! $initialRoom) {
                $initialRoom = $rooms->first();
            }
        } else {
            $initialRoom = $rooms->first();
        }

        $categories = $rooms->pluck('category')->unique()->values()->prepend('Semua')->values();

        return view('public.medical.virtual-tour.index', [
            'rooms' => $rooms->values(),
            'initialRoom' => $initialRoom,
            'categories' => $categories,
        ]);
    }
}
