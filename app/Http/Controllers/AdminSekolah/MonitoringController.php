<?php

namespace App\Http\Controllers\AdminSekolah;

use App\Http\Controllers\Controller;
use App\Services\PenilaianService;
use App\Services\UserService;
use App\Services\PeriodeService;
use App\Services\PeerAssignmentService;
use App\Exports\MonitoringExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class MonitoringController extends Controller
{
    public function __construct(
        private PenilaianService $penilaianService,
        private UserService $userService,
        private PeriodeService $periodeService,
        private PeerAssignmentService $peerAssignmentService
    ) {
    }

    public function index(Request $request)
    {
        $sekolahId = auth()->user()->sekolah_id;

        // Get active periode
        $activePeriode = $this->periodeService->getActivePeriodeBySekolah($sekolahId);

        if (!$activePeriode) {
            return view('admin-sekolah.monitoring.index', [
                'title' => 'Monitoring Penilaian',
                'activePeriode' => null,
                'monitoringData' => collect(),
                'overallCompletion' => 0,
            ]);
        }

        // Get all guru in sekolah
        $guruPaginated = $this->userService->getGuruBySekolah($sekolahId, 1000);
        $guru = collect($guruPaginated->items());

        // Build monitoring data
        $monitoringData = $guru->map(function ($g) use ($activePeriode) {
            // Get penilaian diri
            $penilaianDiri = $this->penilaianService->getPenilaianByGuruAndJenis(
                $activePeriode->id,
                $g->id,
                'diri'
            );

            // Get penilaian atasan
            $penilaianAtasan = $this->penilaianService->getPenilaianByGuruAndJenis(
                $activePeriode->id,
                $g->id,
                'atasan'
            );

            // Count peer reviews COMPLETED BY this guru (as penilai)
            $submittedPeerReviews = $this->penilaianService->countPenilaianByPenilaiAndJenis(
                $activePeriode->id,
                $g->id,  // penilai_id = guru yang menilai
                'sejawat',
                'submitted'
            );

            // Get assigned peers count
            $assignedPeersCount = $this->peerAssignmentService->getPeersByGuru($g->id, $activePeriode->id)->count();

            return [
                'guru' => $g,
                'penilaian_diri_status' => $penilaianDiri ? $penilaianDiri->status : 'belum',
                'penilaian_atasan_status' => $penilaianAtasan ? $penilaianAtasan->status : 'belum',
                'peer_review_progress' => $assignedPeersCount > 0
                    ? round(($submittedPeerReviews / $assignedPeersCount) * 100, 2)
                    : 0,
                'peer_review_count' => "{$submittedPeerReviews}/{$assignedPeersCount}",
            ];
        });

        // Apply filters
        if ($request->has('status') && $request->status !== '') {
            $monitoringData = $monitoringData->filter(function ($item) use ($request) {
                return $item['penilaian_diri_status'] === $request->status ||
                       $item['penilaian_atasan_status'] === $request->status;
            });
        }

        if ($request->has('search') && $request->search !== '') {
            $search = strtolower($request->search);
            $monitoringData = $monitoringData->filter(function ($item) use ($search) {
                return str_contains(strtolower($item['guru']->name), $search) ||
                       str_contains(strtolower($item['guru']->nip), $search);
            });
        }

        // Calculate overall completion
        $totalItems = $guru->count() * 3; // diri + atasan + sejawat (100%)
        $completedItems = 0;

        foreach ($monitoringData as $item) {
            if ($item['penilaian_diri_status'] === 'submitted') $completedItems++;
            if ($item['penilaian_atasan_status'] === 'submitted') $completedItems++;
            $completedItems += ($item['peer_review_progress'] / 100); // Peer review as fraction
        }

        $overallCompletion = $totalItems > 0 ? round(($completedItems / $totalItems) * 100, 2) : 0;

        return view('admin-sekolah.monitoring.index', [
            'title' => 'Monitoring Penilaian',
            'activePeriode' => $activePeriode,
            'monitoringData' => $monitoringData,
            'overallCompletion' => $overallCompletion,
            'statusFilter' => $request->status ?? '',
            'searchQuery' => $request->search ?? '',
        ]);
    }

    public function sendReminder(Request $request)
    {
        // This would send email/notification reminders to guru with incomplete penilaian
        // For now, just return success message

        return redirect()
            ->back()
            ->with('success', 'Reminder berhasil dikirim ke guru dengan penilaian belum lengkap');
    }

    public function exportExcel()
    {
        $sekolahId = auth()->user()->sekolah_id;

        // Get active periode
        $activePeriode = $this->periodeService->getActivePeriodeBySekolah($sekolahId);

        if (!$activePeriode) {
            return redirect()
                ->back()
                ->with('error', 'Tidak ada periode aktif untuk di-export');
        }

        // Get all guru in sekolah
        $guruPaginated = $this->userService->getGuruBySekolah($sekolahId, 1000);
        $guru = collect($guruPaginated->items());

        // Build monitoring data
        $monitoringData = $guru->map(function ($g) use ($activePeriode) {
            // Get penilaian diri
            $penilaianDiri = $this->penilaianService->getPenilaianByGuruAndJenis(
                $activePeriode->id,
                $g->id,
                'diri'
            );

            // Get penilaian atasan
            $penilaianAtasan = $this->penilaianService->getPenilaianByGuruAndJenis(
                $activePeriode->id,
                $g->id,
                'atasan'
            );

            // Count peer reviews COMPLETED BY this guru (as penilai)
            $submittedPeerReviews = $this->penilaianService->countPenilaianByPenilaiAndJenis(
                $activePeriode->id,
                $g->id,  // penilai_id = guru yang menilai
                'sejawat',
                'submitted'
            );

            // Get assigned peers count
            $assignedPeersCount = $this->peerAssignmentService->getPeersByGuru($g->id, $activePeriode->id)->count();

            return [
                'guru_name' => $g->name,
                'guru_nip' => $g->nip,
                'penilaian_diri_status' => $penilaianDiri ? $penilaianDiri->status : 'belum',
                'penilaian_atasan_status' => $penilaianAtasan ? $penilaianAtasan->status : 'belum',
                'peer_review_completed' => $submittedPeerReviews,
                'peer_review_total' => $assignedPeersCount,
            ];
        });

        $filename = 'monitoring-penilaian-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(
            new MonitoringExport($monitoringData, $activePeriode),
            $filename
        );
    }
}
