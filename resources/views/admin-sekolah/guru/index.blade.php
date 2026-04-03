@extends('layouts.app')

@section('content')
  <!-- Simple Print Header -->
  <div class="print-only print-header" style="display: none;">
    <h1>DAFTAR GURU</h1>
    <p>{{ auth()->user()->sekolah->nama ?? 'Nama Sekolah' }}</p>
    <p>Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
  </div>

  <div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">Manajemen Guru</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kelola data guru di sekolah Anda</p>
      </div>
      <div class="flex flex-col sm:flex-row gap-2">
        <a href="{{ route('admin-sekolah.guru.import.form') }}"
           class="btn-touch inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:bg-gray-800 dark:text-white/90 dark:hover:bg-gray-700"
           aria-label="Import data guru dari Excel">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
          </svg>
          <span>Import Excel</span>
        </a>
        <a href="{{ route('admin-sekolah.guru.create') }}"
           class="btn-touch inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
           aria-label="Tambah guru baru">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          <span>Tambah Guru</span>
        </a>
      </div>
    </div>

    <!-- Search -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
      <form method="GET" action="{{ route('admin-sekolah.guru.index') }}" class="flex flex-col md:flex-row gap-4" role="search">
        <div class="flex-1">
          <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Cari Guru
            <x-ui.help-icon tooltip="Masukkan nama atau NIP guru untuk mencari" />
          </label>
          <input type="text"
                 name="search"
                 id="search"
                 value="{{ $search }}"
                 placeholder="Cari berdasarkan nama atau NIP"
                 data-search-debounce="500"
                 aria-label="Cari guru berdasarkan nama atau NIP"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90">
          <x-ui.help-text>Ketik minimal 3 karakter untuk memulai pencarian</x-ui.help-text>
        </div>

        <div class="flex items-end gap-2">
          <button type="submit"
                  class="btn-sm-touch px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                  aria-label="Cari guru">
            Cari
          </button>
          <a href="{{ route('admin-sekolah.guru.index') }}"
             class="btn-sm-touch px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:bg-gray-800 dark:text-white/90 dark:hover:bg-gray-700"
             aria-label="Reset pencarian">
            Reset
          </a>
        </div>
      </form>
    </div>

    <!-- Table -->
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden">
      @if($guru->count() > 0)
        <!-- Print Meta Info -->
        <div class="print-only print-meta" style="display: none;">
          <div class="print-meta-item">
            <span class="print-meta-label">Total Guru:</span>
            <span>{{ $guru->total() }} orang</span>
          </div>
          @if($search)
            <div class="print-meta-item">
              <span class="print-meta-label">Filter Pencarian:</span>
              <span>"{{ $search }}"</span>
            </div>
          @endif
        </div>

        <!-- Screen Table -->
        <div class="no-print">
          <x-ui.responsive-table caption="Daftar guru di sekolah">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Nama
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  NIP
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider hide-mobile">
                  Email
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider hide-mobile">
                  Mata Pelajaran
                </th>
                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Aksi
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              @foreach($guru as $g)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900 dark:text-white/90" data-highlight-search>{{ $g->name }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-500 dark:text-gray-400" data-highlight-search>{{ $g->nip }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap hide-mobile">
                    <div class="text-sm text-gray-500 dark:text-gray-400" data-highlight-search>{{ $g->email }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap hide-mobile">
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ $g->mata_pelajaran ?? '-' }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex items-center justify-end gap-2">
                      <a href="{{ route('admin-sekolah.guru.edit', $g->id) }}"
                         class="touch-target text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300"
                         aria-label="Edit data {{ $g->name }}">
                        Edit
                      </a>
                      <form method="POST" action="{{ route('admin-sekolah.guru.destroy', $g->id) }}"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus guru ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="touch-target text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300"
                                aria-label="Hapus data {{ $g->name }}">
                          Hapus
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </x-ui.responsive-table>
        </div>

        <!-- Print Table -->
        <table class="print-only print-table" style="display: none;">
          <thead>
            <tr>
              <th class="print-number">No</th>
              <th>Nama Lengkap</th>
              <th>NIP</th>
              <th>Email</th>
              <th>Mata Pelajaran</th>
            </tr>
          </thead>
          <tbody>
            @foreach($guru as $index => $g)
              <tr>
                <td class="print-number">{{ $index + 1 }}</td>
                <td>{{ $g->name }}</td>
                <td>{{ $g->nip }}</td>
                <td>{{ $g->email }}</td>
                <td>{{ $g->mata_pelajaran ?? '-' }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>

        <!-- Print Signature -->
        <div class="print-only print-signature" style="display: none;">
          <div style="text-align: right; margin-top: 40px;">
            <p>{{ auth()->user()->sekolah->kota ?? 'Kota' }}, {{ now()->format('d F Y') }}</p>
            <p style="margin-top: 5px;">Kepala Sekolah,</p>
            <div style="margin-top: 80px; border-top: 1px solid #000; display: inline-block; min-width: 200px; padding-top: 5px;">
              <p style="font-weight: bold;">( _________________________ )</p>
              <p style="font-size: 9pt; margin-top: 3px;">NIP. _________________________</p>
            </div>
          </div>
        </div>

        <!-- Pagination -->
        <nav class="px-6 py-4 border-t border-gray-200 dark:border-gray-800" aria-label="Pagination">
          {{ $guru->appends(request()->query())->links() }}
        </nav>
      @else
        <x-empty-state>
          <x-slot name="icon">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
          </x-slot>
          <x-slot name="title">Tidak ada data ditemukan</x-slot>
          <x-slot name="description">
            @if($search)
              Tidak ada guru yang ditemukan dengan kata kunci "{{ $search }}". Coba ubah kata kunci pencarian.
            @else
              Belum ada guru yang terdaftar. Klik tombol "Tambah Guru" untuk memulai.
            @endif
          </x-slot>
        </x-empty-state>
      @endif
    </div>

    <!-- Print Button -->
    <div class="flex justify-end no-print">
      <x-ui.print-button text="Cetak Daftar Guru" />
    </div>
  </div>
@endsection
