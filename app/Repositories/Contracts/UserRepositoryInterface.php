<?php

namespace App\Repositories\Contracts;

interface UserRepositoryInterface
{
    public function all();
    public function find(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function paginate(int $perPage = 10);
    public function findByEmail(string $email);
    public function getGuruBySekolah(int $sekolahId, int $perPage = 10);
    public function searchByNameOrNip(string $search, int $sekolahId, int $perPage = 10);
    public function getPaginatedWithFilters(?string $role = null, ?int $sekolahId = null, ?string $search = null, int $perPage = 10);
}
