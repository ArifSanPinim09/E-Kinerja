<?php

namespace App\Services;

use App\Repositories\Contracts\YayasanRepositoryInterface;
use App\Repositories\Contracts\SekolahRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\PeriodeRepositoryInterface;
use App\Repositories\Contracts\KpiRepositoryInterface;
use App\Repositories\Contracts\HasilPenilaianRepositoryInterface;
use App\Repositories\Contracts\PenilaianRepositoryInterface;
use App\Repositories\Contracts\PeerAssignmentRepositoryInterface;

class DashboardService
{
    public function __construct(
        private YayasanRepositoryInterface $yayasanRepository,
        private SekolahRepositoryInterface $sekolahRepository,
        private UserRepositoryInterface $userRepository,
        private PeriodeRepositoryInterface $periodeRepository,
        private KpiRepositoryInterface $kpiRepository,
        private HasilPenilaianRepositoryInterface $hasilPenilaianRepository,
        private PenilaianRepositoryInterface $penilaianRepository,
        private PeerAssignmentRepositoryInterface $peerAssignmentRepository
    ) {
    }

    public function getSuperAdminDashboardData()
    {
        $totalYayasan = $this->yayasanRepository->all()->count();
        $totalSekolah = $this->sekolahRepository->all()->count();
        $totalUsers = $this->userRepository->all()->count();

        // User distribution by role
        $users = $this->userRepository->all();
        $userDistribution = [
            'super_admin' => $users->where('role', 'super_admin')->count(),
            'admin_sekolah' => $users->where('role', 'admin_sekolah')->count(),
            'atasan' => $users->where('role', 'atasan')->count(),
            'guru' => $users->where('role', 'guru')->count(),
        ];

        // Active periode across all sekolah
        $activePeriode = $this->periodeRepository->all()->where('status', 'aktif');

        // Recent activities from activity_logs table
        $recentActivities = \App\Models\ActivityLog::with(['user', 'user.sekolah'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->map(function ($activity) {
                return [
                    'type' => $activity->action,
                    'description' => $activity->description,
                    'user' => $activity->user ? $activity->user->name : 'System',
                    'sekolah' => $activity->user && $activity->user->sekolah ? $activity->user->sekolah->nama : 'N/A',
                    'created_at' => $activity->created_at,
                ];
            });

        return [
            'total_yayasan' => $totalYayasan,
            'total_sekolah' => $totalSekolah,
            'total_users' => $totalUsers,
            'user_distribution' => $userDistribution,
            'active_periode_count' => $activePeriode->count(),
            'active_periode' => $activePeriode,
            'recent_activities' => $recentActivities,
        ];
    }

    public function getAdminSekolahDashboardData(int $sekolahId)
    {
        // Get guru count
        $totalGuru = $this->userRepository->getGuruBySekolah($sekolahId, 1000)->total();

        // Get atasan count
        $allUsers = $this->userRepository->all();
        $totalAtasan = $allUsers->where('sekolah_id', $sekolahId)->where('role', 'atasan')->count();

        // Get active periode
        $activePeriode = $this->periodeRepository->findActiveBySekolah($sekolahId);

        // Check KPI bobot
        $totalBobot = $this->kpiRepository->calculateTotalBobot($sekolahId);
        $kpiBobotComplete = $totalBobot == 100;

        // Penilaian completion progress (if active periode exists)
        $penilaianProgress = null;
        $guruIncomplete = collect();
        $peerAssignmentStatus = [
            'total_guru' => $totalGuru,
            'assigned' => 0,
            'percentage' => 0,
        ];

        if ($activePeriode) {
            // Get all guru in sekolah
            $guruList = $this->userRepository->getGuruBySekolah($sekolahId, 1000);
            $completedCount = 0;

            $guruIncompleteList = [];

            foreach ($guruList as $guru) {
                // Check if all three penilaian types are submitted
                $penilaianDiri = $this->penilaianRepository->findByGuruAndJenis($activePeriode->id, $guru->id, 'diri');
                $penilaianAtasan = $this->penilaianRepository->findByGuruAndJenis($activePeriode->id, $guru->id, 'atasan');

                // Count peer reviews COMPLETED BY this guru (as penilai)
                $peerReviewsCompleted = $this->penilaianRepository->countByPenilaiAndJenis(
                    $activePeriode->id,
                    $guru->id,
                    'sejawat',
                    'submitted'
                );
                $assignedPeersCount = $this->peerAssignmentRepository->countPeersByGuruAndPeriode($guru->id, $activePeriode->id);

                $isDiriSubmitted = $penilaianDiri && $penilaianDiri->status === 'submitted';
                $isAtasanSubmitted = $penilaianAtasan && $penilaianAtasan->status === 'submitted';
                $isPeerComplete = $peerReviewsCompleted >= $assignedPeersCount && $assignedPeersCount > 0;

                if ($isDiriSubmitted && $isAtasanSubmitted && $isPeerComplete) {
                    $completedCount++;
                } else {
                    $guruIncompleteList[] = [
                        'nama' => $guru->name,
                        'nip' => $guru->nip,
                        'penilaian_diri' => $isDiriSubmitted ? 'submitted' : 'incomplete',
                        'penilaian_atasan' => $isAtasanSubmitted ? 'submitted' : 'incomplete',
                        'peer_review' => "{$peerReviewsCompleted}/{$assignedPeersCount}",
                    ];
                }
            }

            $penilaianProgress = [
                'total_guru' => $totalGuru,
                'completed' => $completedCount,
                'percentage' => $totalGuru > 0 ? round(($completedCount / $totalGuru) * 100, 2) : 0,
            ];

            $guruIncomplete = collect($guruIncompleteList)->take(10);

            // Peer assignment status
            $guruWithPeers = 0;
            foreach ($guruList as $guru) {
                $peersCount = $this->peerAssignmentRepository->countPeersByGuruAndPeriode($guru->id, $activePeriode->id);
                if ($peersCount >= 5) {
                    $guruWithPeers++;
                }
            }

            $peerAssignmentStatus = [
                'total_guru' => $totalGuru,
                'assigned' => $guruWithPeers,
                'percentage' => $totalGuru > 0 ? round(($guruWithPeers / $totalGuru) * 100, 2) : 0,
            ];
        }

        return [
            'total_guru' => $totalGuru,
            'total_atasan' => $totalAtasan,
            'active_periode' => $activePeriode,
            'total_bobot' => $totalBobot,
            'kpi_bobot_complete' => $kpiBobotComplete,
            'penilaian_progress' => $penilaianProgress,
            'guru_incomplete' => $guruIncomplete,
            'peer_assignment_status' => $peerAssignmentStatus,
        ];
    }

    public function getAtasanDashboardData(int $sekolahId)
    {
        // Get guru count
        $totalGuru = $this->userRepository->getGuruBySekolah($sekolahId, 1000)->total();

        // Get active periode
        $activePeriode = $this->periodeRepository->findActiveBySekolah($sekolahId);

        // Pending and completed penilaian counts
        $pendingPenilaian = 0;
        $completedPenilaian = 0;
        $guruPending = collect();
        $deadlineInfo = null;

        if ($activePeriode) {
            // Get all guru in sekolah
            $guruList = $this->userRepository->getGuruBySekolah($sekolahId, 1000);

            $guruPendingList = [];

            foreach ($guruList as $guru) {
                // Check if Atasan has completed penilaian for this guru
                $penilaianAtasan = $this->penilaianRepository->findByGuruAndJenis($activePeriode->id, $guru->id, 'atasan');

                $isAtasanSubmitted = $penilaianAtasan && $penilaianAtasan->status === 'submitted';

                if ($isAtasanSubmitted) {
                    $completedPenilaian++;
                } else {
                    $pendingPenilaian++;
                    $guruPendingList[] = [
                        'id' => $guru->id,
                        'nama' => $guru->name,
                        'nip' => $guru->nip,
                        'mata_pelajaran' => $guru->mata_pelajaran,
                    ];
                }
            }

            $guruPending = collect($guruPendingList);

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

        return [
            'total_guru' => $totalGuru,
            'active_periode' => $activePeriode,
            'pending_penilaian' => $pendingPenilaian,
            'completed_penilaian' => $completedPenilaian,
            'guru_pending' => $guruPending,
            'deadline_info' => $deadlineInfo,
        ];
    }

    public function getGuruDashboardData(int $guruId, int $sekolahId)
    {
        // Get active periode
        $activePeriode = $this->periodeRepository->findActiveBySekolah($sekolahId);

        // Penilaian diri status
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
            $penilaianDiri = $this->penilaianRepository->findByGuruAndJenis($activePeriode->id, $guruId, 'diri');
            $penilaianDiriStatus = $penilaianDiri ? $penilaianDiri->status : null;

            // Get peer review progress
            $assignedPeers = $this->peerAssignmentRepository->findPeersByGuruAndPeriode($guruId, $activePeriode->id);
            $completedPeerReviews = 0;

            foreach ($assignedPeers as $assignment) {
                $peerReview = $this->penilaianRepository->findByGuruAndJenis($activePeriode->id, $assignment->peer_id, 'sejawat');
                if ($peerReview && $peerReview->status === 'submitted') {
                    $completedPeerReviews++;
                }
            }

            $peerReviewProgress = [
                'completed' => $completedPeerReviews,
                'total' => $assignedPeers->count(),
            ];

            // Get hasil penilaian if approved
            $hasil = $this->hasilPenilaianRepository->findByGuruAndPeriode($guruId, $activePeriode->id);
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
            $hasil = $this->hasilPenilaianRepository->findByGuruAndPeriode($guruId, $periode->id);
            if ($hasil && $hasil->status === 'approved') {
                $performanceHistory[] = [
                    'periode' => $periode->nama_periode,
                    'nilai_akhir' => $hasil->nilai_akhir,
                ];
            }
        }

        return [
            'active_periode' => $activePeriode,
            'penilaian_diri_status' => $penilaianDiriStatus,
            'peer_review_progress' => $peerReviewProgress,
            'hasil_penilaian' => $hasilPenilaian,
            'deadline_info' => $deadlineInfo,
            'performance_history' => $performanceHistory,
        ];
    }
}
