<?php

namespace App\Repositories\Contracts;

interface PeriodeRepositoryInterface
{
    public function all();
    public function find(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function findActiveBySekolah(int $sekolahId);
    public function findBySekolah(int $sekolahId);
    public function deactivateAllBySekolah(int $sekolahId);
}
