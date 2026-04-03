@extends('layouts.app')

@section('content')
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">Laporan Kinerja Guru</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Lihat dan analisis hasil evaluasi kinerja guru</p>
      </div>
      @if($selectedPeriode && $laporan)
        <div class="flex gap-2">
          <form method="POST" action="{{ route('admin-sekolah.laporan.export-pdf') }}" class="inline">
            @csrf
            <input type="hidden" name="periode_id" value="{{ $selectedPeriodeId }}">
            <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
              </svg>
              Export PDF
            </button>
          </form>
          <form method="POST" action="{{ route('admin-sekolah.laporan.export-excel') }}" class="inline">
            @csrf
            <input type="hidden" name="periode_id" value="{{ $selectedPeriodeId }}">
            <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              Export Excel
            </button>
          </form>
        </div>
      @endif
    </div>

    <!-- Periode Filter -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
      <form method="GET" action="{{ route('admin-sekolah.laporan.index') }}" class="flex gap-4">
        <div class="flex-1">
          <label for="periode_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Pilih Periode Penilaian
          </label>
          <select name="periode_id"
                  id="periode_id"
                  onchange="this.form.submit()"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90">
            <option value="">-- Pilih Periode --</option>
            @foreach($allPeriode as $periode)
              <option value="{{ $periode->id }}" {{ $selectedPeriodeId == $periode->id ? 'selected' : '' }}>
                {{ $periode->nama_periode }} ({{ $periode->tahun_ajaran }})
                @if($periode->status === 'aktif') - Aktif @endif
              </option>
            @endforeach
          </select>
        </div>
      </form>
    </div>

    @if($selectedPeriode && $laporan)
      <!-- Statistics Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Guru</p>
              <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white/90">{{ $laporan['statistics']['total_guru'] }}</p>
            </div>
            <div class="p-3 bg-blue-100 rounded-lg dark:bg-blue-900/30">
              <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Rata-rata Nilai</p>
              <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white/90">{{ $laporan['statistics']['average_nilai_akhir'] }}</p>
            </div>
            <div class="p-3 bg-green-100 rounded-lg dark:bg-green-900/30">
              <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Perlu Perbaikan</p>
              <p class="mt-2 text-3xl font-bold text-red-600 dark:text-red-400">{{ $laporan['statistics']['need_improvement']->count() }}</p>
            </div>
            <div class="p-3 bg-red-100 rounded-lg dark:bg-red-900/30">
              <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Sangat Baik</p>
              <p class="mt-2 text-3xl font-bold text-purple-600 dark:text-purple-400">{{ $laporan['statistics']['distribution']['sangat_baik'] }}</p>
            </div>
            <div class="p-3 bg-purple-100 rounded-lg dark:bg-purple-900/30">
              <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
              </svg>
            </div>
          </div>
        </div>
      </div>

      <!-- Performance Distribution Chart -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white/90 mb-4">Distribusi Performa</h3>
        <canvas id="distributionChart" height="80"></canvas>
      </div>

      <!-- Comparison with Previous Periode -->
      @if($previousPeriode && $previousLaporan)
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white/90 mb-4">Perbandingan dengan Periode Sebelumnya</h3>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
              <p class="text-sm text-gray-500 dark:text-gray-400">{{ $previousPeriode->nama_periode }}</p>
              <p class="text-2xl font-bold text-gray-900 dark:text-white/90 mt-2">{{ $previousLaporan['statistics']['average_nilai_akhir'] }}</p>
            </div>
            <div class="flex items-center justify-center">
              @php
                $diff = $laporan['statistics']['average_nilai_akhir'] - $previousLaporan['statistics']['average_nilai_akhir'];
                $isIncrease = $diff > 0;
              @endphp
              <svg class="w-8 h-8 {{ $isIncrease ? 'text-green-600' : 'text-red-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                @if($isIncrease)
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                @else
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/>
                @endif
              </svg>
              <span class="ml-2 text-xl font-bold {{ $isIncrease ? 'text-green-600' : 'text-red-600' }}">
                {{ $isIncrease ? '+' : '' }}{{ number_format($diff, 2) }}
              </span>
            </div>
            <div class="text-center">
              <p class="text-sm text-gray-500 dark:text-gray-400">{{ $selectedPeriode->nama_periode }}</p>
              <p class="text-2xl font-bold text-gray-900 dark:text-white/90 mt-2">{{ $laporan['statistics']['average_nilai_akhir'] }}</p>
            </div>
          </div>
        </div>
      @endif

      <!-- Guru Performance Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white/90">Daftar Nilai Guru</h3>
        </div>

        @if($laporan['hasil_penilaian']->count() > 0)
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead class="bg-gray-50 dark:bg-gray-800/50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Peringkat
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Nama Guru
                  </th>
                  <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Nilai Diri
                  </th>
                  <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Nilai Atasan
                  </th>
                  <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Nilai Sejawat
                  </th>
                  <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Nilai Akhir
                  </th>
                  <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Kategori
                  </th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                @foreach($laporan['hasil_penilaian'] as $index => $hasil)
                  <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30 {{ $hasil->nilai_akhir < 60 ? 'bg-red-50 dark:bg-red-900/10' : '' }}">
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                      <span class="text-sm font-bold text-gray-900 dark:text-white/90">{{ $index + 1 }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm font-medium text-gray-900 dark:text-white/90">{{ $hasil->guru->name }}</div>
                      <div class="text-xs text-gray-500 dark:text-gray-400">{{ $hasil->guru->nip }}</div>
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
                      <span class="text-sm font-bold text-gray-900 dark:text-white/90">{{ number_format($hasil->nilai_akhir, 2) }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                      @if($hasil->nilai_akhir >= 90)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300">
                          Sangat Baik
                        </span>
                      @elseif($hasil->nilai_akhir >= 75)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                          Baik
                        </span>
                      @elseif($hasil->nilai_akhir >= 60)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                          Cukup
                        </span>
                      @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                          Kurang
                        </span>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <div class="p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white/90">Tidak ada data</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
              Belum ada hasil penilaian untuk periode ini.
            </p>
          </div>
        @endif
      </div>
    @elseif($allPeriode->count() === 0)
      <div class="rounded-2xl border border-gray-200 bg-white p-12 text-center dark:border-gray-800 dark:bg-white/[0.03]">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white/90">Belum Ada Periode</h3>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Silakan buat periode penilaian terlebih dahulu.
        </p>
      </div>
    @endif
  </div>

  </div>
@endsection

@if($selectedPeriode && $laporan)
@push('scripts')
<script>
(function() {
  const chartId = 'distributionChart';
  const chartData = {
    labels: ['Sangat Baik (≥90)', 'Baik (75-89)', 'Cukup (60-74)', 'Kurang (<60)'],
    datasets: [{
      label: 'Jumlah Guru',
      data: [
        {{ $laporan['statistics']['distribution']['sangat_baik'] }},
        {{ $laporan['statistics']['distribution']['baik'] }},
        {{ $laporan['statistics']['distribution']['cukup'] }},
        {{ $laporan['statistics']['distribution']['kurang'] }}
      ],
      backgroundColor: [
        'rgba(147, 51, 234, 0.8)',
        'rgba(34, 197, 94, 0.8)',
        'rgba(234, 179, 8, 0.8)',
        'rgba(239, 68, 68, 0.8)'
      ],
      borderColor: [
        'rgb(147, 51, 234)',
        'rgb(34, 197, 94)',
        'rgb(234, 179, 8)',
        'rgb(239, 68, 68)'
      ],
      borderWidth: 1
    }]
  };

  const chartOptions = {
    responsive: true,
    maintainAspectRatio: true,
    plugins: {
      legend: {
        display: false
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        ticks: {
          stepSize: 1
        }
      }
    }
  };

  function initChart() {
    const canvas = document.getElementById(chartId);
    if (!canvas) return;

    // Destroy existing chart instance if exists
    if (window.chartInstances && window.chartInstances[chartId]) {
      window.chartInstances[chartId].destroy();
    }

    const ctx = canvas.getContext('2d');
    const chart = new Chart(ctx, {
      type: 'bar',
      data: chartData,
      options: chartOptions
    });

    // Store chart instance for cleanup
    if (!window.chartInstances) window.chartInstances = {};
    window.chartInstances[chartId] = chart;
  }

  // Initialize on DOMContentLoaded
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initChart);
  } else {
    initChart();
  }

  // Re-initialize on SPA navigation
  document.addEventListener('spa:contentLoaded', initChart);
})();
</script>
@endpush
@endif
