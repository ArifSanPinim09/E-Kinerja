<?php

namespace App\Http\Controllers\AdminSekolah;

use App\Http\Controllers\Controller;
use App\Services\PeerAssignmentService;
use App\Services\UserService;
use App\Services\PeriodeService;
use Illuminate\Http\Request;

class PeerAssignmentController extends Controller
{
    public function __construct(
        private PeerAssignmentService $peerAssignmentService,
        private UserService $userService,
        private PeriodeService $periodeService
    ) {
    }

    public function index()
    {
        $sekolahId = auth()->user()->sekolah_id;

        // Get active periode
        $activePeriode = $this->periodeService->getActivePeriodeBySekolah($sekolahId);

        if (!$activePeriode) {
            return view('admin-sekolah.peer-assignment.index', [
                'title' => 'Penugasan Peer Reviewer',
                'activePeriode' => null,
                'guru' => collect(),
                'assignmentMatrix' => [],
                'completionPercentage' => 0,
            ]);
        }

        // Get all guru in sekolah
        $guruPaginated = $this->userService->getGuruBySekolah($sekolahId, 1000);
        $guru = collect($guruPaginated->items());

        // Get assignment matrix
        $assignmentMatrix = $this->peerAssignmentService->getPeerAssignmentMatrix($activePeriode->id, $sekolahId);

        // Calculate completion percentage
        $totalGuru = $guru->count();
        $guruWithMinimumPeers = 0;

        foreach ($guru as $g) {
            $peerCount = $this->peerAssignmentService->getPeersByGuru($g->id, $activePeriode->id)->count();
            if ($peerCount >= 5) {
                $guruWithMinimumPeers++;
            }
        }

        $completionPercentage = $totalGuru > 0 ? round(($guruWithMinimumPeers / $totalGuru) * 100, 2) : 0;

        return view('admin-sekolah.peer-assignment.index', [
            'title' => 'Penugasan Peer Reviewer',
            'activePeriode' => $activePeriode,
            'guru' => $guru,
            'assignmentMatrix' => $assignmentMatrix,
            'completionPercentage' => $completionPercentage,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'guru_id' => 'required|exists:users,id',
            'peer_ids' => 'required|array|min:5',
            'peer_ids.*' => 'required|exists:users,id',
        ], [
            'guru_id.required' => 'Guru wajib dipilih',
            'peer_ids.required' => 'Peer reviewer wajib dipilih',
            'peer_ids.min' => 'Minimal 5 peer reviewer harus dipilih',
        ]);

        $sekolahId = auth()->user()->sekolah_id;
        $activePeriode = $this->periodeService->getActivePeriodeBySekolah($sekolahId);

        if (!$activePeriode) {
            return redirect()
                ->back()
                ->with('error', 'Tidak ada periode aktif. Silakan aktifkan periode terlebih dahulu.');
        }

        try {
            $this->peerAssignmentService->assignPeers(
                $activePeriode->id,
                $request->guru_id,
                $request->peer_ids
            );

            return redirect()
                ->route('admin-sekolah.peer-assignment.index')
                ->with('success', 'Peer reviewer berhasil ditugaskan');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

    public function autoAssign()
    {
        $sekolahId = auth()->user()->sekolah_id;
        $activePeriode = $this->periodeService->getActivePeriodeBySekolah($sekolahId);

        if (!$activePeriode) {
            return redirect()
                ->back()
                ->with('error', 'Tidak ada periode aktif. Silakan aktifkan periode terlebih dahulu.');
        }

        try {
            $this->peerAssignmentService->autoAssignPeers($activePeriode->id, $sekolahId);

            return redirect()
                ->route('admin-sekolah.peer-assignment.index')
                ->with('success', 'Peer reviewer berhasil ditugaskan secara otomatis untuk semua guru');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }
}
