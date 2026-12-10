<?php

namespace App\Modules\Navigation\Repositories;

use App\Models\Menu;
use App\Modules\Common\Repositories\BaseRepository;
use App\Modules\Navigation\Contracts\MenuRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class MenuRepository extends BaseRepository implements MenuRepositoryInterface
{
    public function __construct(Menu $model)
    {
        parent::__construct($model);
    }

    public function getTreeByLocation(string $location = 'public'): Collection
    {
        return $this->model->where('location', $location)
            ->whereNull('parent_id')
            ->with(['children.children'])
            ->orderBy('order')
            ->get();
    }

    public function getParentsByLocation(string $location = 'public', ?int $excludeId = null): Collection
    {
        $query = $this->model->where('location', $location)
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('order');

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->get();
    }

    public function getStats(): array
    {
        return [
            'total_public' => $this->model->where('location', 'public')->count(),
            'total_admin' => $this->model->where('location', 'admin')->count(),
            'active_public' => $this->model->where('location', 'public')->where('is_active', true)->count(),
            'active_admin' => $this->model->where('location', 'admin')->where('is_active', true)->count(),
        ];
    }

    public function paginateWithFilter(string $location = 'public', ?string $search = null, int $perPage = 10): LengthAwarePaginator
    {
        $query = $this->model->with(['parent', 'children'])
            ->where('menus.location', $location)
            ->leftJoin('menus as p', 'p.id', '=', 'menus.parent_id')
            ->select('menus.*');

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('menus.title', 'like', "%{$search}%")
                    ->orWhere('menus.route_name', 'like', "%{$search}%")
                    ->orWhere('menus.url', 'like', "%{$search}%")
                    ->orWhere('menus.permission_name', 'like', "%{$search}%")
                    ->orWhere('p.title', 'like', "%{$search}%");
            });
        }

        return $query->orderByRaw('COALESCE(p.`order`, menus.`order`) ASC, CASE WHEN menus.parent_id IS NULL THEN 0 ELSE 1 END ASC, menus.`order` ASC, menus.id ASC')
            ->paginate($perPage);
    }
}
