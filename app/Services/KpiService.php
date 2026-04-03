<?php

namespace App\Services;

use App\Repositories\Contracts\KpiRepositoryInterface;

class KpiService
{
    public function __construct(
        private KpiRepositoryInterface $kpiRepository
    ) {
    }

    public function getAllKpi()
    {
        return $this->kpiRepository->all();
    }

    public function findKpi(int $id)
    {
        return $this->kpiRepository->find($id);
    }

    public function getKpiBySekolah(int $sekolahId)
    {
        return $this->kpiRepository->findBySekolah($sekolahId);
    }

    public function createKpi(array $data)
    {
        // Validate bobot limit before creating
        $this->validateBobotLimit($data['sekolah_id'], $data['bobot']);

        return $this->kpiRepository->create($data);
    }

    public function updateKpi(int $id, array $data)
    {
        $kpi = $this->kpiRepository->find($id);

        // Validate bobot limit before updating (exclude current KPI)
        $this->validateBobotLimit($kpi->sekolah_id, $data['bobot'], $id);

        return $this->kpiRepository->update($id, $data);
    }

    public function deleteKpi(int $id): bool
    {
        $kpi = $this->kpiRepository->find($id);

        // Check if KPI is used in any detail_penilaian
        if ($kpi->detailPenilaian()->exists()) {
            throw new \Exception('Tidak dapat menghapus KPI yang sudah digunakan dalam penilaian');
        }

        return $this->kpiRepository->delete($id);
    }

    public function calculateTotalBobot(int $sekolahId): float
    {
        return $this->kpiRepository->calculateTotalBobot($sekolahId);
    }

    public function validateBobotLimit(int $sekolahId, float $newBobot, ?int $excludeKpiId = null): void
    {
        $currentTotal = $this->calculateTotalBobot($sekolahId);

        // If updating, subtract the old bobot
        if ($excludeKpiId) {
            $oldKpi = $this->kpiRepository->find($excludeKpiId);
            $currentTotal -= $oldKpi->bobot;
        }

        $newTotal = $currentTotal + $newBobot;

        if ($newTotal > 100) {
            throw new \Exception("Total bobot KPI tidak boleh melebihi 100%. Total saat ini: {$currentTotal}%, bobot baru: {$newBobot}%, total akan menjadi: {$newTotal}%");
        }
    }

    public function isBobotComplete(int $sekolahId): bool
    {
        return $this->calculateTotalBobot($sekolahId) == 100;
    }

    public function getPaginatedKpiWithFilters(?int $sekolahId = null, ?string $search = null, int $perPage = 10)
    {
        return $this->kpiRepository->getPaginatedWithFilters($sekolahId, $search, $perPage);
    }

    public function getKpiGroupedBySekolah()
    {
        $allKpi = $this->kpiRepository->all();
        return $allKpi->groupBy('sekolah_id');
    }
}
