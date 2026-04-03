@extends('layouts.app')

@section('content')
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Periode Penilaian</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Perbarui data periode penilaian</p>
      </div>
      <a href="{{ route('admin-sekolah.periode.index') }}"
         class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-white/90 dark:border-gray-700 dark:hover:bg-gray-700">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
      </a>
    </div>

    <!-- Form -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] md:p-8">
      <form method="POST" action="{{ route('admin-sekolah.periode.update', $periode->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
          <label for="nama_periode" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Nama Periode <span class="text-red-500">*</span>
          </label>
          <input type="text"
                 name="nama_periode"
                 id="nama_periode"
                 value="{{ old('nama_periode', $periode->nama_periode) }}"
                 required
                 maxlength="255"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('nama_periode') border-red-500 @enderror"
                 placeholder="Contoh: Penilaian Semester Ganjil">
          @error('nama_periode')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="tahun_ajaran" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Tahun Ajaran <span class="text-red-500">*</span>
          </label>
          <input type="text"
                 name="tahun_ajaran"
                 id="tahun_ajaran"
                 value="{{ old('tahun_ajaran', $periode->tahun_ajaran) }}"
                 required
                 maxlength="20"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('tahun_ajaran') border-red-500 @enderror"
                 placeholder="Contoh: 2024/2025">
          @error('tahun_ajaran')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
          @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Tanggal Mulai <span class="text-red-500">*</span>
            </label>
            <input type="date"
                   name="tanggal_mulai"
                   id="tanggal_mulai"
                   value="{{ old('tanggal_mulai', $periode->tanggal_mulai->format('Y-m-d')) }}"
                   required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('tanggal_mulai') border-red-500 @enderror">
            @error('tanggal_mulai')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Tanggal Selesai <span class="text-red-500">*</span>
            </label>
            <input type="date"
                   name="tanggal_selesai"
                   id="tanggal_selesai"
                   value="{{ old('tanggal_selesai', $periode->tanggal_selesai->format('Y-m-d')) }}"
                   required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('tanggal_selesai') border-red-500 @enderror">
            @error('tanggal_selesai')
              <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <div>
          <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Status <span class="text-red-500">*</span>
          </label>
          <select name="status"
                  id="status"
                  required
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('status') border-red-500 @enderror">
            <option value="nonaktif" {{ old('status', $periode->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            <option value="aktif" {{ old('status', $periode->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
          </select>
          <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
            Pastikan total bobot KPI sudah 100% dan semua guru memiliki minimal 5 peer reviewer sebelum mengaktifkan periode
          </p>
          @error('status')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
          @enderror
        </div>

        <div class="flex items-center gap-3 pt-4">
          <button type="submit"
                  class="px-6 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
            Perbarui
          </button>
          <a href="{{ route('admin-sekolah.periode.index') }}"
             class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:bg-gray-800 dark:text-white/90 dark:hover:bg-gray-700">
            Batal
          </a>
        </div>
      </form>
    </div>
  </div>
@endsection
