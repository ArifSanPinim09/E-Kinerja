<?php

namespace App\Repositories\Eloquent;

use App\Models\Sekolah;
use App\Repositories\Contracts\SekolahRepositoryInterface;

class SekolahRepository implements SekolahRepositoryInterface
{
    public function __construct(private Sekolah $model)
    {
    }

    public function all()
    {
        return $this->model->with('yayasan')->get();
    }

    public function find(int $id)
    {
        return $this->model->with('yayasan')->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $sekolah = $this->model->findOrFail($id);
        $sekolah->update($data);
        return $sekolah;
    }

    public function delete(int $id)
    {
        $sekolah = $this->model->findOrFail($id);
        return $sekolah->delete();
    }

    public function paginate(int $perPage = 10)
    {
        return $this->model->with('yayasan')->paginate($perPage);
    }

    public function findByYayasan(int $yayasanId, int $perPage = 10)
    {
        return $this->model
            ->with('yayasan')
            ->where('yayasan_id', $yayasanId)
            ->paginate($perPage);
    }
}
