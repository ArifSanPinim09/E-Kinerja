@extends('layouts.app')

@section('content')
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit User</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Perbarui informasi user</p>
      </div>
      <a href="{{ route('super-admin.users.index') }}"
         class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-white/90 dark:border-gray-700 dark:hover:bg-gray-700">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
      </a>
    </div>

    <!-- Form -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] md:p-8">
      <form method="POST" action="{{ route('super-admin.users.update', $user->id) }}" class="space-y-6" id="userForm">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Nama Lengkap <span class="text-red-500">*</span>
            </label>
            <input type="text"
                   name="name"
                   id="name"
                   value="{{ old('name', $user->name) }}"
                   required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('name') border-red-500 @enderror"
                   placeholder="Masukkan nama lengkap">
            @error('name')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Email <span class="text-red-500">*</span>
            </label>
            <input type="email"
                   name="email"
                   id="email"
                   value="{{ old('email', $user->email) }}"
                   required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('email') border-red-500 @enderror"
                   placeholder="contoh@email.com">
            @error('email')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <x-form.password-field
            name="password"
            label="Password"
            placeholder="Kosongkan jika tidak ingin mengubah password"
            hint="Kosongkan jika tidak ingin mengubah password. Minimal 8 karakter jika diisi."
            :error="$errors->first('password')"
        />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Role <span class="text-red-500">*</span>
            </label>
            <select name="role"
                    id="role"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('role') border-red-500 @enderror">
              <option value="">Pilih Role</option>
              <option value="super_admin" {{ old('role', $user->role) === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
              <option value="admin_sekolah" {{ old('role', $user->role) === 'admin_sekolah' ? 'selected' : '' }}>Admin Sekolah</option>
              <option value="atasan" {{ old('role', $user->role) === 'atasan' ? 'selected' : '' }}>Atasan</option>
              <option value="guru" {{ old('role', $user->role) === 'guru' ? 'selected' : '' }}>Guru</option>
            </select>
            @error('role')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="sekolah_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Sekolah <span class="text-red-500">*</span>
            </label>
            <select name="sekolah_id"
                    id="sekolah_id"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('sekolah_id') border-red-500 @enderror">
              <option value="">Pilih Sekolah</option>
              @foreach($sekolahList as $sekolah)
                <option value="{{ $sekolah->id }}" {{ old('sekolah_id', $user->sekolah_id) == $sekolah->id ? 'selected' : '' }}>
                  {{ $sekolah->nama }}
                </option>
              @endforeach
            </select>
            @error('sekolah_id')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <div id="nipField" style="display: none;">
          <label for="nip" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            NIP <span class="text-red-500" id="nipRequired">*</span>
          </label>
          <input type="text"
                 name="nip"
                 id="nip"
                 value="{{ old('nip', $user->nip) }}"
                 maxlength="20"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('nip') border-red-500 @enderror"
                 placeholder="Format: YYYYMMDD + 6 digit (contoh: 199001011234567)">
          <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: YYYYMMDD diikuti 6 digit angka</p>
          @error('nip')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
          @enderror
        </div>

        <div id="mataPelajaranField" style="display: none;">
          <label for="mata_pelajaran" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Mata Pelajaran
          </label>
          <input type="text"
                 name="mata_pelajaran"
                 id="mata_pelajaran"
                 value="{{ old('mata_pelajaran', $user->mata_pelajaran) }}"
                 maxlength="100"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('mata_pelajaran') border-red-500 @enderror"
                 placeholder="Contoh: Matematika">
          @error('mata_pelajaran')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
          @enderror
        </div>

        <div class="flex items-center gap-3 pt-4">
          <button type="submit"
                  class="px-6 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
            Perbarui
          </button>
          <a href="{{ route('super-admin.users.index') }}"
             class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:bg-gray-800 dark:text-white/90 dark:hover:bg-gray-700">
            Batal
          </a>
        </div>
      </form>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const roleSelect = document.getElementById('role');
      const nipField = document.getElementById('nipField');
      const nipInput = document.getElementById('nip');
      const nipRequired = document.getElementById('nipRequired');
      const mataPelajaranField = document.getElementById('mataPelajaranField');

      function toggleFields() {
        const role = roleSelect.value;

        if (role === 'guru') {
          nipField.style.display = 'block';
          mataPelajaranField.style.display = 'block';
          nipInput.required = true;
          nipRequired.style.display = 'inline';
        } else {
          nipField.style.display = 'none';
          mataPelajaranField.style.display = 'none';
          nipInput.required = false;
          nipRequired.style.display = 'none';
        }
      }

      roleSelect.addEventListener('change', toggleFields);

      // Initialize on page load
      toggleFields();
    });
  </script>
@endsection
