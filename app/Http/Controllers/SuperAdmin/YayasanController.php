<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Yayasan\StoreYayasanRequest;
use App\Http\Requests\Yayasan\UpdateYayasanRequest;
use App\Services\YayasanService;
use Illuminate\Http\Request;

class YayasanController extends Controller
{
    public function __construct(
        private YayasanService $yayasanService
    ) {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', \App\Models\Yayasan::class);

        $search = $request->get('search');
        $yayasan = $this->yayasanService->getPaginatedYayasan($search, 10);

        return view('super-admin.yayasan.index', [
            'title' => 'Manajemen Yayasan',
            'yayasan' => $yayasan,
            'search' => $search,
        ]);
    }

    public function create()
    {
        $this->authorize('create', \App\Models\Yayasan::class);

        return view('super-admin.yayasan.create', [
            'title' => 'Tambah Yayasan',
        ]);
    }

    public function store(StoreYayasanRequest $request)
    {
        $this->authorize('create', \App\Models\Yayasan::class);

        $this->yayasanService->createYayasan($request->validated());

        return redirect()
            ->route('super-admin.yayasan.index')
            ->with('success', 'Yayasan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $yayasan = $this->yayasanService->findYayasan($id);
        $this->authorize('update', $yayasan);

        return view('super-admin.yayasan.edit', [
            'title' => 'Edit Yayasan',
            'yayasan' => $yayasan,
        ]);
    }

    public function update(UpdateYayasanRequest $request, $id)
    {
        $yayasan = $this->yayasanService->findYayasan($id);
        $this->authorize('update', $yayasan);

        $this->yayasanService->updateYayasan($id, $request->validated());

        return redirect()
            ->route('super-admin.yayasan.index')
            ->with('success', 'Yayasan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $yayasan = $this->yayasanService->findYayasan($id);
        $this->authorize('delete', $yayasan);

        try {
            $this->yayasanService->deleteYayasan($id);
            return redirect()
                ->route('super-admin.yayasan.index')
                ->with('success', 'Yayasan berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()
                ->route('super-admin.yayasan.index')
                ->with('error', 'Yayasan tidak dapat dihapus karena masih memiliki sekolah terkait');
        }
    }
}
