<?php

namespace App\Repositories\Eloquent;

use App\Models\DetailPenilaian;
use App\Repositories\Contracts\DetailPenilaianRepositoryInterface;

class DetailPenilaianRepository implements DetailPenilaianRepositoryInterface
{
    public function __construct(private DetailPenilaian $model)
    {
    }

    public function all()
    {
        return $this->model->with(['penilaian', 'kpi'])->get();
    }

    public function find(int $id)
    {
        return $this->model->with(['penilaian', 'kpi'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $detail = $this->model->findOrFail($id);
        $detail->update($data);
        return $detail;
    }

    public function delete(int $id)
    {
        $detail = $this->model->findOrFail($id);
        return $detail->delete();
    }

    public function findByPenilaian(int $penilaianId)
    {
        return $this->model
            ->where('penilaian_id', $penilaianId)
            ->with('kpi')
            ->get();
    }

    public function deleteByPenilaian(int $penilaianId)
    {
        return $this->model
            ->where('penilaian_id', $penilaianId)
            ->delete();
    }
}
