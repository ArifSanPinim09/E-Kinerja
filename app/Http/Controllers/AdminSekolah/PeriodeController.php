<?php

namespace App\Http\Controllers\AdminSekolah;

use App\Http\Controllers\Controller;
use App\Http\Requests\Periode\StorePeriodeRequest;
use App\Http\Requests\Periode\UpdatePeriodeRequest;
use App\Models\ActivityLog;
use App\Services\PeriodeService;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    public function __construct(
        private PeriodeService $periodeService
    ) {
    }

    public function index()
    {
        $this->authorize('viewAny', \App\Models\PeriodePenilaian::class);

        $sekolahId = auth()->user()->sekolah_id;
        $periodeList = $this->periodeService->getPeriodeBySekolah($sekolahId);

        return view('admin-sekolah.periode.index', [
            'title' => 'Manajemen Periode Penilaian',
            'periodeList' => $periodeList,
        ]);
    }

    public function create()
    {
        $this->authorize('create', \App\Models\PeriodePenilaian::class);

        return view('admin-sekolah.periode.create', [
            'title' => 'Tambah Periode Penilaian',
        ]);
    }

    public function store(StorePeriodeRequest $request)
    {
        $this->authorize('create', \App\Models\PeriodePenilaian::class);

        $data = $request->validated();
        $data['sekolah_id'] = auth()->user()->sekolah_id;
        $data['status'] = 'nonaktif'; // Always create as nonaktif

        $this->periodeService->createPeriode($data);

        return redirect()
            ->route('admin-sekolah.periode.index')
            ->with('success', 'Periode penilaian berhasil ditambahkan');
    }

    public function edit($periode)
    {
        $periode = $this->periodeService->findPeriode($periode);

        // Ensure periode belongs to same sekolah
        if ($periode->sekolah_id !== auth()->user()->sekolah_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit periode ini');
        }

        $this->authorize('update', $periode);

        return view('admin-sekolah.periode.edit', [
            'title' => 'Edit Periode Penilaian',
            'periode' => $periode,
        ]);
    }

    public function update(UpdatePeriodeRequest $request, $periode)
    {
        $periode = $this->periodeService->findPeriode($periode);

        // Ensure periode belongs to same sekolah
        if ($periode->sekolah_id !== auth()->user()->sekolah_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit periode ini');
        }

        $this->authorize('update', $periode);

        $this->periodeService->updatePeriode($periode->id, $request->validated());

        return redirect()
            ->route('admin-sekolah.periode.index')
            ->with('success', 'Periode penilaian berhasil diperbarui');
    }

    public function destroy($periode)
    {
        $periode = $this->periodeService->findPeriode($periode);

        // Ensure periode belongs to same sekolah
        if ($periode->sekolah_id !== auth()->user()->sekolah_id) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus periode ini');
        }

        $this->authorize('delete', $periode);

        try {
            $this->periodeService->deletePeriode($periode->id);
            return redirect()
                ->route('admin-sekolah.periode.index')
                ->with('success', 'Periode penilaian berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin-sekolah.periode.index')
                ->with('error', $e->getMessage());
        }
    }

    public function activate($periode)
    {
        $periode = $this->periodeService->findPeriode($periode);

        // Ensure periode belongs to same sekolah
        if ($periode->sekolah_id !== auth()->user()->sekolah_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengaktifkan periode ini');
        }

        $this->authorize('update', $periode);

        try {
            $this->periodeService->activatePeriode($periode->id, auth()->user()->sekolah_id);

            // Log activity
            ActivityLog::log(
                action: 'periode_activated',
                description: "Periode '{$periode->nama_periode}' berhasil diaktifkan oleh " . auth()->user()->name,
                modelType: get_class($periode),
                modelId: $periode->id,
                properties: [
                    'periode_name' => $periode->nama_periode,
                    'tanggal_mulai' => $periode->tanggal_mulai->format('Y-m-d'),
                    'tanggal_selesai' => $periode->tanggal_selesai->format('Y-m-d'),
                ]
            );

            return redirect()
                ->route('admin-sekolah.periode.index')
                ->with('success', 'Periode penilaian berhasil diaktifkan');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin-sekolah.periode.index')
                ->with('error', $e->getMessage());
        }
    }

    public function deactivate($periode)
    {
        $periode = $this->periodeService->findPeriode($periode);

        // Ensure periode belongs to same sekolah
        if ($periode->sekolah_id !== auth()->user()->sekolah_id) {
            abort(403, 'Anda tidak memiliki akses untuk menonaktifkan periode ini');
        }

        $this->authorize('update', $periode);

        $this->periodeService->deactivatePeriode($periode->id);

        // Log activity
        ActivityLog::log(
            action: 'periode_deactivated',
            description: "Periode '{$periode->nama_periode}' berhasil dinonaktifkan oleh " . auth()->user()->name,
            modelType: get_class($periode),
            modelId: $periode->id,
            properties: [
                'periode_name' => $periode->nama_periode,
            ]
        );

        return redirect()
            ->route('admin-sekolah.periode.index')
            ->with('success', 'Periode penilaian berhasil dinonaktifkan');
    }
}
