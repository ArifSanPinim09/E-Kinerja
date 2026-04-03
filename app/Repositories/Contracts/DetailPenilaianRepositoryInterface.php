<?php

namespace App\Repositories\Contracts;

interface DetailPenilaianRepositoryInterface
{
    public function all();
    public function find(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function findByPenilaian(int $penilaianId);
    public function deleteByPenilaian(int $penilaianId);
}
