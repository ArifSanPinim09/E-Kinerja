<?php

namespace App\Repositories\Eloquent;

use App\Models\PeriodePenilaian;
use App\Repositories\Contracts\PeriodeRepositoryInterface;

class PeriodeRepository implements PeriodeRepositoryInterface
{
    public function __construct(private PeriodePenilaian $model)
    {
    }

    public function all()
    {
        return $this->model->with('sekolah')->get();
    }

    public function find(int $id)
    {
        return $this->model->with('sekolah')->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $periode = $this->model->findOrFail($id);
        $periode->update($data);
        return $periode;
    }

    public function delete(int $id)
    {
        $periode = $this->model->findOrFail($id);
        return $periode->delete();
    }

    public function findActiveBySekolah(int $sekolahId)
    {
        return $this->model
            ->where('sekolah_id', $sekolahId)
            ->where('status', 'aktif')
            ->first();
    }

    public function findBySekolah(int $sekolahId)
    {
        return $this->model
            ->where('sekolah_id', $sekolahId)
            ->get();
    }

    public function deactivateAllBySekolah(int $sekolahId)
    {
        return $this->model
            ->where('sekolah_id', $sekolahId)
            ->update(['status' => 'nonaktif']);
    }
}
