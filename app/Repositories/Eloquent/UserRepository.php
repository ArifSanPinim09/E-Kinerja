<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function __construct(private User $model)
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
        $user = $this->model->findOrFail($id);
        $user->update($data);
        return $user;
    }

    public function delete(int $id)
    {
        $user = $this->model->findOrFail($id);
        return $user->delete();
    }

    public function paginate(int $perPage = 10)
    {
        return $this->model->with('sekolah')->paginate($perPage);
    }

    public function findByEmail(string $email)
    {
        return $this->model->where('email', $email)->first();
    }

    public function getGuruBySekolah(int $sekolahId, int $perPage = 10)
    {
        return $this->model
            ->where('sekolah_id', $sekolahId)
            ->where('role', 'guru')
            ->with('sekolah')
            ->paginate($perPage);
    }

    public function searchByNameOrNip(string $search, int $sekolahId, int $perPage = 10)
    {
        return $this->model
            ->where('sekolah_id', $sekolahId)
            ->where('role', 'guru')
            ->where(function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('nip', 'like', "%{$search}%");
            })
            ->with('sekolah')
            ->paginate($perPage);
    }

    public function getPaginatedWithFilters(?string $role = null, ?int $sekolahId = null, ?string $search = null, int $perPage = 10)
    {
        $query = $this->model->with('sekolah');

        if ($role) {
            $query->where('role', $role);
        }

        if ($sekolahId) {
            $query->where('sekolah_id', $sekolahId);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }
}
