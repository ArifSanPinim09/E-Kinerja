<?php

namespace App\Services;

use App\Repositories\Contracts\YayasanRepositoryInterface;
use Illuminate\Support\Facades\DB;

class YayasanService
{
    public function __construct(
        private YayasanRepositoryInterface $yayasanRepository
    ) {
    }

    public function getAllYayasan()
    {
        return $this->yayasanRepository->all();
    }

    public function getYayasanById(int $id)
    {
        return $this->yayasanRepository->find($id);
    }

    public function getPaginatedYayasan(?string $search = null, int $perPage = 10)
    {
        if ($search) {
            return $this->yayasanRepository->search($search, $perPage);
        }
        return $this->yayasanRepository->paginate($perPage);
    }

    public function findYayasan(int $id)
    {
        return $this->yayasanRepository->find($id);
    }

    public function createYayasan(array $data)
    {
        return $this->yayasanRepository->create($data);
    }

    public function updateYayasan(int $id, array $data)
    {
        return $this->yayasanRepository->update($id, $data);
    }

    public function deleteYayasan(int $id): bool
    {
        $yayasan = $this->yayasanRepository->find($id);

        // Check if yayasan has associated sekolah
        if ($yayasan->sekolah()->exists()) {
            throw new \Exception('Tidak dapat menghapus yayasan yang memiliki sekolah terkait');
        }

        return $this->yayasanRepository->delete($id);
    }
}
