<?php

namespace App\Services;

use App\Repositories\Contracts\HasilPenilaianRepositoryInterface;
use App\Repositories\Contracts\PenilaianRepositoryInterface;
use Illuminate\Support\Facades\DB;

class HasilPenilaianService
{
    public function __construct(
        private HasilPenilaianRepositoryInterface $hasilPenilaianRepository,
        private PenilaianRepositoryInterface $penilaianRepository,
        private PenilaianService $penilaianService
    ) {
    }

    public function findHasilPenilaian(int $id)
    {
        return $this->hasilPenilaianRepository->find($id);
    }

    public function getHasilByGuruAndPeriode(int $guruId, int $periodeId)
    {
        return $this->hasilPenilaianRepository->findByGuruAndPeriode($guruId, $periodeId);
    }

    public function calculateNilaiAkhir(int $periodeId, int $guruId): ?array
    {
        // Get penilaian diri
        $penilaianDiri = $this->penilaianRepository->findByGuruAndJenis($periodeId, $guruId, 'diri');

        // Get penilaian atasan
        $penilaianAtasan = $this->penilaianRepository->findByGuruAndJenis($periodeId, $guruId, 'atasan');

        // Get all penilaian sejawat
        $penilaianSejawat = $this->penilaianRepository->findAllByGuruAndJenis($periodeId, $guruId, 'sejawat');

        // Validate all penilaian are submitted
        if (!$penilaianDiri || $penilaianDiri->status !== 'submitted') {
            return null;
        }
        if (!$penilaianAtasan || $penilaianAtasan->status !== 'submitted') {
            return null;
        }
        if ($penilaianSejawat->where('status', 'submitted')->count() < 5) {
            return null; // Minimum 5 peer reviews required
        }

        // Calculate weighted averages
        $nilaiDiri = $this->penilaianService->calculateWeightedAverage($penilaianDiri);
        $nilaiAtasan = $this->penilaianService->calculateWeightedAverage($penilaianAtasan);
        $nilaiSejawat = $this->penilaianService->calculateAveragePeerReviews($penilaianSejawat);

        return [
            'nilai_diri' => $nilaiDiri,
            'nilai_atasan' => $nilaiAtasan,
            'nilai_sejawat' => $nilaiSejawat,
        ];
    }

    public function generateHasilPenilaian(int $periodeId, int $guruId): mixed
    {
        DB::beginTransaction();
        try {
            $nilaiData = $this->calculateNilaiAkhir($periodeId, $guruId);

            if (!$nilaiData) {
                throw new \Exception('Tidak dapat menghitung nilai akhir. Pastikan semua jenis penilaian sudah di-submit dan minimal 5 peer review tersedia');
            }

            // Create or update hasil_penilaian
            $hasil = $this->hasilPenilaianRepository->updateOrCreate(
                ['periode_id' => $periodeId, 'guru_id' => $guruId],
                [
                    'nilai_diri' => $nilaiData['nilai_diri'],
                    'nilai_atasan' => $nilaiData['nilai_atasan'],
                    'nilai_sejawat' => $nilaiData['nilai_sejawat'],
                    // nilai_akhir computed automatically by database
                    'status' => 'pending'
                ]
            );

            DB::commit();
            return $hasil;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function approveHasilPenilaian(int $hasilId): mixed
    {
        return $this->hasilPenilaianRepository->update($hasilId, ['status' => 'approved']);
    }

    public function rejectHasilPenilaian(int $hasilId): mixed
    {
        return $this->hasilPenilaianRepository->update($hasilId, ['status' => 'pending']);
    }

    public function getHasilPenilaianForGuru(int $guruId, int $periodeId)
    {
        $hasil = $this->hasilPenilaianRepository->findByGuruAndPeriode($guruId, $periodeId);

        if (!$hasil || $hasil->status !== 'approved') {
            return null;
        }

        // Get penilaian diri (own assessment)
        $penilaianDiri = $this->penilaianRepository->findByGuruAndJenis($periodeId, $guruId, 'diri');

        // Get penilaian atasan (supervisor assessment)
        $penilaianAtasan = $this->penilaianRepository->findByGuruAndJenis($periodeId, $guruId, 'atasan');

        // DO NOT expose individual peer reviews
        // Only show aggregated nilai_sejawat
        $peerReviewCount = $this->penilaianRepository->countByGuruAndJenis($periodeId, $guruId, 'sejawat');

        return [
            'hasil' => $hasil,
            'penilaian_diri' => $penilaianDiri,
            'penilaian_atasan' => $penilaianAtasan,
            'peer_review_count' => $peerReviewCount,
            // Individual peer reviews are HIDDEN for anonymity
        ];
    }
}
