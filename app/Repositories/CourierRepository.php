<?php

namespace App\Repositories;

use App\Models\Courier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class CourierRepository implements CourierRepositoryInterface
{
    public function __construct(
        protected Courier $model
    ) {}

    public function getPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }

        if (!empty($filters['levels'])) {
            $query->byLevels($filters['levels']);
        }

        $sortBy = $filters['sort_by'] ?? 'name';
        $sortDirection = $filters['sort_direction'] ?? 'asc';

        $allowedSortColumns = ['name', 'registered_at', 'level', 'created_at'];
        if (!in_array($sortBy, $allowedSortColumns)) {
            $sortBy = 'name';
        }

        $query->orderBy($sortBy, $sortDirection);

        return $query->paginate($perPage);
    }

    public function findById(int $id): ?Model
    {
        return $this->model->find($id);
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): ?Model
    {
        $courier = $this->findById($id);

        if (!$courier) {
            return null;
        }

        $courier->update($data);

        return $courier->fresh();
    }

    public function delete(int $id): bool
    {
        $courier = $this->findById($id);

        if (!$courier) {
            return false;
        }

        return $courier->delete();
    }

    public function exists(int $id): bool
    {
        return $this->model->where('id', $id)->exists();
    }
}