<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\LaporanService;
use App\Services\YayasanService;
use App\Services\SekolahService;
use App\Services\PeriodeService;
use App\Exports\LaporanGlobalExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function __construct(
        private LaporanService $laporanService,
        private YayasanService $yayasanService,
        private SekolahService $sekolahService,
        private PeriodeService $periodeService
    ) {
    }

    public function index(Request $request)
    {
        $yayasanId = $request->get('yayasan_id');
        $sekolahId = $request->get('sekolah_id');
        $periodeId = $request->get('periode_id');

        // Generate laporan with filters
        $laporan = $this->laporanService->generateLaporanGlobal($yayasanId, $sekolahId, $periodeId);

        // Get filter options
        $yayasanList = $this->yayasanService->getAllYayasan();
        $sekolahList = $this->sekolahService->getAllSekolah();
        $periodeList = $this->periodeService->getAllPeriode();

        return view('super-admin.laporan.index', [
            'title' => 'Laporan Global',
            'hasilPenilaian' => $laporan['hasil_penilaian'],
            'statistics' => $laporan['statistics'],
            'yayasanList' => $yayasanList,
            'sekolahList' => $sekolahList,
            'periodeList' => $periodeList,
            'selectedYayasan' => $yayasanId,
            'selectedSekolah' => $sekolahId,
            'selectedPeriode' => $periodeId,
        ]);
    }

    public function exportPdf(Request $request)
    {
        $yayasanId = $request->get('yayasan_id');
        $sekolahId = $request->get('sekolah_id');
        $periodeId = $request->get('periode_id');

        // Generate laporan data without pagination
        $laporan = $this->laporanService->generateLaporanGlobal($yayasanId, $sekolahId, $periodeId, false);

        // Get filter objects
        $yayasan = $yayasanId ? $this->yayasanService->getYayasanById($yayasanId) : null;
        $sekolah = $sekolahId ? $this->sekolahService->getSekolahById($sekolahId) : null;
        $periode = $periodeId ? $this->periodeService->getPeriodeById($periodeId) : null;

        // Prepare data for PDF
        $hasilPerSekolah = $this->prepareHasilPerSekolah($laporan['hasil_penilaian']);

        $statistics = [
            'total_sekolah' => $hasilPerSekolah->count(),
            'total_guru' => $laporan['hasil_penilaian']->count(),
            'average_nilai' => $laporan['statistics']['average_nilai_akhir'],
            'highest_nilai' => $laporan['hasil_penilaian']->max('nilai_akhir') ?? 0,
            'lowest_nilai' => $laporan['hasil_penilaian']->min('nilai_akhir') ?? 0,
        ];

        $pdf = Pdf::loadView('super-admin.laporan.pdf', [
            'yayasan' => $yayasan,
            'sekolah' => $sekolah,
            'periode' => $periode,
            'hasilPerSekolah' => $hasilPerSekolah,
            'topPerformers' => $laporan['statistics']['top_performers'],
            'needsImprovement' => $laporan['statistics']['need_improvement'],
            'statistics' => $statistics,
        ]);

        $filename = 'laporan-global-' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    public function exportExcel(Request $request)
    {
        $yayasanId = $request->get('yayasan_id');
        $sekolahId = $request->get('sekolah_id');
        $periodeId = $request->get('periode_id');

        // Generate laporan data without pagination
        $laporan = $this->laporanService->generateLaporanGlobal($yayasanId, $sekolahId, $periodeId, false);

        // Prepare data for Excel
        $hasilPerSekolah = $this->prepareHasilPerSekolah($laporan['hasil_penilaian']);

        $statistics = [
            'total_sekolah' => $hasilPerSekolah->count(),
            'total_guru' => $laporan['hasil_penilaian']->count(),
            'average_nilai' => $laporan['statistics']['average_nilai_akhir'],
        ];

        $filename = 'laporan-global-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(
            new LaporanGlobalExport(
                $hasilPerSekolah,
                $laporan['statistics']['top_performers'],
                $laporan['statistics']['need_improvement'],
                $statistics
            ),
            $filename
        );
    }

    private function prepareHasilPerSekolah($hasilPenilaian)
    {
        return $hasilPenilaian->groupBy('guru.sekolah_id')->map(function ($group) {
            $sekolah = $group->first()->guru->sekolah;
            return [
                'sekolah_nama' => $sekolah->nama,
                'total_guru' => $group->count(),
                'average_nilai' => round($group->avg('nilai_akhir'), 2),
                'sangat_baik' => $group->filter(fn($h) => $h->nilai_akhir >= 90)->count(),
                'baik' => $group->filter(fn($h) => $h->nilai_akhir >= 75 && $h->nilai_akhir < 90)->count(),
                'cukup' => $group->filter(fn($h) => $h->nilai_akhir >= 60 && $h->nilai_akhir < 75)->count(),
                'perlu_pembinaan' => $group->filter(fn($h) => $h->nilai_akhir < 60)->count(),
            ];
        })->values();
    }
}
