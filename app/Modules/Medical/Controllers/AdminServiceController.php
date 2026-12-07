<?php

namespace App\Modules\Medical\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Modules\Medical\Requests\ServiceRequest;
use App\Modules\Medical\Services\ServiceService;

class AdminServiceController extends Controller
{
    public function __construct(
        protected ServiceService $serviceService
    ) {}

    public function index()
    {
        $services = $this->serviceService->getAllOrdered();
        return view('admin.medical.services.index', compact('services'));
    }

    public function create()
    {
        $parentServices = $this->serviceService->getParentOptions();
        return view('admin.medical.services.create', compact('parentServices'));
    }

    public function store(ServiceRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['show_in_slider_unggulan'] = $request->boolean('show_in_slider_unggulan', $data['category'] === 'unggulan');
        $data['show_in_slider_penawaran'] = $request->boolean('show_in_slider_penawaran', false);

        $photos = $this->handlePhotoUploads($request);
        $data['image_card'] = $photos['image_card'];
        $data['image'] = $photos['image'];
        $data['gallery'] = $photos['gallery'];
        $data['image_360'] = $photos['image_360'];
        $data['gallery_360'] = $photos['gallery_360'];

        $this->serviceService->createService($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        $service->load(['parent', 'children', 'offer']);
        $parentServices = $this->serviceService->getParentOptions($service->id);
        $matchingDoctors = $service->getMatchingDoctors();
        return view('admin.medical.services.edit', compact('service', 'parentServices', 'matchingDoctors'));
    }

    public function update(ServiceRequest $request, Service $service)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['show_in_slider_unggulan'] = $request->boolean('show_in_slider_unggulan', $data['category'] === 'unggulan');
        $data['show_in_slider_penawaran'] = $request->boolean('show_in_slider_penawaran', false);

        $photos = $this->handlePhotoUploads($request, $service);
        $data['image_card'] = $photos['image_card'];
        $data['image'] = $photos['image'];
        $data['gallery'] = $photos['gallery'];
        $data['image_360'] = $photos['image_360'];
        $data['gallery_360'] = $photos['gallery_360'];

        $this->serviceService->updateService($service, $data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $this->serviceService->deleteService($service);
        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus.');
    }

    protected function handlePhotoUploads(ServiceRequest $request, ?Service $service = null): array
    {
        $mode = $request->input('photo_mode', 'both');
        $image = $service?->image;
        $image360 = $service?->image_360;

        // A. FOTO CARD (KARTU LAYANAN DI /layanan & FLYER /penawaran)
        // Layanan turunan hanya menggunakan kartu jika dijadikan penawaran
        $isPenawaran = $request->boolean('show_in_slider_penawaran');
        $imageCard = ($request->filled('parent_id') && ! $isPenawaran) ? null : $service?->image_card;
        $removeCard = $request->boolean('remove_image_card') || ($request->has('image_card') && trim((string) $request->input('image_card')) === '');
        if ($request->filled('parent_id') && ! $isPenawaran && ! $request->hasFile('image_card_file') && ! $request->filled('image_card')) {
            $imageCard = null;
        } elseif ($request->hasFile('image_card_file')) {
            $path = $request->file('image_card_file')->store('services', 'public');
            $imageCard = '/storage/' . $path;
        } elseif ($removeCard) {
            $imageCard = null;
        } elseif ($request->filled('image_card')) {
            $imageCard = $request->input('image_card');
        } elseif ($request->has('image_card')) {
            $imageCard = null;
        }

        // B. MEDIA FOTO HALAMAN DETAIL (GALERI FOTO BIASA & 360°)
        $removeNormal = $request->boolean('remove_image');

        $currentGallery = [];
        if ($request->has('existing_gallery')) {
            $currentGallery = array_values(array_filter((array) $request->input('existing_gallery', [])));
        } elseif ($service) {
            $currentGallery = $service->getGalleryPhotos();
        }

        if ($request->has('deleted_gallery')) {
            $deleted = (array) $request->input('deleted_gallery', []);
            $currentGallery = array_values(array_filter($currentGallery, fn ($item) => ! in_array($item, $deleted)));
        }

        if ($removeNormal) {
            $currentGallery = [];
        }

        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('services/gallery', 'public');
                    $currentGallery[] = '/storage/' . $path;
                }
            }
        }

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('services', 'public');
            array_unshift($currentGallery, '/storage/' . $path);
        } elseif ($request->filled('image')) {
            $url = trim((string) $request->input('image'));
            if (! in_array($url, $currentGallery)) {
                $currentGallery[] = $url;
            }
        }

        $gallery = array_values(array_unique(array_filter($currentGallery)));
        $image = ! empty($gallery) ? $gallery[0] : null;
        if ($removeNormal && ! $request->hasFile('image_file') && ! $request->hasFile('gallery_files')) {
            $image = null;
            $gallery = [];
        }

        // C. FOTO 360° VIRTUAL TOUR (MENDUKUNG MULTI-SCENE + BACKWARD COMPATIBLE)
        $remove360 = $request->boolean('remove_image_360');
        $currentGallery360 = [];

        if ($request->has('existing_gallery_360')) {
            $existingSrcs = (array) $request->input('existing_gallery_360', []);
            $existingLabels = (array) $request->input('existing_gallery_360_labels', []);
            foreach ($existingSrcs as $idx => $src) {
                $cleanSrc = trim((string) $src);
                if ($cleanSrc !== '') {
                    $currentGallery360[] = [
                        'src' => $cleanSrc,
                        'label' => trim((string) ($existingLabels[$idx] ?? '')),
                    ];
                }
            }
        } elseif ($service) {
            $currentGallery360 = $service->getPanoramaItems();
        }

        if ($request->has('deleted_gallery_360')) {
            $deleted360 = (array) $request->input('deleted_gallery_360', []);
            $currentGallery360 = array_values(array_filter(
                $currentGallery360,
                fn ($item) => ! in_array($item['src'], $deleted360, true)
            ));
        }

        if ($remove360 && ! $request->hasFile('gallery_360_files') && ! $request->hasFile('image_360_file')) {
            $currentGallery360 = [];
        }

        if ($request->hasFile('gallery_360_files')) {
            $newLabels = (array) $request->input('gallery_360_new_labels', []);
            foreach ($request->file('gallery_360_files') as $idx => $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('services-360', 'public');
                    $currentGallery360[] = [
                        'src' => '/storage/' . $path,
                        'label' => trim((string) ($newLabels[$idx] ?? '')),
                    ];
                }
            }
        }

        // Backward compatibility untuk input tunggal image_360_file / image_360
        if ($request->hasFile('image_360_file')) {
            $path = $request->file('image_360_file')->store('services-360', 'public');
            array_unshift($currentGallery360, [
                'src' => '/storage/' . $path,
                'label' => '',
            ]);
        } elseif ($request->filled('image_360')) {
            $url360 = trim((string) $request->input('image_360'));
            $exists = collect($currentGallery360)->contains(fn ($item) => $item['src'] === $url360);
            if (! $exists) {
                $currentGallery360[] = [
                    'src' => $url360,
                    'label' => '',
                ];
            }
        }

        // Deduplikasi berdasarkan src sambil menjaga urutan & label
        $gallery360 = [];
        $seen360 = [];
        foreach ($currentGallery360 as $entry) {
            $src = trim((string) ($entry['src'] ?? ''));
            if ($src === '' || in_array($src, $seen360, true)) {
                continue;
            }
            $gallery360[] = [
                'src' => $src,
                'label' => trim((string) ($entry['label'] ?? '')),
            ];
            $seen360[] = $src;
        }

        $image360 = $gallery360[0]['src'] ?? null;

        // Safety: Pastikan jika ditandai hapus dan tidak upload file baru, nilainya benar-benar NULL
        if ($removeCard && ! $request->hasFile('image_card_file')) {
            $imageCard = null;
        }
        if ($removeNormal && ! $request->hasFile('image_file') && ! $request->hasFile('gallery_files')) {
            $image = null;
            $gallery = [];
        }
        if ($remove360 && empty($gallery360)) {
            $image360 = null;
            $gallery360 = [];
        }

        return [
            'image_card' => $imageCard,
            'image' => $image,
            'gallery' => $gallery,
            'image_360' => $image360,
            'gallery_360' => $gallery360,
        ];
    }
}
