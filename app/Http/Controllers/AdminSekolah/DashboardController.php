<?php

namespace App\Http\Controllers\AdminSekolah;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private DashboardService $dashboardService
    ) {
    }

    public function index()
    {
        $sekolahId = auth()->user()->sekolah_id;
        $data = $this->dashboardService->getAdminSekolahDashboardData($sekolahId);

        return view('admin-sekolah.dashboard', [
            'title' => 'Dashboard Admin Sekolah',
            'totalGuru' => $data['total_guru'],
            'totalAtasan' => $data['total_atasan'],
            'activePeriode' => $data['active_periode'],
            'totalBobot' => $data['total_bobot'],
            'kpiBobotComplete' => $data['kpi_bobot_complete'],
            'penilaianProgress' => $data['penilaian_progress'],
            'guruIncomplete' => $data['guru_incomplete'],
            'peerAssignmentStatus' => $data['peer_assignment_status'],
        ]);
    }
}
