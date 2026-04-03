<?php

namespace App\Http\Controllers\SuperAdmin;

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
        $data = $this->dashboardService->getSuperAdminDashboardData();

        return view('super-admin.dashboard', [
            'title' => 'Dashboard Super Admin',
            'totalYayasan' => $data['total_yayasan'],
            'totalSekolah' => $data['total_sekolah'],
            'totalUsers' => $data['total_users'],
            'userDistribution' => $data['user_distribution'],
            'activePeriodeCount' => $data['active_periode_count'],
            'activePeriode' => $data['active_periode'],
            'recentActivities' => $data['recent_activities'],
        ]);
    }
}
