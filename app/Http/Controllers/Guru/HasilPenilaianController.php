<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Services\HasilPenilaianService;
use App\Services\PenilaianService;
use App\Repositories\Contracts\PeriodeRepositoryInterface;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class HasilPenilaianController extends Controller
{
    public function __construct(
        private HasilPenilaianService $hasilPenilaianService,
        private PenilaianService $penilaianService,
        private PeriodeRepositoryInterface $periodeRepository
    ) {
    }

    public function index()
    {
        $guruId = auth()->user()->id;
        $sekolahId = auth()->user()->sekolah_id;

        // Get active periode
        $activePeriode = $this->periodeRepository->findActiveBySekolah($sekolahId);

        if (!$activePeriode) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Tidak ada periode penilaian aktif');
        }

        // Get hasil penilaian
        $hasilData = $this->hasilPenilaianService->getHasilPenilaianForGuru($guruId, $activePeriode->id);

        if (!$hasilData) {
            return view('guru.hasil-penilaian.index', [
                'title' => 'Hasil Penilaian',
                'activePeriode' => $activePeriode,
                'hasilPenilaian' => null,
            ]);
        }

        // Get previous periode for comparison
        $previousPeriode = $this->periodeRepository->all()
            ->where('sekolah_id', $sekolahId)
            ->where('status', 'nonaktif')
            ->sortByDesc('tanggal_selesai')
            ->first();

        $previousHasil = null;
        if ($previousPeriode) {
            $previousHasil = $this->hasilPenilaianService->getHasilByGuruAndPeriode($guruId, $previousPeriode->id);
            if ($previousHasil && $previousHasil->status !== 'approved') {
                $previousHasil = null;
            }
        }

        // Determine performance category
        $nilaiAkhir = $hasilData['hasil']->nilai_akhir;
        $category = '';
        if ($nilaiAkhir >= 90) {
            $category = 'Sangat Baik';
        } elseif ($nilaiAkhir >= 75) {
            $category = 'Baik';
        } elseif ($nilaiAkhir >= 60) {
            $category = 'Cukup';
        } else {
            $category = 'Kurang';
        }

        return view('guru.hasil-penilaian.index', [
            'title' => 'Hasil Penilaian',
            'activePeriode' => $activePeriode,
            'hasilPenilaian' => $hasilData['hasil'],
            'penilaianDiri' => $hasilData['penilaian_diri'],
            'penilaianAtasan' => $hasilData['penilaian_atasan'],
            'peerReviewCount' => $hasilData['peer_review_count'],
            'category' => $category,
            'previousHasil' => $previousHasil,
        ]);
    }

    public function exportPdf()
    {
        $guruId = auth()->user()->id;
        $sekolahId = auth()->user()->sekolah_id;
        $guru = auth()->user();

        // Get active periode
        $activePeriode = $this->periodeRepository->findActiveBySekolah($sekolahId);

        if (!$activePeriode) {
            return redirect()
                ->route('guru.dashboard')
                ->with('error', 'Tidak ada periode penilaian aktif');
        }

        // Get hasil penilaian
        $hasilData = $this->hasilPenilaianService->getHasilPenilaianForGuru($guruId, $activePeriode->id);

        if (!$hasilData) {
            return redirect()
                ->route('guru.hasil-penilaian.index')
                ->with('error', 'Hasil penilaian belum tersedia');
        }

        // Determine performance category
        $nilaiAkhir = $hasilData['hasil']->nilai_akhir;
        $category = '';
        if ($nilaiAkhir >= 90) {
            $category = 'Sangat Baik';
        } elseif ($nilaiAkhir >= 75) {
            $category = 'Baik';
        } elseif ($nilaiAkhir >= 60) {
            $category = 'Cukup';
        } else {
            $category = 'Kurang';
        }

        $pdf = Pdf::loadView('guru.hasil-penilaian.pdf', [
            'guru' => $guru,
            'activePeriode' => $activePeriode,
            'hasilPenilaian' => $hasilData['hasil'],
            'penilaianDiri' => $hasilData['penilaian_diri'],
            'penilaianAtasan' => $hasilData['penilaian_atasan'],
            'peerReviewCount' => $hasilData['peer_review_count'],
            'category' => $category,
        ]);

        // Clean filename - remove invalid characters
        $cleanName = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $guru->name);
        $cleanPeriode = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $activePeriode->nama_periode);

        $filename = 'Hasil_Penilaian_' . $cleanName . '_' . $cleanPeriode . '_' . now()->format('YmdHis') . '.pdf';

        return $pdf->download($filename);
    }
}
