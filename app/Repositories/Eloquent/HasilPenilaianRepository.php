<?php

namespace App\Repositories\Eloquent;

use App\Models\HasilPenilaian;
use App\Repositories\Contracts\HasilPenilaianRepositoryInterface;

class HasilPenilaianRepository implements HasilPenilaianRepositoryInterface
{
    public function __construct(private HasilPenilaian $model)
    {
    }

    public function all()
    {
        return $this->model->with(['periode', 'guru.sekolah.yayasan'])->get();
    }

    public function find(int $id)
    {
        return $this->model->with(['periode', 'guru.sekolah'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $hasil = $this->model->findOrFail($id);
        $hasil->update($data);
        return $hasil;
    }

    public function delete(int $id)
    {
        $hasil = $this->model->findOrFail($id);
        return $hasil->delete();
    }

    public function findByGuruAndPeriode(int $guruId, int $periodeId)
    {
        return $this->model
            ->where('guru_id', $guruId)
            ->where('periode_id', $periodeId)
            ->with(['periode', 'guru'])
            ->first();
    }

    public function getByPeriodeAndSekolah(int $periodeId, int $sekolahId)
    {
        return $this->model
            ->where('periode_id', $periodeId)
            ->whereHas('guru', function ($query) use ($sekolahId) {
                $query->where('sekolah_id', $sekolahId);
            })
            ->with(['periode', 'guru.sekolah'])
            ->get();
    }

    public function updateOrCreate(array $attributes, array $values)
    {
        return $this->model->updateOrCreate($attributes, $values);
    }
}
