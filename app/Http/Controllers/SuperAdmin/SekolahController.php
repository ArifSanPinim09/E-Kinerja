<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sekolah\StoreSekolahRequest;
use App\Http\Requests\Sekolah\UpdateSekolahRequest;
use App\Services\SekolahService;
use App\Services\YayasanService;
use Illuminate\Http\Request;

class SekolahController extends Controller
{
    public function __construct(
        private SekolahService $sekolahService,
        private YayasanService $yayasanService
    ) {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', \App\Models\Sekolah::class);

        $yayasanId = $request->get('yayasan_id');
        $sekolah = $this->sekolahService->getPaginatedSekolah($yayasanId, 10);
        $yayasanList = $this->yayasanService->getAllYayasan();

        return view('super-admin.sekolah.index', [
            'title' => 'Manajemen Sekolah',
            'sekolah' => $sekolah,
            'yayasanList' => $yayasanList,
            'selectedYayasan' => $yayasanId,
        ]);
    }

    public function create()
    {
        $this->authorize('create', \App\Models\Sekolah::class);

        $yayasanList = $this->yayasanService->getAllYayasan();

        return view('super-admin.sekolah.create', [
            'title' => 'Tambah Sekolah',
            'yayasanList' => $yayasanList,
        ]);
    }

    public function store(StoreSekolahRequest $request)
    {
        $this->authorize('create', \App\Models\Sekolah::class);

        $this->sekolahService->createSekolah($request->validated());

        return redirect()
            ->route('super-admin.sekolah.index')
            ->with('success', 'Sekolah berhasil ditambahkan');
    }

    public function edit($id)
    {
        $sekolah = $this->sekolahService->findSekolah($id);
        $this->authorize('update', $sekolah);

        $yayasanList = $this->yayasanService->getAllYayasan();

        return view('super-admin.sekolah.edit', [
            'title' => 'Edit Sekolah',
            'sekolah' => $sekolah,
            'yayasanList' => $yayasanList,
        ]);
    }

    public function update(UpdateSekolahRequest $request, $id)
    {
        $sekolah = $this->sekolahService->findSekolah($id);
        $this->authorize('update', $sekolah);

        $this->sekolahService->updateSekolah($id, $request->validated());

        return redirect()
            ->route('super-admin.sekolah.index')
            ->with('success', 'Sekolah berhasil diperbarui');
    }

    public function destroy($id)
    {
        $sekolah = $this->sekolahService->findSekolah($id);
        $this->authorize('delete', $sekolah);

        try {
            $this->sekolahService->deleteSekolah($id);
            return redirect()
                ->route('super-admin.sekolah.index')
                ->with('success', 'Sekolah berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()
                ->route('super-admin.sekolah.index')
                ->with('error', 'Sekolah tidak dapat dihapus karena masih memiliki data terkait');
        }
    }
}
