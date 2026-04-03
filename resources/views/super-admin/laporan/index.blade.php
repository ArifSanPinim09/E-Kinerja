@extends('layouts.app')

@section('content')
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">Laporan Global</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Laporan kinerja guru dari seluruh sekolah</p>
      </div>
      <div class="flex gap-2">
        <form action="{{ route('super-admin.laporan.export-pdf') }}" method="POST" class="inline"
              x-data="{ loading: false }"
              @submit="loading = true; setTimeout(() => loading = false, 2000)">
          @csrf
          <input type="hidden" name="yayasan_id" value="{{ $selectedYayasan }}">
          <input type="hidden" name="sekolah_id" value="{{ $selectedSekolah }}">
          <input type="hidden" name="periode_id" value="{{ $selectedPeriode }}">
          <button type="submit"
                  :disabled="loading"
                  class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-white/90 dark:border-gray-700 dark:hover:bg-gray-700 disabled:opacity-50 disabled:cursor-not-allowed">
            <svg x-show="!loading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
            <svg x-show="loading" class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span x-text="loading ? 'Mengunduh...' : 'Export PDF'"></span>
          </button>
        </form>
        <form action="{{ route('super-admin.laporan.export-excel') }}" method="POST" class="inline"
              x-data="{ loading: false }"
              @submit="loading = true; setTimeout(() => loading = false, 2000)">
          @csrf
          <input type="hidden" name="yayasan_id" value="{{ $selectedYayasan }}">
          <input type="hidden" name="sekolah_id" value="{{ $selectedSekolah }}">
          <input type="hidden" name="periode_id" value="{{ $selectedPeriode }}">
          <button type="submit"
                  :disabled="loading"
                  class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 disabled:opacity-50 disabled:cursor-not-allowed">
            <svg x-show="!loading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <svg x-show="loading" class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span x-text="loading ? 'Mengunduh...' : 'Export Excel'"></span>
          </button>
        </form>
      </div>
    </div>

    <!-- Filters -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
      <form method="GET" action="{{ route('super-admin.laporan.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
          <label for="yayasan_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Yayasan
          </label>
          <select name="yayasan_id" id="yayasan_id"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90">
            <option value="">Semua Yayasan</option>
            @foreach($yayasanList as $yayasan)
              <option value="{{ $yayasan->id }}" {{ $selectedYayasan == $yayasan->id ? 'selected' : '' }}>
                {{ $yayasan->nama }}
              </option>
            @endforeach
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
          <label for="periode_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Periode
          </label>
          <select name="periode_id" id="periode_id"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90">
            <option value="">Semua Periode</option>
            @foreach($periodeList as $periode)
              <option value="{{ $periode->id }}" {{ $selectedPeriode == $periode->id ? 'selected' : '' }}>
                {{ $periode->nama_periode }} ({{ $periode->tahun_ajaran }})
              </option>
            @endforeach
          </select>
        </div>

        <div class="flex items-end gap-2">
          <button type="submit"
                  class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
            Filter
          </button>
          <a href="{{ route('super-admin.laporan.index') }}"
             class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:bg-gray-800 dark:text-white/90 dark:hover:bg-gray-700">
            Reset
          </a>
        </div>
      </form>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
      <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Guru</p>
            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white/90">{{ $statistics['total_guru'] }}</p>
          </div>
          <div class="p-3 bg-blue-100 rounded-lg dark:bg-blue-900/30">
            <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Rata-rata Nilai Akhir</p>
            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white/90">{{ number_format($statistics['average_nilai_akhir'], 2) }}</p>
          </div>
          <div class="p-3 bg-green-100 rounded-lg dark:bg-green-900/30">
            <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Top Performers</p>
            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white/90">{{ $statistics['top_performers']->count() }}</p>
          </div>
          <div class="p-3 bg-yellow-100 rounded-lg dark:bg-yellow-900/30">
            <svg class="w-8 h-8 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Perlu Perbaikan</p>
            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white/90">{{ $statistics['need_improvement']->count() }}</p>
          </div>
          <div class="p-3 bg-red-100 rounded-lg dark:bg-red-900/30">
            <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Performance Distribution -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
      <h3 class="text-lg font-semibold text-gray-900 dark:text-white/90 mb-4">Distribusi Performa</h3>
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="text-center p-4 bg-green-50 rounded-lg dark:bg-green-900/10">
          <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $statistics['distribution']['sangat_baik'] }}</p>
          <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Sangat Baik (90-100)</p>
        </div>
        <div class="text-center p-4 bg-blue-50 rounded-lg dark:bg-blue-900/10">
          <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $statistics['distribution']['baik'] }}</p>
          <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Baik (75-89)</p>
        </div>
        <div class="text-center p-4 bg-yellow-50 rounded-lg dark:bg-yellow-900/10">
          <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ $statistics['distribution']['cukup'] }}</p>
          <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Cukup (60-74)</p>
        </div>
        <div class="text-center p-4 bg-red-50 rounded-lg dark:bg-red-900/10">
          <p class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $statistics['distribution']['kurang'] }}</p>
          <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kurang (< 60)</p>
        </div>
      </div>
    </div>

    <!-- Top Performers -->
    @if($statistics['top_performers']->count() > 0)
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-gray-800">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white/90">Top Performers</h3>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Rank</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Nama Guru</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Sekolah</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Nilai Akhir</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              @foreach($statistics['top_performers'] as $index => $hasil)
                <tr>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span class="text-2xl">
                      @if($index === 0) 🥇
                      @elseif($index === 1) 🥈
                      @elseif($index === 2) 🥉
                      @else {{ $index + 1 }}
                      @endif
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900 dark:text-white/90">{{ $hasil->guru->name }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ $hasil->guru->sekolah->nama }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-center">
                    <span class="px-3 py-1 text-sm font-bold text-green-800 bg-green-100 rounded-full dark:bg-green-900/30 dark:text-green-400">
                      {{ number_format($hasil->nilai_akhir, 2) }}
                    </span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @endif

    <!-- Need Improvement -->
    @if($statistics['need_improvement']->count() > 0)
      <div class="rounded-2xl border border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-900/10 overflow-hidden">
        <div class="p-6 border-b border-red-200 dark:border-red-800">
          <h3 class="text-lg font-semibold text-red-900 dark:text-red-400">Guru yang Perlu Perbaikan (Nilai < 60)</h3>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-red-100 dark:bg-red-900/20">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-red-700 dark:text-red-400 uppercase">Nama Guru</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-red-700 dark:text-red-400 uppercase">Sekolah</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-red-700 dark:text-red-400 uppercase">Nilai Akhir</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-red-200 dark:divide-red-800">
              @foreach($statistics['need_improvement'] as $hasil)
                <tr>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900 dark:text-white/90">{{ $hasil->guru->name }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-600 dark:text-gray-400">{{ $hasil->guru->sekolah->nama }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-center">
                    <span class="px-3 py-1 text-sm font-bold text-red-800 bg-red-200 rounded-full dark:bg-red-900/30 dark:text-red-400">
                      {{ number_format($hasil->nilai_akhir, 2) }}
                    </span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @endif

    <!-- All Results -->
    @if($hasilPenilaian->count() > 0)
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-gray-800">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white/90">Semua Hasil Penilaian</h3>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Menampilkan {{ $hasilPenilaian->firstItem() }} - {{ $hasilPenilaian->lastItem() }} dari {{ $hasilPenilaian->total() }} hasil</p>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Nama Guru</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Sekolah</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Nilai Diri</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Nilai Atasan</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Nilai Sejawat</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Nilai Akhir</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              @foreach($hasilPenilaian as $hasil)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900 dark:text-white/90">{{ $hasil->guru->name }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ $hasil->guru->sekolah->nama }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-center">
                    <span class="text-sm text-gray-900 dark:text-white/90">{{ number_format($hasil->nilai_diri, 2) }}</span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-center">
                    <span class="text-sm text-gray-900 dark:text-white/90">{{ number_format($hasil->nilai_atasan, 2) }}</span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-center">
                    <span class="text-sm text-gray-900 dark:text-white/90">{{ number_format($hasil->nilai_sejawat, 2) }}</span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-center">
                    <span class="px-3 py-1 text-sm font-bold rounded-full
                      @if($hasil->nilai_akhir >= 90) bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                      @elseif($hasil->nilai_akhir >= 75) bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400
                      @elseif($hasil->nilai_akhir >= 60) bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
                      @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400
                      @endif">
                      {{ number_format($hasil->nilai_akhir, 2) }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-center">
                    @if($hasil->status === 'approved')
                      <span class="px-2 py-1 text-xs font-medium text-green-600 bg-green-100 rounded-full dark:bg-green-500/15 dark:text-green-500">
                        Approved
                      </span>
                    @else
                      <span class="px-2 py-1 text-xs font-medium text-yellow-600 bg-yellow-100 rounded-full dark:bg-yellow-500/15 dark:text-yellow-500">
                        Pending
                      </span>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        @if($hasilPenilaian->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between">
            <div class="flex-1 flex justify-between sm:hidden">
              @if($hasilPenilaian->onFirstPage())
                <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 border border-gray-300 cursor-not-allowed rounded-md dark:bg-gray-800 dark:border-gray-700">
                  Previous
                </span>
              @else
                <a href="{{ $hasilPenilaian->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 dark:bg-gray-800 dark:text-white dark:border-gray-700 dark:hover:bg-gray-700">
                  Previous
                </a>
              @endif

              @if($hasilPenilaian->hasMorePages())
                <a href="{{ $hasilPenilaian->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 dark:bg-gray-800 dark:text-white dark:border-gray-700 dark:hover:bg-gray-700">
                  Next
                </a>
              @else
                <span class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-400 bg-gray-100 border border-gray-300 cursor-not-allowed rounded-md dark:bg-gray-800 dark:border-gray-700">
                  Next
                </span>
              @endif
            </div>

            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
              <div>
                <p class="text-sm text-gray-700 dark:text-gray-400">
                  Menampilkan
                  <span class="font-medium">{{ $hasilPenilaian->firstItem() }}</span>
                  sampai
                  <span class="font-medium">{{ $hasilPenilaian->lastItem() }}</span>
                  dari
                  <span class="font-medium">{{ $hasilPenilaian->total() }}</span>
                  hasil
                </p>
              </div>
              <div>
                <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                  {{-- Previous Page Link --}}
                  @if($hasilPenilaian->onFirstPage())
                    <span class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-gray-100 text-sm font-medium text-gray-400 cursor-not-allowed dark:bg-gray-800 dark:border-gray-700">
                      <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                      </svg>
                    </span>
                  @else
                    <a href="{{ $hasilPenilaian->previousPageUrl() }}" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700">
                      <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                      </svg>
                    </a>
                  @endif

                  {{-- Pagination Elements --}}
                  @foreach($hasilPenilaian->getUrlRange(1, $hasilPenilaian->lastPage()) as $page => $url)
                    @if($page == $hasilPenilaian->currentPage())
                      <span class="relative inline-flex items-center px-4 py-2 border border-blue-500 bg-blue-50 text-sm font-medium text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 dark:border-blue-600">
                        {{ $page }}
                      </span>
                    @else
                      <a href="{{ $url }}" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700">
                        {{ $page }}
                      </a>
                    @endif
                  @endforeach

                  {{-- Next Page Link --}}
                  @if($hasilPenilaian->hasMorePages())
                    <a href="{{ $hasilPenilaian->nextPageUrl() }}" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700">
                      <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                      </svg>
                    </a>
                  @else
                    <span class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-gray-100 text-sm font-medium text-gray-400 cursor-not-allowed dark:bg-gray-800 dark:border-gray-700">
                      <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                      </svg>
                    </span>
                  @endif
                </nav>
              </div>
            </div>
          </div>
        </div>
        @endif
      </div>
    @else
      <div class="rounded-2xl border border-gray-200 bg-white p-12 text-center dark:border-gray-800 dark:bg-white/[0.03]">
        <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white/90">Belum Ada Data Hasil Penilaian</h3>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
          Hasil penilaian akan muncul setelah:
        </p>
        <ul class="mt-4 text-sm text-gray-600 dark:text-gray-400 space-y-2">
          <li>✓ Guru menyelesaikan penilaian diri</li>
          <li>✓ Atasan menyelesaikan penilaian guru</li>
          <li>✓ Peer reviewer menyelesaikan penilaian sejawat</li>
          <li>✓ Atasan meng-approve hasil penilaian</li>
        </ul>
        <div class="mt-6">
          <a href="{{ route('super-admin.dashboard') }}"
             class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
            Kembali ke Dashboard
          </a>
        </div>
      </div>
    @endif
  </div>
@endsection

@push('scripts')
<script>
function exportButtons() {
  return {
    exportingPdf: false,
    exportingExcel: false,

    handleExport(event, type) {
      const form = event.target;
      const formData = new FormData(form);

      // Set loading state
      if (type === 'pdf') {
        this.exportingPdf = true;
      } else {
        this.exportingExcel = true;
      }

      // Create hidden iframe for download
      const iframe = document.createElement('iframe');
      iframe.style.display = 'none';
      document.body.appendChild(iframe);

      // Submit form to iframe
      const iframeDoc = iframe.contentWindow.document;
      const iframeForm = iframeDoc.createElement('form');
      iframeForm.method = 'POST';
      iframeForm.action = form.action;

      // Add form data
      for (let [key, value] of formData.entries()) {
        const input = iframeDoc.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = value;
        iframeForm.appendChild(input);
      }

      iframeDoc.body.appendChild(iframeForm);
      iframeForm.submit();

      // Check for download completion via cookie
      const checkInterval = setInterval(() => {
        if (document.cookie.includes('download_complete=1')) {
          // Clear cookie
          document.cookie = 'download_complete=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';

          // Stop loading
          if (type === 'pdf') {
            this.exportingPdf = false;
          } else {
            this.exportingExcel = false;
          }

          // Clean up
          clearInterval(checkInterval);
          setTimeout(() => document.body.removeChild(iframe), 1000);
        }
      }, 100);

      // Fallback timeout (10 seconds)
      setTimeout(() => {
        clearInterval(checkInterval);
        if (type === 'pdf') {
          this.exportingPdf = false;
        } else {
          this.exportingExcel = false;
        }
        try {
          document.body.removeChild(iframe);
        } catch (e) {}
      }, 10000);
    }
  }
}
</script>
@endpush
