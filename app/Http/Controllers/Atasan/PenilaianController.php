<?php

namespace App\Http\Controllers\Atasan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penilaian\StorePenilaianRequest;
use App\Services\PenilaianService;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\KpiRepositoryInterface;
use App\Repositories\Contracts\PeriodeRepositoryInterface;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function __construct(
        private PenilaianService $penilaianService,
        private UserRepositoryInterface $userRepository,
        private KpiRepositoryInterface $kpiRepository,
        private PeriodeRepositoryInterface $periodeRepository
    ) {
    }

    public function index(Request $request)
    {
        $sekolahId = auth()->user()->sekolah_id;
        $activePeriode = $this->periodeRepository->findActiveBySekolah($sekolahId);

        if (!$activePeriode) {
            return redirect()
                ->route('atasan.dashboard')
                ->with('error', 'Tidak ada periode penilaian aktif');
        }

        $search = $request->get('search');

        // Get all guru in the sekolah
        $guru = $this->userRepository->searchByNameOrNip($search ?? '', $sekolahId, 10);

        // Get penilaian status for each guru
        foreach ($guru as $g) {
            $penilaian = $this->penilaianService->getPenilaianByGuruAndJenis(
                $activePeriode->id,
                $g->id,
                'atasan'
            );
            $g->penilaian_status = $penilaian ? $penilaian->status : null;
            $g->penilaian_id = $penilaian ? $penilaian->id : null;
        }

        return view('atasan.penilaian.index', [
            'title' => 'Penilaian Guru',
            'guru' => $guru,
            'activePeriode' => $activePeriode,
            'search' => $search,
        ]);
    }

    public function create($guruId)
    {
        $sekolahId = auth()->user()->sekolah_id;
        $activePeriode = $this->periodeRepository->findActiveBySekolah($sekolahId);

        if (!$activePeriode) {
            return redirect()
                ->route('atasan.dashboard')
                ->with('error', 'Tidak ada periode penilaian aktif');
        }

        $guru = $this->userRepository->find($guruId);

        // Ensure guru belongs to same sekolah
        if ($guru->sekolah_id !== $sekolahId) {
            abort(403, 'Anda tidak memiliki akses untuk menilai guru ini');
        }

        // Get KPIs for the sekolah
        $kpis = $this->kpiRepository->findBySekolah($sekolahId);

        // Check if penilaian already exists
        $existingPenilaian = $this->penilaianService->getPenilaianByGuruAndJenis(
            $activePeriode->id,
            $guruId,
            'atasan'
        );

        // If already submitted, redirect to show
        if ($existingPenilaian && $existingPenilaian->status === 'submitted') {
            return redirect()
                ->route('atasan.penilaian.show', $existingPenilaian->id)
                ->with('info', 'Penilaian sudah di-submit dan tidak dapat diubah');
        }

        return view('atasan.penilaian.create', [
            'title' => 'Penilaian Guru - ' . $guru->name,
            'guru' => $guru,
            'kpis' => $kpis,
            'activePeriode' => $activePeriode,
            'existingPenilaian' => $existingPenilaian,
        ]);
    }

    public function store(StorePenilaianRequest $request, $guruId)
    {
        $sekolahId = auth()->user()->sekolah_id;
        $activePeriode = $this->periodeRepository->findActiveBySekolah($sekolahId);

        if (!$activePeriode) {
            return redirect()
                ->route('atasan.dashboard')
                ->with('error', 'Tidak ada periode penilaian aktif');
        }

        $guru = $this->userRepository->find($guruId);

        // Ensure guru belongs to same sekolah
        if ($guru->sekolah_id !== $sekolahId) {
            abort(403, 'Anda tidak memiliki akses untuk menilai guru ini');
        }

        $data = $request->validated();
        $data['periode_id'] = $activePeriode->id;
        $data['guru_id'] = $guruId;
        $data['penilai_id'] = auth()->user()->id;
        $data['jenis_penilaian'] = 'atasan';

        try {
            $isDraft = $request->input('action') === 'draft';

            if ($isDraft) {
                // Save as draft
                $penilaian = $this->penilaianService->savePenilaianDraft($data);

                return redirect()
                    ->route('atasan.penilaian.index')
                    ->with('success', 'Penilaian berhasil disimpan sebagai draft');
            } else {
                // Save as draft first
                $penilaian = $this->penilaianService->savePenilaianDraft($data);

                // Then submit
                $this->penilaianService->submitPenilaian($penilaian->id);

                return redirect()
                    ->route('atasan.penilaian.index')
                    ->with('success', 'Penilaian berhasil di-submit');
            }
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        $penilaian = $this->penilaianService->findPenilaian($id);

        // Ensure penilaian belongs to same sekolah
        if ($penilaian->guru->sekolah_id !== auth()->user()->sekolah_id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat penilaian ini');
        }

        // Ensure this is atasan penilaian
        if ($penilaian->jenis_penilaian !== 'atasan') {
            abort(403, 'Anda tidak memiliki akses untuk melihat penilaian ini');
        }

        // Calculate weighted average
        $weightedAverage = $this->penilaianService->calculateWeightedAverage($penilaian);

        return view('atasan.penilaian.show', [
            'title' => 'Detail Penilaian - ' . $penilaian->guru->name,
            'penilaian' => $penilaian,
            'weightedAverage' => $weightedAverage,
        ]);
    }
}
