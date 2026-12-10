<?php

namespace App\Modules\Medical\Repositories;

use App\Models\Service;
use App\Modules\Common\Repositories\BaseRepository;
use App\Modules\Medical\Contracts\ServiceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class ServiceRepository extends BaseRepository implements ServiceRepositoryInterface
{
    public function __construct(Service $model)
    {
        parent::__construct($model);
    }

    public function getOrdered(): Collection
    {
        return $this->model
            ->with(['parent', 'children'])
            ->orderByRaw('CASE WHEN parent_id IS NULL THEN 0 ELSE 1 END')
            ->orderBy('parent_id')
            ->orderBy('order')
            ->orderBy('id')
            ->get();
    }

    public function getActiveOrdered(): Collection
    {
        return $this->model
            ->with('activeChildren')
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('order')
            ->orderBy('id')
            ->get();
    }

    public function getByCategory(string $category = 'semua'): Collection
    {
        $query = $this->model
            ->with('activeChildren')
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('order')
            ->orderBy('id');

        if ($category === 'semua' || empty($category)) {
            return $query->get();
        }

        // Map kategori ke kolom category atau slug layanan spesifik
        $map = [
            'darurat' => ['category' => 'darurat', 'slugs' => ['igd-24-jam']],
            'rawat-jalan' => ['category' => 'rawat-jalan', 'slugs' => ['rawat-jalan']],
            'rawat-inap' => ['category' => 'rawat-inap', 'slugs' => ['rawat-inap']],
            'unggulan' => ['category' => 'unggulan'],
            'penunjang' => ['category' => 'penunjang'],
            'penunjang-non-medis' => ['category' => 'penunjang-non-medis'],
            'sanitasi' => ['slugs' => ['sanitasi']],
            'cssd' => ['slugs' => ['cssd']],
            'laundry' => ['slugs' => ['laundry']],
            'kesling' => ['slugs' => ['kesling']],
            'bedah-sentral' => ['slugs' => ['bedah-sentral']],
            'ibs' => ['slugs' => ['bedah-sentral']],
            'hemodialisa' => ['slugs' => ['hemodialisa']],
            'mcu' => ['slugs' => ['medical-check-up']],
            'medical-check-up' => ['slugs' => ['medical-check-up']],
            'farmasi' => ['slugs' => ['farmasi']],
            'gizi' => ['slugs' => ['instalasi-gizi']],
            'instalasi-gizi' => ['slugs' => ['instalasi-gizi']],
            'laboratorium' => ['slugs' => ['laboratorium']],
            'radiologi' => ['slugs' => ['radiologi']],
        ];

        if (isset($map[$category])) {
            $query->where(function ($q) use ($map, $category) {
                if (isset($map[$category]['category'])) {
                    $q->where('category', $map[$category]['category']);
                }
                if (isset($map[$category]['slugs'])) {
                    if (isset($map[$category]['category'])) {
                        $q->orWhereIn('slug', $map[$category]['slugs']);
                    } else {
                        $q->whereIn('slug', $map[$category]['slugs']);
                    }
                }
            });
        } else {
            $query->where(function ($q) use ($category) {
                $q->where('category', $category)
                    ->orWhere('slug', $category);
            });
        }

        return $query->get();
    }

    public function getRelatedServices(int $excludeId, int $limit = 3): Collection
    {
        return $this->model->where('id', '!=', $excludeId)
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('order')
            ->take($limit)
            ->get();
    }

    public function findBySlug(string $slug): ?Service
    {
        $service = $this->model->where('slug', $slug)->first();
        if ($service) {
            return $service;
        }

        // Fallback jika diakses menggunakan slug dari judul lengkap (misal: poliklinik-rawat-jalan vs rawat-jalan)
        return $this->model->get()->first(function (Service $item) use ($slug) {
            $titleSlug = Str::slug($item->title);

            return $titleSlug === $slug
                || str_contains($slug, $item->slug)
                || str_contains($titleSlug, $slug);
        });
    }
}
