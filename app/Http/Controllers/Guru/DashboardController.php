<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use App\Services\PenilaianService;
use App\Services\HasilPenilaianService;
use App\Repositories\Contracts\PeerAssignmentRepositoryInterface;
use App\Repositories\Contracts\PeriodeRepositoryInterface;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private DashboardService $dashboardService,
        private PenilaianService $penilaianService,
        private HasilPenilaianService $hasilPenilaianService,
        private PeerAssignmentRepositoryInterface $peerAssignmentRepository,
        private PeriodeRepositoryInterface $periodeRepository
    ) {
    }

    public function index()
    {
        $guruId = auth()->user()->id;
        $sekolahId = auth()->user()->sekolah_id;

        // Get active periode
        $activePeriode = $this->periodeRepository->findActiveBySekolah($sekolahId);

        $penilaianDiriStatus = null;
        $peerReviewProgress = [
            'completed' => 0,
            'total' => 0,
        ];
        $hasilPenilaian = null;
        $deadlineInfo = null;
        $performanceHistory = [];

        if ($activePeriode) {
            // Get penilaian diri status
            $penilaianDiri = $this->penilaianService->getPenilaianByGuruAndJenis(
                $activePeriode->id,
                $guruId,
                'diri'
            );
            $penilaianDiriStatus = $penilaianDiri ? $penilaianDiri->status : null;

            // Get peer review progress
            $assignedPeers = $this->peerAssignmentRepository->findPeersByGuruAndPeriode($guruId, $activePeriode->id);
            $completedPeerReviews = 0;

            foreach ($assignedPeers as $assignment) {
                // Check if THIS guru has completed the peer review
                $peerReview = $this->penilaianService->getPenilaianByGuruPenilaiAndJenis(
                    $activePeriode->id,
                    $assignment->peer_id,  // guru yang dinilai
                    $guruId,               // penilai (guru yang login)
                    'sejawat'
                );
                if ($peerReview && $peerReview->status === 'submitted') {
                    $completedPeerReviews++;
                }
            }

            $peerReviewProgress = [
                'completed' => $completedPeerReviews,
                'total' => $assignedPeers->count(),
            ];

            // Get hasil penilaian if approved
            $hasil = $this->hasilPenilaianService->getHasilByGuruAndPeriode($guruId, $activePeriode->id);
            if ($hasil && $hasil->status === 'approved') {
                $hasilPenilaian = $hasil;
            }

            // Calculate deadline info
            $now = now();
            $deadline = $activePeriode->tanggal_selesai;
            $daysRemaining = $now->diffInDays($deadline, false);

            $deadlineInfo = [
                'deadline' => $deadline,
                'days_remaining' => max(0, (int)$daysRemaining),
                'is_overdue' => $daysRemaining < 0,
            ];
        }

        // Get performance history from previous periode
        $previousPeriode = $this->periodeRepository->all()
            ->where('sekolah_id', $sekolahId)
            ->where('status', 'nonaktif')
            ->sortByDesc('tanggal_selesai')
            ->take(5);

        foreach ($previousPeriode as $periode) {
            $hasil = $this->hasilPenilaianService->getHasilByGuruAndPeriode($guruId, $periode->id);
            if ($hasil && $hasil->status === 'approved') {
                $performanceHistory[] = [
                    'periode' => $periode->nama_periode,
                    'nilai_akhir' => $hasil->nilai_akhir,
                ];
            }
        }

        return view('guru.dashboard', [
            'title' => 'Dashboard Guru',
            'activePeriode' => $activePeriode,
            'penilaianDiriStatus' => $penilaianDiriStatus,
            'peerReviewProgress' => $peerReviewProgress,
            'hasilPenilaian' => $hasilPenilaian,
            'deadlineInfo' => $deadlineInfo,
            'performanceHistory' => $performanceHistory,
        ]);
    }
}
