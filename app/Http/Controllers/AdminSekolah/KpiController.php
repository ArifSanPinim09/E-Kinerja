<?php

namespace App\Http\Controllers\AdminSekolah;

use App\Http\Controllers\Controller;
use App\Http\Requests\Kpi\StoreKpiRequest;
use App\Http\Requests\Kpi\UpdateKpiRequest;
use App\Models\ActivityLog;
use App\Services\KpiService;
use Illuminate\Http\Request;

class KpiController extends Controller
{
    public function __construct(
        private KpiService $kpiService
    ) {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', \App\Models\Kpi::class);

        $sekolahId = auth()->user()->sekolah_id;
        $search = $request->get('search');

        $kpiList = $this->kpiService->getPaginatedKpiWithFilters($sekolahId, $search, 10);
        $totalBobot = $this->kpiService->calculateTotalBobot($sekolahId);
        $remainingBobot = 100 - $totalBobot;
        $isBobotComplete = $this->kpiService->isBobotComplete($sekolahId);

        return view('admin-sekolah.kpi.index', [
            'title' => 'Manajemen KPI',
            'kpiList' => $kpiList,
            'totalBobot' => $totalBobot,
            'remainingBobot' => $remainingBobot,
            'isBobotComplete' => $isBobotComplete,
            'search' => $search,
        ]);
    }

    public function create()
    {
        $this->authorize('create', \App\Models\Kpi::class);

        $sekolahId = auth()->user()->sekolah_id;
        $totalBobot = $this->kpiService->calculateTotalBobot($sekolahId);
        $remainingBobot = 100 - $totalBobot;

        return view('admin-sekolah.kpi.create', [
            'title' => 'Tambah KPI',
            'totalBobot' => $totalBobot,
            'remainingBobot' => $remainingBobot,
        ]);
    }

    public function store(StoreKpiRequest $request)
    {
        $this->authorize('create', \App\Models\Kpi::class);

        $data = $request->validated();
        $data['sekolah_id'] = auth()->user()->sekolah_id;

        try {
            $kpi = $this->kpiService->createKpi($data);

            // Log activity
            ActivityLog::log(
                action: 'kpi_created',
                description: "KPI '{$kpi->nama_kpi}' berhasil ditambahkan oleh " . auth()->user()->name,
                modelType: get_class($kpi),
                modelId: $kpi->id,
                properties: [
                    'nama_kpi' => $kpi->nama_kpi,
                    'bobot' => $kpi->bobot,
                ]
            );

            return redirect()
                ->route('admin-sekolah.kpi.index')
                ->with('success', 'KPI berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $kpi = $this->kpiService->findKpi($id);

        // Ensure KPI belongs to same sekolah
        if ($kpi->sekolah_id !== auth()->user()->sekolah_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit KPI ini');
        }

        $this->authorize('update', $kpi);

        $sekolahId = auth()->user()->sekolah_id;
        $totalBobot = $this->kpiService->calculateTotalBobot($sekolahId);
        $remainingBobot = 100 - $totalBobot + $kpi->bobot; // Add back current KPI bobot

        return view('admin-sekolah.kpi.edit', [
            'title' => 'Edit KPI',
            'kpi' => $kpi,
            'totalBobot' => $totalBobot,
            'remainingBobot' => $remainingBobot,
        ]);
    }

    public function update(UpdateKpiRequest $request, $id)
    {
        $kpi = $this->kpiService->findKpi($id);

        // Ensure KPI belongs to same sekolah
        if ($kpi->sekolah_id !== auth()->user()->sekolah_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit KPI ini');
        }

        $this->authorize('update', $kpi);

        try {
            $oldData = [
                'nama_kpi' => $kpi->nama_kpi,
                'bobot' => $kpi->bobot,
            ];

            $this->kpiService->updateKpi($id, $request->validated());
            $kpi->refresh();

            // Log activity
            ActivityLog::log(
                action: 'kpi_updated',
                description: "KPI '{$kpi->nama_kpi}' berhasil diperbarui oleh " . auth()->user()->name,
                modelType: get_class($kpi),
                modelId: $kpi->id,
                properties: [
                    'old' => $oldData,
                    'new' => [
                        'nama_kpi' => $kpi->nama_kpi,
                        'bobot' => $kpi->bobot,
                    ],
                ]
            );

            return redirect()
                ->route('admin-sekolah.kpi.index')
                ->with('success', 'KPI berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $kpi = $this->kpiService->findKpi($id);

        // Ensure KPI belongs to same sekolah
        if ($kpi->sekolah_id !== auth()->user()->sekolah_id) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus KPI ini');
        }

        $this->authorize('delete', $kpi);

        try {
            $kpiName = $kpi->nama_kpi;
            $this->kpiService->deleteKpi($id);

            // Log activity
            ActivityLog::log(
                action: 'kpi_deleted',
                description: "KPI '{$kpiName}' berhasil dihapus oleh " . auth()->user()->name,
                modelType: get_class($kpi),
                modelId: $id,
                properties: [
                    'nama_kpi' => $kpiName,
                    'bobot' => $kpi->bobot,
                ]
            );

            return redirect()
                ->route('admin-sekolah.kpi.index')
                ->with('success', 'KPI berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin-sekolah.kpi.index')
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Show bulk import form
     */
    public function showImportForm()
    {
        $this->authorize('create', \App\Models\Kpi::class);

        return view('admin-sekolah.kpi.import', [
            'title' => 'Import KPI',
        ]);
    }

    /**
     * Download template for bulk import
     */
    public function downloadTemplate()
    {
        $this->authorize('create', \App\Models\Kpi::class);

        $bulkImportService = app(\App\Services\BulkImportService::class);

        return $bulkImportService->generateKpiTemplate();
    }

    /**
     * Process bulk import
     */
    public function import(Request $request)
    {
        $this->authorize('create', \App\Models\Kpi::class);

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:2048',
        ], [
            'file.required' => 'File Excel wajib diunggah',
            'file.mimes' => 'File harus berformat Excel (.xlsx atau .xls)',
            'file.max' => 'Ukuran file maksimal 2MB',
        ]);

        $file = $request->file('file');
        $filePath = $file->store('temp');
        $fullPath = storage_path('app/' . $filePath);

        $bulkImportService = app(\App\Services\BulkImportService::class);
        $result = $bulkImportService->importKpi($fullPath, auth()->user()->sekolah_id);

        // Clean up temp file
        unlink($fullPath);

        if ($result['success'] > 0 && empty($result['errors'])) {
            // Log activity
            ActivityLog::log(
                action: 'kpi_bulk_import',
                description: "Bulk import {$result['success']} KPI berhasil oleh " . auth()->user()->name,
                modelType: \App\Models\Kpi::class,
                modelId: null,
                properties: [
                    'success_count' => $result['success'],
                ]
            );

            return redirect()
                ->route('admin-sekolah.kpi.index')
                ->with('success', "Berhasil mengimport {$result['success']} KPI");
        } elseif ($result['success'] > 0 && !empty($result['errors'])) {
            return redirect()
                ->route('admin-sekolah.kpi.index')
                ->with('warning', "Berhasil mengimport {$result['success']} KPI, namun ada " . count($result['errors']) . " baris yang gagal")
                ->with('import_errors', $result['errors']);
        } else {
            return redirect()
                ->back()
                ->with('error', 'Import gagal')
                ->with('import_errors', $result['errors']);
        }
    }
}
