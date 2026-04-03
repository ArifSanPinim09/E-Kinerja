@extends('layouts.app')

@section('content')
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">Master KPI</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Lihat semua KPI dari seluruh sekolah (read-only)</p>
      </div>
    </div>

    <!-- Filters -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
      <form method="GET" action="{{ route('super-admin.kpi.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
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
            Cari KPI
          </label>
          <input type="text"
                 name="search"
                 id="search"
                 value="{{ $search }}"
                 placeholder="Nama KPI"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90">
        </div>

        <div class="flex items-end gap-2">
          <button type="submit"
                  class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
            Filter
          </button>
          <a href="{{ route('super-admin.kpi.index') }}"
             class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:bg-gray-800 dark:text-white/90 dark:hover:bg-gray-700">
            Reset
          </a>
        </div>
      </form>
    </div>

    <!-- Table -->
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden">
      @if($kpiList->count() > 0)
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Sekolah
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Nama KPI
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Deskripsi
                </th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Bobot (%)
                </th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                  Total Bobot Sekolah
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              @php
                $currentSekolahId = null;
              @endphp
              @foreach($kpiList as $kpi)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30">
                  <td class="px-6 py-4 whitespace-nowrap">
                    @if($currentSekolahId !== $kpi->sekolah_id)
                      <div class="text-sm font-medium text-gray-900 dark:text-white/90">
                        {{ $kpi->sekolah->nama }}
                      </div>
                      @php
                        $currentSekolahId = $kpi->sekolah_id;
                      @endphp
                    @endif
                  </td>
                  <td class="px-6 py-4">
                    <div class="text-sm font-medium text-gray-900 dark:text-white/90">{{ $kpi->nama_kpi }}</div>
                  </td>
                  <td class="px-6 py-4">
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ $kpi->deskripsi }}</div>
                  </td>
                  <td class="px-6 py-4 text-center">
                    <span class="text-sm font-medium text-gray-900 dark:text-white/90">{{ number_format($kpi->bobot, 2) }}%</span>
                  </td>
                  <td class="px-6 py-4 text-center">
                    @php
                      $totalBobot = $bobotPerSekolah[$kpi->sekolah_id] ?? 0;
                    @endphp
                    <span class="px-2 py-1 text-xs font-medium rounded-full
                      @if($totalBobot == 100) bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                      @elseif($totalBobot > 100) bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400
                      @else bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
                      @endif">
                      {{ number_format($totalBobot, 2) }}%
                    </span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-800">
          {{ $kpiList->links() }}
        </div>
      @else
        <div class="p-12 text-center">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white/90">Tidak ada data</h3>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Belum ada KPI yang terdaftar.</p>
        </div>
      @endif
    </div>

    <!-- Legend -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
      <h3 class="text-sm font-medium text-gray-900 dark:text-white/90 mb-3">Keterangan Total Bobot:</h3>
      <div class="flex flex-wrap gap-4">
        <div class="flex items-center gap-2">
          <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
            100%
          </span>
          <span class="text-sm text-gray-600 dark:text-gray-400">Lengkap (siap untuk periode aktif)</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400">
            < 100%
          </span>
          <span class="text-sm text-gray-600 dark:text-gray-400">Belum lengkap</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
            > 100%
          </span>
          <span class="text-sm text-gray-600 dark:text-gray-400">Melebihi batas (perlu penyesuaian)</span>
        </div>
      </div>
    </div>
  </div>
@endsection
