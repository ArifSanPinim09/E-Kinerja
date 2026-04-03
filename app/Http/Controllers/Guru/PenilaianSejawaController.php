<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penilaian\StorePenilaianRequest;
use App\Services\PenilaianService;
use App\Repositories\Contracts\KpiRepositoryInterface;
use App\Repositories\Contracts\PeriodeRepositoryInterface;
use App\Repositories\Contracts\PeerAssignmentRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Http\Request;

class PenilaianSejawaController extends Controller
{
    public function __construct(
        private PenilaianService $penilaianService,
        private KpiRepositoryInterface $kpiRepository,
        private PeriodeRepositoryInterface $periodeRepository,
        private PeerAssignmentRepositoryInterface $peerAssignmentRepository,
        private UserRepositoryInterface $userRepository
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

        // Get assigned peers for this guru
        $assignedPeers = $this->peerAssignmentRepository->findPeersByGuruAndPeriode($guruId, $activePeriode->id);

        if ($assignedPeers->count() === 0) {
            return view('guru.penilaian-sejawat.index', [
                'title' => 'Penilaian Sejawat',
                'activePeriode' => $activePeriode,
                'assignedPeers' => collect(),
                'completedCount' => 0,
                'totalCount' => 0,
            ]);
        }

        // Get penilaian status for each peer
        $peersWithStatus = [];
        $completedCount = 0;

        foreach ($assignedPeers as $assignment) {
            $peer = $assignment->peer;
            $penilaian = $this->penilaianService->getPenilaianByGuruPenilaiAndJenis(
                $activePeriode->id,
                $peer->id,
                $guruId,
                'sejawat'
            );

            $status = null;
            $penilaianId = null;

            if ($penilaian) {
                $status = $penilaian->status;
                $penilaianId = $penilaian->id;

                if ($status === 'submitted') {
                    $completedCount++;
                }
            }

            $peersWithStatus[] = [
                'peer' => $peer,
                'status' => $status,
                'penilaian_id' => $penilaianId,
            ];
        }

        return view('guru.penilaian-sejawat.index', [
            'title' => 'Penilaian Sejawat',
            'activePeriode' => $activePeriode,
            'assignedPeers' => $peersWithStatus,
            'completedCount' => $completedCount,
            'totalCount' => count($peersWithStatus),
        ]);
    }

    public function create($peerId)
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

        // Verify peer assignment exists
        $assignment = $this->peerAssignmentRepository->findPeersByGuruAndPeriode($guruId, $activePeriode->id)
            ->where('peer_id', $peerId)
            ->first();

        if (!$assignment) {
            abort(403, 'Anda tidak memiliki akses untuk menilai guru ini');
        }

        $peer = $this->userRepository->find($peerId);

        // Ensure peer belongs to same sekolah
        if ($peer->sekolah_id !== $sekolahId) {
            abort(403, 'Anda tidak memiliki akses untuk menilai guru ini');
        }

        // Get KPIs for the sekolah
        $kpis = $this->kpiRepository->findBySekolah($sekolahId);

        // Check if penilaian already exists
        $existingPenilaian = $this->penilaianService->getPenilaianByGuruPenilaiAndJenis(
            $activePeriode->id,
            $peerId,
            $guruId,
            'sejawat'
        );

        // If already submitted, redirect to show
        if ($existingPenilaian && $existingPenilaian->status === 'submitted') {
            return redirect()
                ->route('guru.penilaian-sejawat.show', $existingPenilaian->id)
                ->with('info', 'Penilaian sudah di-submit dan tidak dapat diubah');
        }

        return view('guru.penilaian-sejawat.create', [
            'title' => 'Penilaian Sejawat',
            'peer' => $peer,
            'kpis' => $kpis,
            'activePeriode' => $activePeriode,
            'existingPenilaian' => $existingPenilaian,
        ]);
    }

    public function store(StorePenilaianRequest $request, $peerId)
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

        // Verify peer assignment exists
        $assignment = $this->peerAssignmentRepository->findPeersByGuruAndPeriode($guruId, $activePeriode->id)
            ->where('peer_id', $peerId)
            ->first();

        if (!$assignment) {
            abort(403, 'Anda tidak memiliki akses untuk menilai guru ini');
        }

        $peer = $this->userRepository->find($peerId);

        // Ensure peer belongs to same sekolah
        if ($peer->sekolah_id !== $sekolahId) {
            abort(403, 'Anda tidak memiliki akses untuk menilai guru ini');
        }

        $data = $request->validated();
        $data['periode_id'] = $activePeriode->id;
        $data['guru_id'] = $peerId; // The peer being reviewed
        $data['penilai_id'] = $guruId; // The reviewer
        $data['jenis_penilaian'] = 'sejawat';

        try {
            $isDraft = $request->input('action') === 'draft';

            if ($isDraft) {
                // Save as draft
                $penilaian = $this->penilaianService->savePenilaianDraft($data);

                return redirect()
                    ->route('guru.penilaian-sejawat.index')
                    ->with('success', 'Penilaian sejawat berhasil disimpan sebagai draft');
            } else {
                // Save as draft first
                $penilaian = $this->penilaianService->savePenilaianDraft($data);

                // Then submit
                $this->penilaianService->submitPenilaian($penilaian->id);

                return redirect()
                    ->route('guru.penilaian-sejawat.index')
                    ->with('success', 'Penilaian sejawat berhasil di-submit');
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
        $guruId = auth()->user()->id;
        $penilaian = $this->penilaianService->findPenilaian($id);

        // Ensure penilaian belongs to this guru as penilai
        if ($penilaian->penilai_id !== $guruId) {
            abort(403, 'Anda tidak memiliki akses untuk melihat penilaian ini');
        }

        // Ensure this is sejawat penilaian
        if ($penilaian->jenis_penilaian !== 'sejawat') {
            abort(403, 'Anda tidak memiliki akses untuk melihat penilaian ini');
        }

        // Calculate weighted average
        $weightedAverage = $this->penilaianService->calculateWeightedAverage($penilaian);

        return view('guru.penilaian-sejawat.show', [
            'title' => 'Detail Penilaian Sejawat',
            'penilaian' => $penilaian,
            'weightedAverage' => $weightedAverage,
        ]);
    }
}
