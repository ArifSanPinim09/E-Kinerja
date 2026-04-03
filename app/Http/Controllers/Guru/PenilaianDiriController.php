<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penilaian\StorePenilaianRequest;
use App\Services\PenilaianService;
use App\Repositories\Contracts\KpiRepositoryInterface;
use App\Repositories\Contracts\PeriodeRepositoryInterface;
use Illuminate\Http\Request;

class PenilaianDiriController extends Controller
{
    public function __construct(
        private PenilaianService $penilaianService,
        private KpiRepositoryInterface $kpiRepository,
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

        // Get KPIs for the sekolah
        $kpis = $this->kpiRepository->findBySekolah($sekolahId);

        // Check if penilaian diri already exists
        $existingPenilaian = $this->penilaianService->getPenilaianByGuruAndJenis(
            $activePeriode->id,
            $guruId,
            'diri'
        );

        // If already submitted, show read-only view
        if ($existingPenilaian && $existingPenilaian->status === 'submitted') {
            $weightedAverage = $this->penilaianService->calculateWeightedAverage($existingPenilaian);

            return view('guru.penilaian-diri.show', [
                'title' => 'Penilaian Diri',
                'penilaian' => $existingPenilaian,
                'weightedAverage' => $weightedAverage,
                'activePeriode' => $activePeriode,
            ]);
        }

        // Calculate progress
        $completedKpiCount = 0;
        if ($existingPenilaian) {
            $completedKpiCount = $existingPenilaian->detailPenilaian->count();
        }

        return view('guru.penilaian-diri.index', [
            'title' => 'Penilaian Diri',
            'kpis' => $kpis,
            'activePeriode' => $activePeriode,
            'existingPenilaian' => $existingPenilaian,
            'completedKpiCount' => $completedKpiCount,
            'totalKpiCount' => $kpis->count(),
        ]);
    }

    public function store(StorePenilaianRequest $request)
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

        $data = $request->validated();
        $data['periode_id'] = $activePeriode->id;
        $data['guru_id'] = $guruId;
        $data['penilai_id'] = $guruId; // Self-assessment
        $data['jenis_penilaian'] = 'diri';

        try {
            $isDraft = $request->input('action') === 'draft';

            if ($isDraft) {
                // Save as draft
                $penilaian = $this->penilaianService->savePenilaianDraft($data);

                return redirect()
                    ->route('guru.penilaian-diri.index')
                    ->with('success', 'Penilaian diri berhasil disimpan sebagai draft');
            } else {
                // Save as draft first
                $penilaian = $this->penilaianService->savePenilaianDraft($data);

                // Then submit
                $this->penilaianService->submitPenilaian($penilaian->id);

                return redirect()
                    ->route('guru.dashboard')
                    ->with('success', 'Penilaian diri berhasil di-submit');
            }
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
