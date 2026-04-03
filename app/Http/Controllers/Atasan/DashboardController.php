<?php

namespace App\Http\Controllers\Atasan;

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
        $data = $this->dashboardService->getAtasanDashboardData($sekolahId);

        return view('atasan.dashboard', [
            'title' => 'Dashboard Atasan',
            'totalGuru' => $data['total_guru'],
            'activePeriode' => $data['active_periode'],
            'pendingPenilaian' => $data['pending_penilaian'],
            'completedPenilaian' => $data['completed_penilaian'],
            'guruPending' => $data['guru_pending'],
            'deadlineInfo' => $data['deadline_info'],
        ]);
    }
}
