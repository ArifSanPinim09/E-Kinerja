@extends('layouts.app')

@section('content')
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Guru</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Perbarui data guru</p>
      </div>
      <a href="{{ route('admin-sekolah.guru.index') }}"
         class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-white/90 dark:border-gray-700 dark:hover:bg-gray-700">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
      </a>
    </div>

    <!-- Form -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] md:p-8">
      <form method="POST" action="{{ route('admin-sekolah.guru.update', $guru->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Hidden fields for role and sekolah_id -->
        <input type="hidden" name="role" value="guru">
        <input type="hidden" name="sekolah_id" value="{{ $guru->sekolah_id }}">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Nama Lengkap <span class="text-red-500">*</span>
            </label>
            <input type="text"
                   name="name"
                   id="name"
                   value="{{ old('name', $guru->name) }}"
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
                   value="{{ old('email', $guru->email) }}"
                   required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('email') border-red-500 @enderror"
                   placeholder="contoh@email.com">
            @error('email')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="nip" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              NIP <span class="text-red-500">*</span>
            </label>
            <input type="text"
                   name="nip"
                   id="nip"
                   value="{{ old('nip', $guru->nip) }}"
                   required
                   maxlength="20"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('nip') border-red-500 @enderror"
                   placeholder="Format: YYYYMMDD + 6 digit">
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: YYYYMMDD diikuti 6 digit angka</p>
            @error('nip')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="mata_pelajaran" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Mata Pelajaran
            </label>
            <input type="text"
                   name="mata_pelajaran"
                   id="mata_pelajaran"
                   value="{{ old('mata_pelajaran', $guru->mata_pelajaran) }}"
                   maxlength="100"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('mata_pelajaran') border-red-500 @enderror"
                   placeholder="Contoh: Matematika">
            @error('mata_pelajaran')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <x-form.password-field
            name="password"
            label="Password Baru"
            placeholder="Kosongkan jika tidak ingin mengubah password"
            hint="Kosongkan jika tidak ingin mengubah password"
            :error="$errors->first('password')"
        />

        <div class="flex items-center gap-3 pt-4">
          <button type="submit"
                  class="px-6 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
            Perbarui
          </button>
          <a href="{{ route('admin-sekolah.guru.index') }}"
             class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:bg-gray-800 dark:text-white/90 dark:hover:bg-gray-700">
            Batal
          </a>
        </div>
      </form>
    </div>
  </div>
@endsection
