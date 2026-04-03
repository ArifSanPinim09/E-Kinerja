<?php

namespace App\Repositories\Eloquent;

use App\Models\Kpi;
use App\Repositories\Contracts\KpiRepositoryInterface;

class KpiRepository implements KpiRepositoryInterface
{
    public function __construct(private Kpi $model)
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
        $kpi = $this->model->findOrFail($id);
        $kpi->update($data);
        return $kpi;
    }

    public function delete(int $id)
    {
        $kpi = $this->model->findOrFail($id);
        return $kpi->delete();
    }

    public function findBySekolah(int $sekolahId)
    {
        return $this->model
            ->where('sekolah_id', $sekolahId)
            ->get();
    }

    public function calculateTotalBobot(int $sekolahId): float
    {
        return $this->model
            ->where('sekolah_id', $sekolahId)
            ->sum('bobot');
    }

    public function getPaginatedWithFilters(?int $sekolahId = null, ?string $search = null, int $perPage = 10)
    {
        $query = $this->model->with('sekolah');

        if ($sekolahId) {
            $query->where('sekolah_id', $sekolahId);
        }

        if ($search) {
            $query->where('nama_kpi', 'like', "%{$search}%");
        }

        return $query->orderBy('sekolah_id')->orderBy('nama_kpi')->paginate($perPage);
    }
}
