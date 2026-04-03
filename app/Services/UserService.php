<?php

namespace App\Services;

use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {
    }

    public function getAllUsers()
    {
        return $this->userRepository->all();
    }

    public function getPaginatedUsers(int $perPage = 10)
    {
        return $this->userRepository->paginate($perPage);
    }

    public function findUser(int $id)
    {
        return $this->userRepository->find($id);
    }

    public function createUser(array $data)
    {
        // Hash password before creating user
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->userRepository->create($data);
    }

    public function createGuru(array $data)
    {
        // Automatically set role to guru
        $data['role'] = 'guru';

        // Store plain password for email notification
        $plainPassword = $data['password'];

        // Hash password
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $guru = $this->userRepository->create($data);

        // Send email notification with credentials
        $guru->notify(new \App\Notifications\GuruAccountCreated($plainPassword));

        return $guru;
    }

    public function updateUser(int $id, array $data)
    {
        // Hash password if provided
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            // Remove password from data if not provided
            unset($data['password']);
        }

        return $this->userRepository->update($id, $data);
    }

    public function deleteUser(int $id): bool
    {
        $user = $this->userRepository->find($id);

        // Check if user has existing penilaian data
        if ($user->penilaianAsGuru()->exists() || $user->penilaianAsPenilai()->exists()) {
            throw new \Exception('Tidak dapat menghapus user yang memiliki data penilaian terkait');
        }

        return $this->userRepository->delete($id);
    }

    public function getGuruBySekolah(int $sekolahId, int $perPage = 10)
    {
        return $this->userRepository->getGuruBySekolah($sekolahId, $perPage);
    }

    public function searchByNameOrNip(string $search, int $sekolahId, int $perPage = 10)
    {
        return $this->userRepository->searchByNameOrNip($search, $sekolahId, $perPage);
    }

    public function getGuruBySekolahWithSearch(int $sekolahId, ?string $search = null, int $perPage = 10)
    {
        if ($search) {
            return $this->userRepository->searchByNameOrNip($search, $sekolahId, $perPage);
        }
        return $this->userRepository->getGuruBySekolah($sekolahId, $perPage);
    }

    public function resetPassword(int $id, string $newPassword)
    {
        return $this->userRepository->update($id, [
            'password' => Hash::make($newPassword)
        ]);
    }

    public function getPaginatedUsersWithFilters(?string $role = null, ?int $sekolahId = null, ?string $search = null, int $perPage = 10)
    {
        return $this->userRepository->getPaginatedWithFilters($role, $sekolahId, $search, $perPage);
    }

    public function getUsersByRoleAndSekolah(string $role, int $sekolahId, ?string $search = null, int $perPage = 10)
    {
        return $this->userRepository->getPaginatedWithFilters($role, $sekolahId, $search, $perPage);
    }
}
