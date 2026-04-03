<?php

namespace App\Repositories\Eloquent;

use App\Models\Penilaian;
use App\Repositories\Contracts\PenilaianRepositoryInterface;

class PenilaianRepository implements PenilaianRepositoryInterface
{
    public function __construct(private Penilaian $model)
    {
    }

    public function all()
    {
        return $this->model->with(['periode', 'guru', 'penilai', 'detailPenilaian'])->get();
    }

    public function find(int $id)
    {
        return $this->model->with(['periode', 'guru', 'penilai', 'detailPenilaian'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $penilaian = $this->model->findOrFail($id);
        $penilaian->update($data);
        return $penilaian;
    }

    public function delete(int $id)
    {
        $penilaian = $this->model->findOrFail($id);
        return $penilaian->delete();
    }

    public function findByGuruAndJenis(int $periodeId, int $guruId, string $jenis)
    {
        return $this->model
            ->where('periode_id', $periodeId)
            ->where('guru_id', $guruId)
            ->where('jenis_penilaian', $jenis)
            ->with('detailPenilaian.kpi')
            ->first();
    }

    public function findAllByGuruAndJenis(int $periodeId, int $guruId, string $jenis)
    {
        return $this->model
            ->where('periode_id', $periodeId)
            ->where('guru_id', $guruId)
            ->where('jenis_penilaian', $jenis)
            ->with('detailPenilaian.kpi')
            ->get();
    }

    public function countByGuruAndJenis(int $periodeId, int $guruId, string $jenis): int
    {
        return $this->model
            ->where('periode_id', $periodeId)
            ->where('guru_id', $guruId)
            ->where('jenis_penilaian', $jenis)
            ->count();
    }

    public function findByGuruPenilaiAndJenis(int $periodeId, int $guruId, int $penilaiId, string $jenis)
    {
        return $this->model
            ->where('periode_id', $periodeId)
            ->where('guru_id', $guruId)
            ->where('penilai_id', $penilaiId)
            ->where('jenis_penilaian', $jenis)
            ->with('detailPenilaian.kpi')
            ->first();
    }

    public function countByPenilaiAndJenis(int $periodeId, int $penilaiId, string $jenis, string $status = null): int
    {
        $query = $this->model
            ->where('periode_id', $periodeId)
            ->where('penilai_id', $penilaiId)
            ->where('jenis_penilaian', $jenis);

        if ($status) {
            $query->where('status', $status);
        }

        return $query->count();
    }
}
