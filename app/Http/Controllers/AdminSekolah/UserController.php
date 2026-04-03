<?php

namespace App\Http\Controllers\AdminSekolah;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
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

        // Only show atasan users
        $users = $this->userService->getUsersByRoleAndSekolah('atasan', $sekolahId, $search, 10);

        return view('admin-sekolah.users.index', [
            'title' => 'Manajemen User Atasan',
            'users' => $users,
            'search' => $search,
        ]);
    }

    public function create()
    {
        $this->authorize('create', \App\Models\User::class);

        return view('admin-sekolah.users.create', [
            'title' => 'Tambah User Atasan',
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        $this->authorize('create', \App\Models\User::class);

        $data = $request->validated();

        // Prevent creation of super_admin or admin_sekolah roles
        if (in_array($data['role'], ['super_admin', 'admin_sekolah'])) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Anda tidak memiliki akses untuk membuat user dengan role tersebut');
        }

        // Auto-scope to current sekolah_id
        $data['sekolah_id'] = auth()->user()->sekolah_id;

        $this->userService->createUser($data);

        return redirect()
            ->route('admin-sekolah.users.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = $this->userService->findUser($id);

        // Ensure user belongs to same sekolah
        if ($user->sekolah_id !== auth()->user()->sekolah_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit user ini');
        }

        // Prevent editing super_admin or admin_sekolah
        if (in_array($user->role, ['super_admin', 'admin_sekolah'])) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit user dengan role tersebut');
        }

        $this->authorize('update', $user);

        return view('admin-sekolah.users.edit', [
            'title' => 'Edit User Atasan',
            'user' => $user,
        ]);
    }

    public function update(UpdateUserRequest $request, $id)
    {
        $user = $this->userService->findUser($id);

        // Ensure user belongs to same sekolah
        if ($user->sekolah_id !== auth()->user()->sekolah_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit user ini');
        }

        // Prevent editing super_admin or admin_sekolah
        if (in_array($user->role, ['super_admin', 'admin_sekolah'])) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit user dengan role tersebut');
        }

        $this->authorize('update', $user);

        $data = $request->validated();

        // Prevent role change to super_admin or admin_sekolah
        if (isset($data['role']) && in_array($data['role'], ['super_admin', 'admin_sekolah'])) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Anda tidak memiliki akses untuk mengubah role ke super_admin atau admin_sekolah');
        }

        $this->userService->updateUser($id, $data);

        return redirect()
            ->route('admin-sekolah.users.index')
            ->with('success', 'User berhasil diperbarui');
    }

    public function destroy($id)
    {
        $user = $this->userService->findUser($id);

        // Ensure user belongs to same sekolah
        if ($user->sekolah_id !== auth()->user()->sekolah_id) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus user ini');
        }

        // Prevent deleting super_admin or admin_sekolah
        if (in_array($user->role, ['super_admin', 'admin_sekolah'])) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus user dengan role tersebut');
        }

        $this->authorize('delete', $user);

        try {
            $this->userService->deleteUser($id);
            return redirect()
                ->route('admin-sekolah.users.index')
                ->with('success', 'User berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin-sekolah.users.index')
                ->with('error', $e->getMessage());
        }
    }
}
