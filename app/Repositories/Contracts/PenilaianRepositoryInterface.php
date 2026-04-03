<?php

namespace App\Repositories\Contracts;

interface PenilaianRepositoryInterface
{
    public function all();
    public function find(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function findByGuruAndJenis(int $periodeId, int $guruId, string $jenis);
    public function findAllByGuruAndJenis(int $periodeId, int $guruId, string $jenis);
    public function countByGuruAndJenis(int $periodeId, int $guruId, string $jenis): int;
    public function findByGuruPenilaiAndJenis(int $periodeId, int $guruId, int $penilaiId, string $jenis);
    public function countByPenilaiAndJenis(int $periodeId, int $penilaiId, string $jenis, string $status = null): int;
}
