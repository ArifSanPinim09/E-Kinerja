<?php

namespace App\Repositories\Contracts;

interface SekolahRepositoryInterface
{
    public function all();
    public function find(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function paginate(int $perPage = 10);
    public function findByYayasan(int $yayasanId, int $perPage = 10);
}
