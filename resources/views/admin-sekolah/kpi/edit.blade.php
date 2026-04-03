@extends('layouts.app')

@section('content')
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit KPI</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Perbarui Key Performance Indicator</p>
      </div>
      <a href="{{ route('admin-sekolah.kpi.index') }}"
         class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-white/90 dark:border-gray-700 dark:hover:bg-gray-700">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
      </a>
    </div>

    <!-- Bobot Info -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
      <div class="flex items-center justify-between">
        <div>
          <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300">Total Bobot Saat Ini</h3>
          <div class="mt-1">
            <span class="text-2xl font-bold text-gray-900 dark:text-white/90">{{ number_format($totalBobot, 2) }}%</span>
            <span class="text-sm text-gray-500 dark:text-gray-400">/ 100%</span>
          </div>
        </div>
        <div class="text-right">
          <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300">Sisa Bobot Tersedia</h3>
          <div class="mt-1">
            <span class="text-2xl font-bold text-green-600 dark:text-green-400">{{ number_format($remainingBobot, 2) }}%</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Form -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] md:p-8">
      <form method="POST" action="{{ route('admin-sekolah.kpi.update', $kpi->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
          <label for="nama_kpi" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Nama KPI <span class="text-red-500">*</span>
          </label>
          <input type="text"
                 name="nama_kpi"
                 id="nama_kpi"
                 value="{{ old('nama_kpi', $kpi->nama_kpi) }}"
                 required
                 maxlength="255"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('nama_kpi') border-red-500 @enderror"
                 placeholder="Contoh: Kedisiplinan">
          @error('nama_kpi')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="deskripsi" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Deskripsi <span class="text-red-500">*</span>
          </label>
          <textarea name="deskripsi"
                    id="deskripsi"
                    rows="4"
                    required
                    maxlength="1000"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('deskripsi') border-red-500 @enderror"
                    placeholder="Jelaskan detail KPI ini">{{ old('deskripsi', $kpi->deskripsi) }}</textarea>
          @error('deskripsi')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="bobot" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Bobot (%) <span class="text-red-500">*</span>
          </label>
          <input type="number"
                 name="bobot"
                 id="bobot"
                 value="{{ old('bobot', $kpi->bobot) }}"
                 required
                 min="1"
                 max="{{ $remainingBobot }}"
                 step="0.01"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('bobot') border-red-500 @enderror"
                 placeholder="Masukkan bobot (1-{{ number_format($remainingBobot, 2) }})">
          <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
            Maksimal bobot yang dapat digunakan: {{ number_format($remainingBobot, 2) }}%
          </p>
          @error('bobot')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
          @enderror
        </div>

        <div class="flex items-center gap-3 pt-4">
          <button type="submit"
                  class="px-6 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
            Perbarui
          </button>
          <a href="{{ route('admin-sekolah.kpi.index') }}"
             class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:bg-gray-800 dark:text-white/90 dark:hover:bg-gray-700">
            Batal
          </a>
        </div>
      </form>
    </div>
  </div>
@endsection
