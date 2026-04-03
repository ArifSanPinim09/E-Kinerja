<?php

namespace App\Services;

use App\Repositories\Contracts\HasilPenilaianRepositoryInterface;
use App\Repositories\Contracts\SekolahRepositoryInterface;
use App\Repositories\Contracts\PeriodeRepositoryInterface;

class LaporanService
{
    public function __construct(
        private HasilPenilaianRepositoryInterface $hasilPenilaianRepository,
        private SekolahRepositoryInterface $sekolahRepository,
        private PeriodeRepositoryInterface $periodeRepository
    ) {
    }

    public function generateLaporanGlobal(?int $yayasanId = null, ?int $sekolahId = null, ?int $periodeId = null, bool $paginate = true)
    {
        // Build query with filters
        $query = \App\Models\HasilPenilaian::with(['periode', 'guru.sekolah.yayasan']);

        // Apply periode filter
        if ($periodeId) {
            $query->where('periode_id', $periodeId);
        }

        // Apply sekolah filter
        if ($sekolahId) {
            $query->whereHas('guru', function($q) use ($sekolahId) {
                $q->where('sekolah_id', $sekolahId);
            });
        }

        // Apply yayasan filter
        if ($yayasanId) {
            $query->whereHas('guru.sekolah', function($q) use ($yayasanId) {
                $q->where('yayasan_id', $yayasanId);
            });
        }

        // Get results ordered by nilai_akhir
        $query->orderBy('nilai_akhir', 'desc');

        // Paginate or get all
        if ($paginate) {
            $hasilPenilaian = $query->paginate(10)->withQueryString();
            // For statistics, we need all data
            $allHasil = \App\Models\HasilPenilaian::with(['periode', 'guru.sekolah.yayasan']);
            if ($periodeId) $allHasil->where('periode_id', $periodeId);
            if ($sekolahId) $allHasil->whereHas('guru', function($q) use ($sekolahId) { $q->where('sekolah_id', $sekolahId); });
            if ($yayasanId) $allHasil->whereHas('guru.sekolah', function($q) use ($yayasanId) { $q->where('yayasan_id', $yayasanId); });
            $statistics = $this->calculateStatistics($allHasil->get());
        } else {
            $hasilPenilaian = $query->get();
            $statistics = $this->calculateStatistics($hasilPenilaian);
        }

        return [
            'hasil_penilaian' => $hasilPenilaian,
            'statistics' => $statistics,
        ];
    }

    public function generateLaporanSekolah(int $sekolahId, ?int $periodeId = null)
    {
        $sekolah = $this->sekolahRepository->find($sekolahId);

        // Build query with filters
        $query = \App\Models\HasilPenilaian::with(['periode', 'guru.sekolah'])
            ->whereHas('guru', function($q) use ($sekolahId) {
                $q->where('sekolah_id', $sekolahId);
            });

        // Apply periode filter if provided
        if ($periodeId) {
            $query->where('periode_id', $periodeId);
        }

        // Get results ordered by nilai_akhir
        $hasilPenilaian = $query->orderBy('nilai_akhir', 'desc')->get();

        // Calculate statistics
        $statistics = $this->calculateStatistics($hasilPenilaian);

        return [
            'sekolah' => $sekolah,
            'hasil_penilaian' => $hasilPenilaian,
            'statistics' => $statistics,
        ];
    }

    public function generateLaporanAtasan(int $sekolahId, ?int $periodeId = null)
    {
        $sekolah = $this->sekolahRepository->find($sekolahId);

        // Build query with filters
        $query = \App\Models\HasilPenilaian::with(['periode', 'guru.sekolah'])
            ->whereHas('guru', function($q) use ($sekolahId) {
                $q->where('sekolah_id', $sekolahId);
            });

        // Apply periode filter if provided
        if ($periodeId) {
            $query->where('periode_id', $periodeId);
        }

        // Get results ordered by nilai_akhir
        $hasilPenilaian = $query->orderBy('nilai_akhir', 'desc')->get();

        // If no hasil_penilaian exists, try to get data from penilaian atasan
        if ($hasilPenilaian->isEmpty() && $periodeId) {
            $hasilPenilaian = $this->getDataFromPenilaianAtasan($sekolahId, $periodeId);
        }

        // Calculate statistics
        $statistics = $this->calculateStatistics($hasilPenilaian);

        return [
            'sekolah' => $sekolah,
            'hasil_penilaian' => $hasilPenilaian,
            'statistics' => $statistics,
        ];
    }

