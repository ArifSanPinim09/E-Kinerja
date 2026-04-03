<?php

namespace App\Repositories\Contracts;

interface KpiRepositoryInterface
{
    public function all();
    public function find(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function findBySekolah(int $sekolahId);
    public function calculateTotalBobot(int $sekolahId): float;
    public function getPaginatedWithFilters(?int $sekolahId = null, ?string $search = null, int $perPage = 10);
}
