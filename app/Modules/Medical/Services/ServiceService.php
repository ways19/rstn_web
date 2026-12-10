<?php

namespace App\Modules\Medical\Services;

use App\Models\Offer;
use App\Models\Service;
use App\Modules\Medical\Contracts\ServiceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class ServiceService
{
    public function __construct(
        protected ServiceRepositoryInterface $serviceRepository
    ) {}

    public function getAllOrdered(): Collection
    {
        return $this->serviceRepository->getOrdered();
    }

    public function getActiveOrdered(): Collection
    {
        return $this->serviceRepository->getActiveOrdered();
    }

    public function getByCategory(string $category = 'semua'): Collection
    {
        return $this->serviceRepository->getByCategory($category);
    }

    public function findBySlug(string $slug): ?Service
    {
        return $this->serviceRepository->findBySlug($slug);
    }

    public function getParentOptions(?int $excludeId = null): Collection
    {
        return Service::whereNull('parent_id')
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->orderBy('order')
            ->orderBy('id')
            ->get();
    }

    public function getServiceDetailWithRelated(string $slug, int $relatedLimit = 3): array
    {
        $service = $this->findBySlug($slug);
        if (! $service) {
            abort(404);
        }

        $service->load(['parent', 'activeChildren']);

        $subServices = $service->activeChildren->map(function (Service $child) {
            $theme = $child->getTheme();
            $child->setAttribute('doctors_count', $child->getMatchingDoctors()->count());
            $child->setAttribute('icon_bg', $theme['bg']);
            $child->setAttribute('icon_svg', $theme['svg']);
            $child->setAttribute('preview_facilities', is_array($child->facilities) ? array_slice($child->facilities, 0, 3) : []);
            return $child;
        });

        if ($service->parent_id) {
            $poliDoctors = $service->getMatchingDoctors();
            $relatedServices = Service::where('parent_id', $service->parent_id)
                ->where('id', '!=', $service->id)
                ->where('is_active', true)
                ->orderBy('order')
                ->orderBy('title')
                ->take(6)
                ->get();
        } else {
            $poliDoctors = new Collection();
            $relatedServices = $this->serviceRepository->getRelatedServices($service->id, $relatedLimit);
        }

        return compact('service', 'relatedServices', 'subServices', 'poliDoctors');
    }

    public function createService(array $data): Service
    {
        $facilities = $this->parseFacilities($data);

        $parentId = ! empty($data['parent_id']) ? (int) $data['parent_id'] : null;

        $rawatJalanService = Service::where('slug', 'rawat-jalan')->first();
        $isPoliChild = $parentId && $rawatJalanService && ($parentId === $rawatJalanService->id);

        if ($isPoliChild) {
            $procedures = ! empty($data['procedures_text'])
                ? array_values(array_filter(array_map(function ($line) {
                    return preg_replace('/^\d+[\.\)\-]\s*/', '', trim($line));
                }, explode("\n", $data['procedures_text']))))
                : Service::defaultProcedures();
        } else {
            $procedures = null;
        }

        $description = $data['description'] ?? ($data['excerpt'] ?? null);
        $excerpt = ! empty($data['excerpt']) ? $data['excerpt'] : ($description ? Str::limit(strip_tags($description), 180) : null);

        if (isset($data['order']) && $data['order'] !== null && $data['order'] !== '') {
            $order = (int) $data['order'];
        } else {
            $maxOrder = $parentId
                ? Service::where('parent_id', $parentId)->max('order')
                : Service::whereNull('parent_id')->max('order');
            $order = ($maxOrder ?? 0) + 1;
        }

        /** @var Service $service */
        $service = $this->serviceRepository->create([
            'parent_id' => $parentId,
            'title' => $data['title'],
            'slug' => Str::slug($data['title']),
            'category' => $data['category'],
            'tag' => $data['tag'] ?? null,
            'excerpt' => $excerpt,
            'description' => $description,
            'facilities' => $facilities,
            'procedures' => $procedures,
            'image_card' => $data['image_card'] ?? null,
            'image' => $data['image'] ?? null,
            'gallery' => $data['gallery'] ?? null,
            'image_360' => $data['image_360'] ?? null,
            'gallery_360' => $data['gallery_360'] ?? null,
            'order' => $order,
            'is_active' => $data['is_active'] ?? true,
            'show_in_slider_unggulan' => array_key_exists('show_in_slider_unggulan', $data) ? (bool) $data['show_in_slider_unggulan'] : ($data['category'] === 'unggulan'),
            'show_in_slider_penawaran' => array_key_exists('show_in_slider_penawaran', $data) ? (bool) $data['show_in_slider_penawaran'] : false,
        ]);

        $this->syncOfferFromService($service, $data['offer_title'] ?? null);

        return $service;
    }

    public function updateService(Service $service, array $data): Service
    {
        $facilities = (array_key_exists('facilities_json', $data) || array_key_exists('facilities_text', $data))
            ? $this->parseFacilities($data)
            : $service->facilities;

        $parentId = ! empty($data['parent_id']) ? (int) $data['parent_id'] : null;
        if ($parentId === $service->id) {
            $parentId = null;
        }

        $rawatJalanService = Service::where('slug', 'rawat-jalan')->first();
        $isPoliChild = $parentId && $rawatJalanService && ($parentId === $rawatJalanService->id);

        if ($isPoliChild) {
            $procedures = ! empty($data['procedures_text'])
                ? array_values(array_filter(array_map(function ($line) {
                    return preg_replace('/^\d+[\.\)\-]\s*/', '', trim($line));
                }, explode("\n", $data['procedures_text']))))
                : (! empty($service->procedures) ? $service->procedures : Service::defaultProcedures());
        } else {
            $procedures = null;
        }

        $description = array_key_exists('description', $data) ? $data['description'] : $service->description;
        if (empty($description) && ! empty($data['excerpt'])) {
            $description = $data['excerpt'];
        }
        $excerpt = ! empty($data['excerpt']) ? $data['excerpt'] : ($description ? Str::limit(strip_tags($description), 180) : $service->excerpt);

        $service->update([
            'parent_id' => $parentId,
            'title' => $data['title'],
            'slug' => $service->slug ?: Str::slug($data['title']),
            'category' => $data['category'],
            'tag' => $data['tag'] ?? null,
            'excerpt' => $excerpt,
            'description' => $description,
            'facilities' => $facilities,
            'procedures' => $procedures,
            'image_card' => array_key_exists('image_card', $data) ? ($data['image_card'] ?: null) : $service->image_card,
            'image' => array_key_exists('image', $data) ? ($data['image'] ?: null) : $service->image,
            'gallery' => array_key_exists('gallery', $data) ? $data['gallery'] : $service->gallery,
            'image_360' => array_key_exists('image_360', $data) ? ($data['image_360'] ?: null) : $service->image_360,
            'gallery_360' => array_key_exists('gallery_360', $data) ? $data['gallery_360'] : $service->gallery_360,
            'order' => array_key_exists('order', $data) && $data['order'] !== null && $data['order'] !== '' ? (int) $data['order'] : ($service->order ?? 0),
            'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : $service->is_active,
            'show_in_slider_unggulan' => array_key_exists('show_in_slider_unggulan', $data) ? (bool) $data['show_in_slider_unggulan'] : ($data['category'] === 'unggulan' ? $service->show_in_slider_unggulan : false),
            'show_in_slider_penawaran' => array_key_exists('show_in_slider_penawaran', $data) ? (bool) $data['show_in_slider_penawaran'] : false,
        ]);

        $this->syncOfferFromService($service->fresh(), $data['offer_title'] ?? null);

        return $service;
    }

    public function syncOfferFromService(Service $service, ?string $customTitle = null): ?Offer
    {
        if (! $service->show_in_slider_penawaran) {
            Offer::where('service_id', $service->id)->delete();
            return null;
        }

        $offer = Offer::firstOrNew(['service_id' => $service->id]);

        if (! empty($customTitle)) {
            $offer->title = $customTitle;
        } elseif (empty($offer->title)) {
            $offer->title = $service->title;
        }

        $offer->slug = $offer->slug ?: ($service->slug ?: Str::slug($offer->title));
        $offer->badge = $service->tag ?: ($offer->badge ?: null);

        // Jika ada image_card pada layanan, gunakan itu
        if (! empty($service->image_card)) {
            $offer->image = $service->image_card;
        } elseif (empty($offer->image)) {
            $offer->image = $service->image ?: 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=800&q=80';
        }

        $offer->excerpt = $offer->excerpt ?: $service->excerpt;
        $offer->description = $offer->description ?: ($service->description ?: $service->excerpt);
        $offer->cta_text = $offer->cta_text ?: 'Selengkapnya';
        $offer->order = $offer->order ?: ($service->order ?? 0);
        $offer->is_active = (bool) $service->is_active;
        $offer->save();

        return $offer;
    }

    protected function parseFacilities(array $data): array
    {
        $facilities = [];

        if (! empty($data['facilities_json'])) {
            $decoded = json_decode($data['facilities_json'], true);
            if (is_array($decoded)) {
                foreach ($decoded as $item) {
                    if (is_array($item)) {
                        $t = trim($item['title'] ?? '');
                        $d = trim($item['description'] ?? '');
                        if ($t !== '') {
                            $facilities[] = [
                                'title' => $t,
                                'description' => $d,
                            ];
                        }
                    } elseif (is_string($item) && trim($item) !== '') {
                        $facilities[] = [
                            'title' => trim($item),
                            'description' => '',
                        ];
                    }
                }
            }
        } elseif (! empty($data['facilities_text'])) {
            $defaultDescriptions = Service::defaultFacilityDescriptions();
            foreach (explode("\n", $data['facilities_text']) as $line) {
                $line = trim($line);
                if ($line === '') continue;
                if (str_contains($line, ':')) {
                    [$t, $d] = explode(':', $line, 2);
                    $facilities[] = [
                        'title' => trim($t),
                        'description' => trim($d),
                    ];
                } else {
                    $key = mb_strtolower($line);
                    $facilities[] = [
                        'title' => $line,
                        'description' => $defaultDescriptions[$key] ?? '',
                    ];
                }
            }
        }

        return $facilities;
    }

    public function deleteService(Service $service): bool
    {
        Offer::where('service_id', $service->id)->delete();
        return $this->serviceRepository->delete($service->id);
    }
}
