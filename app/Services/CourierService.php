<?php

namespace App\Services;

use App\Repositories\CourierRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class CourierService
{
    public function __construct(
        protected CourierRepositoryInterface $repository
    ) {}

    public function getAll(array $params = []): LengthAwarePaginator
    {
        $filters = $this->buildFilters($params);
        $perPage = (int) ($params['per_page'] ?? 15);
        $perPage = max(1, min($perPage, 100));

        return $this->repository->getPaginated($filters, $perPage);
    }

    public function getById(int $id): ?Model
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): Model
    {
        if (empty($data['registered_at'])) {
            $data['registered_at'] = now();
        }

        if (!isset($data['is_active'])) {
            $data['is_active'] = true;
        }

        return $this->repository->create($data);
    }

    public function update(int $id, array $data): ?Model
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function exists(int $id): bool
    {
        return $this->repository->exists($id);
    }

    protected function buildFilters(array $params): array
    {
        $filters = [];

        if (!empty($params['search'])) {
            $filters['search'] = $params['search'];
        }

        if (!empty($params['level'])) {
            $levels = array_map('intval', explode(',', $params['level']));
            $filters['levels'] = array_filter($levels, fn($level) => $level >= 1 && $level <= 5);
        }

        $filters['sort_by'] = ($params['sort_by'] ?? '') === 'registered_at' ? 'registered_at' : 'name';
        $filters['sort_direction'] = ($params['sort_direction'] ?? 'asc') === 'desc' ? 'desc' : 'asc';

        return $filters;
    }
}