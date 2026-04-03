<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Services\UserService;
use App\Services\SekolahService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService,
        private SekolahService $sekolahService
    ) {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', \App\Models\User::class);

        $role = $request->get('role');
        $sekolahId = $request->get('sekolah_id');
        $search = $request->get('search');

        $users = $this->userService->getPaginatedUsersWithFilters($role, $sekolahId, $search, 10);
        $sekolahList = $this->sekolahService->getAllSekolah();

        return view('super-admin.users.index', [
            'title' => 'Manajemen User',
            'users' => $users,
            'sekolahList' => $sekolahList,
            'selectedRole' => $role,
            'selectedSekolah' => $sekolahId,
            'search' => $search,
        ]);
    }

    public function create()
    {
        $this->authorize('create', \App\Models\User::class);

        $sekolahList = $this->sekolahService->getAllSekolah();

        return view('super-admin.users.create', [
            'title' => 'Tambah User',
            'sekolahList' => $sekolahList,
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        $this->authorize('create', \App\Models\User::class);

        $this->userService->createUser($request->validated());

        return redirect()
            ->route('super-admin.users.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = $this->userService->findUser($id);
        $this->authorize('update', $user);

        $sekolahList = $this->sekolahService->getAllSekolah();

        return view('super-admin.users.edit', [
            'title' => 'Edit User',
            'user' => $user,
            'sekolahList' => $sekolahList,
        ]);
    }

    public function update(UpdateUserRequest $request, $id)
    {
        $user = $this->userService->findUser($id);
        $this->authorize('update', $user);

        $this->userService->updateUser($id, $request->validated());

        return redirect()
            ->route('super-admin.users.index')
            ->with('success', 'User berhasil diperbarui');
    }

    public function destroy($id)
    {
        $user = $this->userService->findUser($id);
        $this->authorize('delete', $user);

        try {
            $this->userService->deleteUser($id);
            return redirect()
                ->route('super-admin.users.index')
                ->with('success', 'User berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()
                ->route('super-admin.users.index')
                ->with('error', $e->getMessage());
        }
    }
}
