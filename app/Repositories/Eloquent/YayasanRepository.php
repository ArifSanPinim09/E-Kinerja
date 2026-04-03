<?php

namespace App\Repositories\Eloquent;

use App\Models\Yayasan;
use App\Repositories\Contracts\YayasanRepositoryInterface;

class YayasanRepository implements YayasanRepositoryInterface
{
    public function __construct(private Yayasan $model)
    {
    }

    public function all()
    {
        return $this->model->all();
    }

    public function find(int $id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $yayasan = $this->find($id);
        $yayasan->update($data);
        return $yayasan;
    }

    public function delete(int $id)
    {
        $yayasan = $this->find($id);
        return $yayasan->delete();
    }

    public function paginate(int $perPage = 10)
    {
        return $this->model->paginate($perPage);
    }

    public function search(string $search, int $perPage = 10)
    {
        return $this->model
            ->where('nama', 'like', "%{$search}%")
            ->paginate($perPage);
    }
}
