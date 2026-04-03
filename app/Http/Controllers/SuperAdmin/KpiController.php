<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\KpiService;
use App\Services\SekolahService;
use Illuminate\Http\Request;

class KpiController extends Controller
{
    public function __construct(
        private KpiService $kpiService,
        private SekolahService $sekolahService
    ) {
    }

    public function index(Request $request)
    {
        // Super Admin can only view KPI (read-only)
        $this->authorize('viewAny', \App\Models\Kpi::class);

        $sekolahId = $request->get('sekolah_id');
        $search = $request->get('search');

        $kpiList = $this->kpiService->getPaginatedKpiWithFilters($sekolahId, $search, 10);
        $sekolahList = $this->sekolahService->getAllSekolah();

        // Calculate total bobot per sekolah for display
        $bobotPerSekolah = [];
        foreach ($sekolahList as $sekolah) {
            $bobotPerSekolah[$sekolah->id] = $this->kpiService->calculateTotalBobot($sekolah->id);
        }

        return view('super-admin.kpi.index', [
            'title' => 'Master KPI',
            'kpiList' => $kpiList,
            'sekolahList' => $sekolahList,
            'selectedSekolah' => $sekolahId,
            'search' => $search,
            'bobotPerSekolah' => $bobotPerSekolah,
        ]);
    }
}
