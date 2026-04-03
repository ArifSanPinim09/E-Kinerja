@extends('layouts.app')

@section('content')
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">Import Guru</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Import data guru dari file Excel</p>
      </div>
      <a href="{{ route('admin-sekolah.guru.index') }}"
         class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:bg-gray-800 dark:text-white/90 dark:hover:bg-gray-700">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
      </a>
    </div>

    <!-- Instructions -->
    <div class="rounded-2xl border border-blue-200 bg-blue-50 p-6 dark:border-blue-800 dark:bg-blue-900/20">
      <div class="flex items-start gap-4">
        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <div>
          <h3 class="text-sm font-medium text-blue-800 dark:text-blue-300">Petunjuk Import</h3>
          <ul class="mt-2 text-sm text-blue-700 dark:text-blue-400 list-disc list-inside space-y-1">
            <li>Download template Excel terlebih dahulu</li>
            <li>Isi data guru sesuai format template (Nama, Email, NIP, Mata Pelajaran, Password)</li>
            <li>NIP harus 14 digit (format: YYYYMMDD + 6 digit)</li>
            <li>Email harus unik dan valid</li>
            <li>Password minimal 8 karakter</li>
            <li>Upload file Excel yang sudah diisi</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Download Template -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
      <h3 class="text-lg font-medium text-gray-900 dark:text-white/90 mb-4">1. Download Template</h3>
      <a href="{{ route('admin-sekolah.guru.import.template') }}"
         class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        Download Template Excel
      </a>
    </div>

    <!-- Upload Form -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
      <h3 class="text-lg font-medium text-gray-900 dark:text-white/90 mb-4">2. Upload File Excel</h3>

      <form method="POST" action="{{ route('admin-sekolah.guru.import') }}" enctype="multipart/form-data">
        @csrf

        <div class="space-y-4">
          <div>
            <label for="file" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              File Excel <span class="text-red-500">*</span>
            </label>
            <input type="file"
                   name="file"
                   id="file"
                   accept=".xlsx,.xls"
                   required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90">
            @error('file')
              <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
          </div>

          <div class="flex gap-2">
            <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
              Import Data
            </button>
            <a href="{{ route('admin-sekolah.guru.index') }}"
               class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:bg-gray-800 dark:text-white/90 dark:hover:bg-gray-700">
              Batal
            </a>
          </div>
        </div>
      </form>
    </div>

    <!-- Error Report -->
    @if(session('import_errors'))
      <div class="rounded-2xl border border-red-200 bg-red-50 p-6 dark:border-red-800 dark:bg-red-900/20">
        <h3 class="text-sm font-medium text-red-800 dark:text-red-300 mb-4">Error Report</h3>
        <div class="space-y-2">
          @foreach(session('import_errors') as $error)
            <div class="text-sm text-red-700 dark:text-red-400">
              <strong>Baris {{ $error['row'] }}:</strong>
              <ul class="list-disc list-inside ml-4">
                @foreach($error['errors'] as $msg)
                  <li>{{ $msg }}</li>
                @endforeach
              </ul>
            </div>
          @endforeach
        </div>
      </div>
    @endif
  </div>
@endsection
