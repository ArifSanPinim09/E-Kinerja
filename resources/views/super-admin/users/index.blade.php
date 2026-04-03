@extends('layouts.app')

@section('content')
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">Manajemen User</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kelola semua user di sistem</p>
      </div>
      <a href="{{ route('super-admin.users.create') }}"
         class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah User
      </a>
    </div>

    <!-- Filters -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
      <form method="GET" action="{{ route('super-admin.users.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
          <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Role
          </label>
          <select name="role" id="role"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90">
            <option value="">Semua Role</option>
            <option value="super_admin" {{ $selectedRole === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
            <option value="admin_sekolah" {{ $selectedRole === 'admin_sekolah' ? 'selected' : '' }}>Admin Sekolah</option>
            <option value="atasan" {{ $selectedRole === 'atasan' ? 'selected' : '' }}>Atasan</option>
            <option value="guru" {{ $selectedRole === 'guru' ? 'selected' : '' }}>Guru</option>
          </select>
        </div>

        <div>
          <label for="sekolah_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Sekolah
          </label>
          <select name="sekolah_id" id="sekolah_id"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90">
            <option value="">Semua Sekolah</option>
            @foreach($sekolahList as $sekolah)
              <option value="{{ $sekolah->id }}" {{ $selectedSekolah == $sekolah->id ? 'selected' : '' }}>
                {{ $sekolah->nama }}
              </option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Cari
          </label>
          <input type="text"
                 name="search"
                 id="search"
                 value="{{ $search }}"
                 placeholder="Nama, email, atau NIP"
                 data-search-debounce="500"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90">
        </div>

        <div class="flex items-end gap-2">
          <button type="submit"
                  class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
            Filter
          </button>
          <a href="{{ route('super-admin.users.index') }}"
             class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:bg-gray-800 dark:text-white/90 dark:hover:bg-gray-700">
            Reset
          </a>
        </div>
      </form>
    </div>

    <!-- Table -->
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden">
      @if($users->count() > 0)
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Nama
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Email
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Role
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  NIP
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Sekolah
                </th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Aksi
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              @foreach($users as $user)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900 dark:text-white/90" data-highlight-search>{{ $user->name }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-500 dark:text-gray-400" data-highlight-search>{{ $user->email }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs font-medium rounded-full
                      @if($user->role === 'super_admin') bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400
                      @elseif($user->role === 'admin_sekolah') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400
                      @elseif($user->role === 'atasan') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                      @else bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400
                      @endif">
                      {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-500 dark:text-gray-400" data-highlight-search>{{ $user->nip ?? '-' }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ $user->sekolah->nama ?? '-' }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex items-center justify-end gap-2">
                      <a href="{{ route('super-admin.users.edit', $user->id) }}"
                         class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                        Edit
                      </a>
                      <form method="POST" action="{{ route('super-admin.users.destroy', $user->id) }}"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                          Hapus
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-800">
          {{ $users->appends(request()->query())->links() }}
        </div>
      @else
        <div class="p-12 text-center">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white/90">Tidak ada data ditemukan</h3>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            @if($search || $selectedRole || $selectedSekolah)
              Tidak ada user yang sesuai dengan kriteria pencarian. Coba ubah filter atau kata kunci pencarian.
            @else
              Belum ada user yang terdaftar. Klik tombol "Tambah User" untuk memulai.
            @endif
          </p>
        </div>
      @endif
    </div>
  </div>
@endsection
