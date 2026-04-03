<?php

namespace App\Services;

use App\Repositories\Contracts\SekolahRepositoryInterface;
use Illuminate\Support\Facades\DB;

class SekolahService
{
    public function __construct(
        private SekolahRepositoryInterface $sekolahRepository
    ) {
    }

    public function getAllSekolah()
    {
        return $this->sekolahRepository->all();
    }

    public function getSekolahById(int $id)
    {
        return $this->sekolahRepository->find($id);
    }

    public function getPaginatedSekolah(?int $yayasanId = null, int $perPage = 10)
    {
        if ($yayasanId) {
            return $this->sekolahRepository->findByYayasan($yayasanId, $perPage);
        }
        return $this->sekolahRepository->paginate($perPage);
    }

    public function findSekolah(int $id)
    {
        return $this->sekolahRepository->find($id);
    }

    public function createSekolah(array $data)
    {
        return $this->sekolahRepository->create($data);
    }

    public function updateSekolah(int $id, array $data)
    {
        return $this->sekolahRepository->update($id, $data);
    }

    public function deleteSekolah(int $id): bool
    {
        $sekolah = $this->sekolahRepository->find($id);

        // Check if sekolah has associated users or data
        if ($sekolah->users()->exists()) {
            throw new \Exception('Tidak dapat menghapus sekolah yang memiliki user terkait');
        }

        if ($sekolah->kpi()->exists()) {
            throw new \Exception('Tidak dapat menghapus sekolah yang memiliki KPI terkait');
        }

        if ($sekolah->periodePenilaian()->exists()) {
            throw new \Exception('Tidak dapat menghapus sekolah yang memiliki periode penilaian terkait');
        }

        return $this->sekolahRepository->delete($id);
    }

    public function getSekolahByYayasan(int $yayasanId, int $perPage = 10)
    {
        return $this->sekolahRepository->findByYayasan($yayasanId, $perPage);
    }
}
