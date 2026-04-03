<?php

namespace App\Http\Controllers\AdminSekolah;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Services\UserService;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', \App\Models\User::class);

        $sekolahId = auth()->user()->sekolah_id;
        $search = $request->get('search');

        $guru = $this->userService->getGuruBySekolahWithSearch($sekolahId, $search, 10);

        return view('admin-sekolah.guru.index', [
            'title' => 'Manajemen Guru',
            'guru' => $guru,
            'search' => $search,
        ]);
    }

    public function create()
    {
        $this->authorize('create', \App\Models\User::class);

        return view('admin-sekolah.guru.create', [
            'title' => 'Tambah Guru',
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        $this->authorize('create', \App\Models\User::class);

        $data = $request->validated();
        $data['role'] = 'guru';
        $data['sekolah_id'] = auth()->user()->sekolah_id;

        $guru = $this->userService->createGuru($data);

        return redirect()
            ->route('admin-sekolah.guru.index')
            ->with('success', 'Guru berhasil ditambahkan dan email notifikasi telah dikirim');
    }

    public function edit($id)
    {
        $guru = $this->userService->findUser($id);

        // Ensure guru belongs to same sekolah
        if ($guru->sekolah_id !== auth()->user()->sekolah_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit guru ini');
        }

        $this->authorize('update', $guru);

        return view('admin-sekolah.guru.edit', [
            'title' => 'Edit Guru',
            'guru' => $guru,
        ]);
    }

    public function update(UpdateUserRequest $request, $id)
    {
        $guru = $this->userService->findUser($id);

        // Ensure guru belongs to same sekolah
        if ($guru->sekolah_id !== auth()->user()->sekolah_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit guru ini');
        }

        $this->authorize('update', $guru);

        $this->userService->updateUser($id, $request->validated());

        return redirect()
            ->route('admin-sekolah.guru.index')
            ->with('success', 'Data guru berhasil diperbarui');
    }

    public function destroy($id)
    {
        $guru = $this->userService->findUser($id);

        // Ensure guru belongs to same sekolah
        if ($guru->sekolah_id !== auth()->user()->sekolah_id) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus guru ini');
        }

        $this->authorize('delete', $guru);

        try {
            $this->userService->deleteUser($id);
            return redirect()
                ->route('admin-sekolah.guru.index')
                ->with('success', 'Guru berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin-sekolah.guru.index')
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Show bulk import form
     */
    public function showImportForm()
    {
        $this->authorize('create', \App\Models\User::class);

        return view('admin-sekolah.guru.import', [
            'title' => 'Import Guru',
        ]);
    }

    /**
     * Download template for bulk import
     */
    public function downloadTemplate()
    {
        $this->authorize('create', \App\Models\User::class);

        $bulkImportService = app(\App\Services\BulkImportService::class);

        return $bulkImportService->generateGuruTemplate();
    }

    /**
     * Process bulk import
     */
    public function import(\Illuminate\Http\Request $request)
    {
        $this->authorize('create', \App\Models\User::class);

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
        $result = $bulkImportService->importGuru($fullPath, auth()->user()->sekolah_id);

        // Clean up temp file
        unlink($fullPath);

        if ($result['success'] > 0 && empty($result['errors'])) {
            return redirect()
                ->route('admin-sekolah.guru.index')
                ->with('success', "Berhasil mengimport {$result['success']} guru");
        } elseif ($result['success'] > 0 && !empty($result['errors'])) {
            return redirect()
                ->route('admin-sekolah.guru.index')
                ->with('warning', "Berhasil mengimport {$result['success']} guru, namun ada " . count($result['errors']) . " baris yang gagal")
                ->with('import_errors', $result['errors']);
        } else {
            return redirect()
                ->back()
                ->with('error', 'Import gagal')
                ->with('import_errors', $result['errors']);
        }
    }
}
