<?php

namespace App\Http\Controllers\Atasan;

use App\Http\Controllers\Controller;
use App\Services\LaporanService;
use App\Services\PeriodeService;
use App\Repositories\Contracts\PenilaianRepositoryInterface;
use App\Repositories\Contracts\KpiRepositoryInterface;
use App\Exports\LaporanAtasanExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function __construct(
        private LaporanService $laporanService,
        private PeriodeService $periodeService,
        private PenilaianRepositoryInterface $penilaianRepository,
        private KpiRepositoryInterface $kpiRepository
    ) {
    }

    public function index(Request $request)
    {
        $sekolahId = auth()->user()->sekolah_id;

        // Get all periode for this sekolah
        $allPeriode = $this->periodeService->getPeriodeBySekolah($sekolahId);

        // Get selected periode or active periode
        $selectedPeriodeId = $request->get('periode_id');

        if (!$selectedPeriodeId && $allPeriode->count() > 0) {
            $activePeriode = $allPeriode->where('status', 'aktif')->first();
            $selectedPeriodeId = $activePeriode ? $activePeriode->id : $allPeriode->first()->id;
        }

        $laporan = null;
        $selectedPeriode = null;
        $comparisonData = null;
        $trendData = null;
        $kpiAverages = null;

        if ($selectedPeriodeId) {
            $selectedPeriode = $allPeriode->firstWhere('id', $selectedPeriodeId);

            // Generate laporan for selected periode
            $laporan = $this->laporanService->generateLaporanAtasan($sekolahId, $selectedPeriodeId);

            // Get comparison data between Atasan's assessment and final nilai_akhir
            $comparisonData = $this->getComparisonData($selectedPeriodeId, $sekolahId);

            // Get performance trend across multiple periode
            $trendData = $this->getPerformanceTrend($allPeriode, $sekolahId);

            // Get average nilai per KPI across all guru
            $kpiAverages = $this->getKpiAverages($selectedPeriodeId, $sekolahId);
        }

        return view('atasan.laporan.index', [
            'title' => 'Laporan Kinerja Guru',
            'allPeriode' => $allPeriode,
            'selectedPeriode' => $selectedPeriode,
            'selectedPeriodeId' => $selectedPeriodeId,
            'laporan' => $laporan,
            'comparisonData' => $comparisonData,
            'trendData' => $trendData,
            'kpiAverages' => $kpiAverages,
        ]);
    }

    private function getComparisonData(int $periodeId, int $sekolahId)
    {
        $data = [];

        // Get all hasil penilaian for this periode
        $hasilPenilaian = $this->laporanService->generateLaporanAtasan($sekolahId, $periodeId);

        foreach ($hasilPenilaian['hasil_penilaian'] as $hasil) {
            // Calculate discrepancy between atasan's assessment and final score
            $discrepancy = abs($hasil->nilai_atasan - $hasil->nilai_akhir);

            $data[] = [
                'guru' => $hasil->guru,
                'nilai_atasan' => $hasil->nilai_atasan,
                'nilai_akhir' => $hasil->nilai_akhir,
                'discrepancy' => $discrepancy,
                'is_significant' => $discrepancy > 10, // Significant if difference > 10 points
            ];
        }

        // Sort by discrepancy descending to show significant differences first
        usort($data, function ($a, $b) {
            return $b['discrepancy'] <=> $a['discrepancy'];
        });

        return $data;
    }

    private function getPerformanceTrend($allPeriode, int $sekolahId)
    {
        $trendData = [
            'labels' => [],
            'average_scores' => [],
        ];

        // Get up to last 5 periode
        $recentPeriode = $allPeriode->sortByDesc('id')->take(5)->reverse();

        foreach ($recentPeriode as $periode) {
            $laporan = $this->laporanService->generateLaporanAtasan($sekolahId, $periode->id);

            if ($laporan['statistics']['total_guru'] > 0) {
                $trendData['labels'][] = $periode->nama_periode;
                $trendData['average_scores'][] = $laporan['statistics']['average_nilai_akhir'];
            }
        }

        return $trendData;
    }

    private function getKpiAverages(int $periodeId, int $sekolahId)
    {
        // Get all KPI for this sekolah
        $kpis = $this->kpiRepository->findBySekolah($sekolahId);

        $kpiAverages = [];

        foreach ($kpis as $kpi) {
            // Get all penilaian atasan for this periode
            $penilaianAtasan = $this->penilaianRepository->all()
                ->where('periode_id', $periodeId)
                ->where('jenis_penilaian', 'atasan')
                ->where('guru.sekolah_id', $sekolahId);

            $totalNilai = 0;
            $count = 0;

            foreach ($penilaianAtasan as $penilaian) {
                $detail = $penilaian->detailPenilaian->firstWhere('kpi_id', $kpi->id);
                if ($detail) {
                    $totalNilai += $detail->nilai;
                    $count++;
                }
            }

            $kpiAverages[] = [
                'kpi' => $kpi,
                'average' => $count > 0 ? round($totalNilai / $count, 2) : 0,
            ];
        }

        return $kpiAverages;
    }

    public function exportPdf(Request $request)
    {
        $sekolahId = auth()->user()->sekolah_id;
        $periodeId = $request->get('periode_id');

        if (!$periodeId) {
            return redirect()
                ->back()
                ->with('error', 'Periode harus dipilih untuk export PDF');
        }

        $laporan = $this->laporanService->generateLaporanAtasan($sekolahId, $periodeId);
        $comparisonData = $this->getComparisonData($periodeId, $sekolahId);

        // Get periode
        $periode = $this->periodeService->getPeriodeById($periodeId);
        $sekolah = $laporan['sekolah'];
        $hasilPenilaian = $laporan['hasil_penilaian'];

        // Generate PDF using DomPDF
        $pdf = Pdf::loadView('atasan.laporan.pdf', [
            'sekolah' => $sekolah,
            'periode' => $periode,
            'hasilPenilaian' => $hasilPenilaian,
            'comparisonData' => $comparisonData,
            'statistics' => $laporan['statistics'],
        ]);

        $filename = 'laporan-atasan-' . str_replace(' ', '-', $sekolah->nama) . '-' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    public function exportExcel(Request $request)
    {
        $sekolahId = auth()->user()->sekolah_id;
        $periodeId = $request->get('periode_id');

        if (!$periodeId) {
            return redirect()
                ->back()
                ->with('error', 'Periode harus dipilih untuk export Excel');
        }

        $laporan = $this->laporanService->generateLaporanAtasan($sekolahId, $periodeId);
        $periode = $this->periodeService->getPeriodeById($periodeId);
        $hasilPenilaian = $laporan['hasil_penilaian'];

        $filename = 'laporan-atasan-' . str_replace(' ', '-', $laporan['sekolah']->nama) . '-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(
            new LaporanAtasanExport($hasilPenilaian, $periode),
            $filename
        );
    }
}