    private function getDataFromPenilaianAtasan(int $sekolahId, int $periodeId)
    {
        // Get all submitted penilaian atasan for this sekolah and periode
        $penilaianAtasan = \App\Models\Penilaian::with(['guru', 'periode', 'detailPenilaian.kpi'])
            ->where('periode_id', $periodeId)
            ->where('jenis_penilaian', 'atasan')
            ->where('status', 'submitted')
            ->whereHas('guru', function($q) use ($sekolahId) {
                $q->where('sekolah_id', $sekolahId);
            })
            ->get();

        // Transform penilaian data to look like hasil_penilaian
        $transformedData = collect();

        foreach ($penilaianAtasan as $penilaian) {
            // Calculate weighted average for this penilaian
            $totalNilai = 0;
            $totalBobot = 0;

            foreach ($penilaian->detailPenilaian as $detail) {
                $totalNilai += $detail->nilai * $detail->kpi->bobot;
                $totalBobot += $detail->kpi->bobot;
            }

            $nilaiAtasan = $totalBobot > 0 ? round($totalNilai / $totalBobot, 2) : 0;

            // Create a pseudo hasil_penilaian object
            $pseudo = new \stdClass();
            $pseudo->id = $penilaian->id;
            $pseudo->periode_id = $penilaian->periode_id;
            $pseudo->guru_id = $penilaian->guru_id;
            $pseudo->nilai_diri = 0;
            $pseudo->nilai_atasan = $nilaiAtasan;
            $pseudo->nilai_sejawat = 0;
            $pseudo->nilai_akhir = $nilaiAtasan; // Use atasan nilai as temporary nilai_akhir
            $pseudo->status = 'pending';
            $pseudo->guru = $penilaian->guru;
            $pseudo->periode = $penilaian->periode;

            $transformedData->push($pseudo);
        }

        // Sort by nilai_akhir descending
        return $transformedData->sortByDesc('nilai_akhir')->values();
    }

    public function calculateStatistics($hasilPenilaian)
    {
        if ($hasilPenilaian->isEmpty()) {
            return [
                'total_guru' => 0,
                'average_nilai_akhir' => 0,
                'average_nilai_diri' => 0,
                'average_nilai_atasan' => 0,
                'average_nilai_sejawat' => 0,
                'top_performers' => collect(),
                'need_improvement' => collect(),
                'distribution' => [
                    'sangat_baik' => 0,
                    'baik' => 0,
                    'cukup' => 0,
                    'kurang' => 0,
                ],
            ];
        }

        $totalGuru = $hasilPenilaian->count();
        $avgNilaiAkhir = round($hasilPenilaian->avg('nilai_akhir'), 2);
        $avgNilaiDiri = round($hasilPenilaian->avg('nilai_diri'), 2);
        $avgNilaiAtasan = round($hasilPenilaian->avg('nilai_atasan'), 2);
        $avgNilaiSejawat = round($hasilPenilaian->avg('nilai_sejawat'), 2);

        // Top performers (top 5)
        $topPerformers = $hasilPenilaian->take(5);

        // Need improvement (nilai < 60)
        $needImprovement = $hasilPenilaian->filter(function($hasil) {
            return $hasil->nilai_akhir < 60;
        });

        // Distribution
        $distribution = [
            'sangat_baik' => $hasilPenilaian->filter(fn($h) => $h->nilai_akhir >= 90)->count(),
            'baik' => $hasilPenilaian->filter(fn($h) => $h->nilai_akhir >= 75 && $h->nilai_akhir < 90)->count(),
            'cukup' => $hasilPenilaian->filter(fn($h) => $h->nilai_akhir >= 60 && $h->nilai_akhir < 75)->count(),
            'kurang' => $hasilPenilaian->filter(fn($h) => $h->nilai_akhir < 60)->count(),
        ];

        return [
            'total_guru' => $totalGuru,
            'average_nilai_akhir' => $avgNilaiAkhir,
            'average_nilai_diri' => $avgNilaiDiri,
            'average_nilai_atasan' => $avgNilaiAtasan,
            'average_nilai_sejawat' => $avgNilaiSejawat,
            'top_performers' => $topPerformers,
            'need_improvement' => $needImprovement,
            'distribution' => $distribution,
        ];
    }

    public function exportToPdf($data)
    {
        // This will be implemented when PDF export is needed
        // Will use DomPDF library
        return null;
    }

    public function exportToExcel($data)
    {
        // This will be implemented when Excel export is needed
        // Will use Laravel Excel library
        return null;
    }
}
