<?php

namespace App\Modules\Patient\Repositories;

use App\Models\Complaint;
use App\Modules\Common\Repositories\BaseRepository;
use App\Modules\Patient\Contracts\ComplaintRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ComplaintRepository extends BaseRepository implements ComplaintRepositoryInterface
{
    public function __construct(Complaint $model)
    {
        parent::__construct($model);
    }

    public function paginateLatest(int $perPage = 15, ?string $status = null, ?string $search = null): LengthAwarePaginator
    {
        $query = $this->model->latest();

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function getLatest(int $limit = 5): Collection
    {
        return $this->model->latest()->take($limit)->get();
    }

    public function countTotal(): int
    {
        return $this->model->count();
    }

    public function countNew(): int
    {
        return $this->model->where('status', 'baru')->count();
    }
}
