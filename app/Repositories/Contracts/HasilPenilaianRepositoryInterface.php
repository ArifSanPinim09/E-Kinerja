<?php

namespace App\Repositories\Contracts;

interface HasilPenilaianRepositoryInterface
{
    public function all();
    public function find(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function findByGuruAndPeriode(int $guruId, int $periodeId);
    public function updateOrCreate(array $attributes, array $values);
}
