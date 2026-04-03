<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Repositories\Contracts\PenilaianRepositoryInterface;
use App\Repositories\Contracts\DetailPenilaianRepositoryInterface;
use App\Repositories\Contracts\KpiRepositoryInterface;
use Illuminate\Support\Facades\DB;

class PenilaianService
{
    public function __construct(
        private PenilaianRepositoryInterface $penilaianRepository,
        private DetailPenilaianRepositoryInterface $detailPenilaianRepository,
        private KpiRepositoryInterface $kpiRepository
    ) {
    }

    public function findPenilaian(int $id)
    {
        return $this->penilaianRepository->find($id);
    }

    public function getPenilaianByGuruAndJenis(int $periodeId, int $guruId, string $jenis)
    {
        return $this->penilaianRepository->findByGuruAndJenis($periodeId, $guruId, $jenis);
    }

    public function getAllPenilaianByGuruAndJenis(int $periodeId, int $guruId, string $jenis)
    {
        return $this->penilaianRepository->findAllByGuruAndJenis($periodeId, $guruId, $jenis);
    }

    public function getPenilaianByGuruPenilaiAndJenis(int $periodeId, int $guruId, int $penilaiId, string $jenis)
    {
        return $this->penilaianRepository->findByGuruPenilaiAndJenis($periodeId, $guruId, $penilaiId, $jenis);
    }

    public function countPenilaianByPenilaiAndJenis(int $periodeId, int $penilaiId, string $jenis, string $status = null): int
    {
        return $this->penilaianRepository->countByPenilaiAndJenis($periodeId, $penilaiId, $jenis, $status);
    }

    public function savePenilaianDraft(array $data): mixed
    {
        DB::beginTransaction();
        try {
            // Check if penilaian already exists
            // For sejawat, we need to check by penilai_id as well since multiple peers can review the same guru
            if ($data['jenis_penilaian'] === 'sejawat') {
                $existingPenilaian = $this->penilaianRepository->findByGuruPenilaiAndJenis(
                    $data['periode_id'],
                    $data['guru_id'],
                    $data['penilai_id'],
                    $data['jenis_penilaian']
                );
            } else {
                $existingPenilaian = $this->penilaianRepository->findByGuruAndJenis(
                    $data['periode_id'],
                    $data['guru_id'],
                    $data['jenis_penilaian']
                );
            }

            if ($existingPenilaian && $existingPenilaian->status === 'submitted') {
                throw new \Exception('Penilaian yang sudah di-submit tidak dapat diubah');
            }

            // Create or update penilaian
            if ($existingPenilaian) {
                $penilaian = $this->penilaianRepository->update($existingPenilaian->id, [
                    'catatan' => $data['catatan'] ?? null,
                    'status' => 'draft',
                ]);
            } else {
                $penilaian = $this->penilaianRepository->create([
                    'periode_id' => $data['periode_id'],
                    'guru_id' => $data['guru_id'],
                    'penilai_id' => $data['penilai_id'],
                    'jenis_penilaian' => $data['jenis_penilaian'],
                    'catatan' => $data['catatan'] ?? null,
                    'status' => 'draft',
                ]);
            }

            // Delete existing detail penilaian
            $this->detailPenilaianRepository->deleteByPenilaian($penilaian->id);

            // Create detail penilaian for each KPI
            foreach ($data['nilai'] as $kpiId => $nilai) {
                $this->detailPenilaianRepository->create([
                    'penilaian_id' => $penilaian->id,
                    'kpi_id' => $kpiId,
                    'nilai' => $nilai,
                ]);
            }

            DB::commit();
            return $penilaian;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function submitPenilaian(int $penilaianId): mixed
    {
        $penilaian = $this->penilaianRepository->find($penilaianId);

        if ($penilaian->status === 'submitted') {
            throw new \Exception('Penilaian sudah di-submit sebelumnya');
        }

        // Validate that all KPI have been assessed
        $sekolahId = $penilaian->periode->sekolah_id;
        $allKpi = $this->kpiRepository->findBySekolah($sekolahId);
        $assessedKpi = $penilaian->detailPenilaian->pluck('kpi_id')->toArray();

        foreach ($allKpi as $kpi) {
            if (!in_array($kpi->id, $assessedKpi)) {
                throw new \Exception("Semua KPI harus dinilai sebelum submit. KPI '{$kpi->nama_kpi}' belum dinilai");
            }
        }

        $updatedPenilaian = $this->penilaianRepository->update($penilaianId, ['status' => 'submitted']);

        // Log activity
        $jenisPenilaian = match ($penilaian->jenis_penilaian) {
            'diri' => 'Penilaian Diri',
            'atasan' => 'Penilaian Atasan',
            'sejawat' => 'Penilaian Sejawat',
            default => 'Penilaian',
        };

        ActivityLog::log(
            action: 'penilaian_submitted',
            description: "{$jenisPenilaian} untuk {$penilaian->guru->name} berhasil disubmit oleh {$penilaian->penilai->name}",
            modelType: get_class($penilaian),
            modelId: $penilaian->id,
            properties: [
                'periode_id' => $penilaian->periode_id,
                'guru_id' => $penilaian->guru_id,
                'penilai_id' => $penilaian->penilai_id,
                'jenis_penilaian' => $penilaian->jenis_penilaian,
                'nilai_rata_rata' => $this->calculateWeightedAverage($penilaian),
            ]
        );

        return $updatedPenilaian;
    }

    public function calculateWeightedAverage($penilaian): float
    {
        $totalNilai = 0;
        $totalBobot = 0;

        foreach ($penilaian->detailPenilaian as $detail) {
            $totalNilai += $detail->nilai * $detail->kpi->bobot;
            $totalBobot += $detail->kpi->bobot;
        }

        return $totalBobot > 0 ? round($totalNilai / $totalBobot, 2) : 0;
    }

    public function calculateAveragePeerReviews($penilaianSejawat): float
    {
        $submittedReviews = $penilaianSejawat->where('status', 'submitted');
        $totalNilai = 0;

        foreach ($submittedReviews as $review) {
            $totalNilai += $this->calculateWeightedAverage($review);
        }

        return $submittedReviews->count() > 0
            ? round($totalNilai / $submittedReviews->count(), 2)
            : 0;
    }

    public function getPenilaianProgress(int $periodeId, int $sekolahId)
    {
        // This method will be used for monitoring
        // Implementation will be added when needed
        return [];
    }
}
