<?php

namespace App\Http\Controllers\AdminSekolah;

use App\Http\Controllers\Controller;
use App\Services\LaporanService;
use App\Services\PeriodeService;
use App\Exports\LaporanSekolahExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function __construct(
        private LaporanService $laporanService,
        private PeriodeService $periodeService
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
        $previousPeriode = null;
        $previousLaporan = null;

        if ($selectedPeriodeId) {
            $selectedPeriode = $allPeriode->firstWhere('id', $selectedPeriodeId);

            // Generate laporan for selected periode
            $laporan = $this->laporanService->generateLaporanSekolah($sekolahId, $selectedPeriodeId);

            // Get previous periode for comparison
            $previousPeriode = $allPeriode
                ->where('id', '<', $selectedPeriodeId)
                ->sortByDesc('id')
                ->first();

            if ($previousPeriode) {
                $previousLaporan = $this->laporanService->generateLaporanSekolah($sekolahId, $previousPeriode->id);
            }
        }

        return view('admin-sekolah.laporan.index', [
            'title' => 'Laporan Kinerja Guru',
            'allPeriode' => $allPeriode,
            'selectedPeriode' => $selectedPeriode,
            'selectedPeriodeId' => $selectedPeriodeId,
            'laporan' => $laporan,
            'previousPeriode' => $previousPeriode,
            'previousLaporan' => $previousLaporan,
        ]);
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

        $laporan = $this->laporanService->generateLaporanSekolah($sekolahId, $periodeId);
        $comparisonData = $this->getComparisonData($periodeId, $sekolahId);

        // Get periode
        $periode = $this->periodeService->getPeriodeById($periodeId);
        $sekolah = $laporan['sekolah'];
        $hasilPenilaian = $laporan['hasil_penilaian'];

        // Generate PDF using DomPDF
        $pdf = Pdf::loadView('admin-sekolah.laporan.pdf', [
            'sekolah' => $sekolah,
            'periode' => $periode,
            'hasilPenilaian' => $hasilPenilaian,
            'comparisonData' => $comparisonData,
            'statistics' => $laporan['statistics'],
        ]);

        $filename = 'laporan-kinerja-' . str_replace(' ', '-', $sekolah->nama) . '-' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    private function getComparisonData(int $periodeId, int $sekolahId)
    {
        $data = [];

        // Get all hasil penilaian for this periode
        $hasilPenilaian = $this->laporanService->generateLaporanSekolah($sekolahId, $periodeId);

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

    public function exportExcel(Request $request)
    {
        $sekolahId = auth()->user()->sekolah_id;
        $periodeId = $request->get('periode_id');

        if (!$periodeId) {
            return redirect()
                ->back()
                ->with('error', 'Periode harus dipilih untuk export Excel');
        }

        $laporan = $this->laporanService->generateLaporanSekolah($sekolahId, $periodeId);
        $periode = $this->periodeService->getPeriodeById($periodeId);
        $sekolah = $laporan['sekolah'];
        $hasilPenilaian = $laporan['hasil_penilaian'];

        $filename = 'laporan-kinerja-' . str_replace(' ', '-', $sekolah->nama) . '-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(
            new LaporanSekolahExport($hasilPenilaian, $periode, $sekolah),
            $filename
        );
    }
}
