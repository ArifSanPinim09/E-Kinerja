@extends('layouts.app')

@section('content')
  <div class="grid grid-cols-12 dashboard-grid">
    <!-- Active Periode Info -->
    @if($activePeriode)
      <div class="col-span-12">
        <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Periode Penilaian Aktif</h4>
          <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div>
              <p class="dashboard-label text-gray-500 dark:text-gray-400">Nama Periode</p>
              <p class="dashboard-content-spacing dashboard-text-base font-semibold text-gray-800 dark:text-white/90">{{ $activePeriode->nama_periode }}</p>
            </div>
            <div>
              <p class="dashboard-label text-gray-500 dark:text-gray-400">Tahun Ajaran</p>
              <p class="dashboard-content-spacing dashboard-text-base font-semibold text-gray-800 dark:text-white/90">{{ $activePeriode->tahun_ajaran }}</p>
            </div>
            <div>
              <p class="dashboard-label text-gray-500 dark:text-gray-400">Deadline</p>
              <p class="dashboard-content-spacing dashboard-text-base font-semibold text-gray-800 dark:text-white/90">{{ $activePeriode->tanggal_selesai->format('d M Y') }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Status Cards Row -->
      <div class="col-span-12 lg:col-span-4">
        <!-- Deadline Countdown -->
        <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Sisa Waktu</h4>
          <div class="text-center">
            @if($deadlineInfo['is_overdue'])
              <div class="dashboard-alert flex items-center justify-center bg-red-50 rounded-lg dark:bg-red-500/10">
                <svg class="text-red-600 dark:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="dashboard-text-md font-semibold text-red-600 dark:text-red-500">Periode Telah Berakhir</span>
              </div>
            @else
              <div class="mb-3">
                <span class="dashboard-large-number font-bold text-gray-800 dark:text-white/90">{{ $deadlineInfo['days_remaining'] }}</span>
                <p class="dashboard-text-md text-gray-500 dark:text-gray-400 mt-1">Hari Tersisa</p>
              </div>
              @if($deadlineInfo['days_remaining'] <= 7)
                <div class="dashboard-alert flex items-center justify-center bg-yellow-50 rounded-lg dark:bg-yellow-500/10">
                  <svg class="text-yellow-600 dark:text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                  </svg>
                  <span class="dashboard-alert-text font-medium text-yellow-600 dark:text-yellow-500">Deadline segera berakhir!</span>
                </div>
              @endif
            @endif
          </div>
        </div>
      </div>

      <!-- Penilaian Diri Status -->
      <div class="col-span-12 lg:col-span-4">
        <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Penilaian Diri</h4>
          <div class="text-center">
            @if($penilaianDiriStatus === 'submitted')
              <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center mx-auto bg-green-100 rounded-full dark:bg-green-800 mb-3">
                <svg class="text-green-600 dark:text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
              </div>
              <p class="dashboard-text-md font-semibold text-gray-800 dark:text-white/90">Sudah Di-submit</p>
              <p class="dashboard-label text-gray-500 dark:text-gray-400 mt-1">Penilaian diri Anda telah berhasil di-submit</p>
            @elseif($penilaianDiriStatus === 'draft')
              <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center mx-auto bg-yellow-100 rounded-full dark:bg-yellow-800 mb-3">
                <svg class="text-yellow-600 dark:text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
              </div>
              <p class="dashboard-text-md font-semibold text-gray-800 dark:text-white/90">Draft Tersimpan</p>
              <p class="dashboard-label text-gray-500 dark:text-gray-400 mt-1">Lanjutkan penilaian diri Anda</p>
              <a href="{{ route('guru.penilaian-diri.index') }}" class="mt-2 inline-block px-3 py-1.5 dashboard-text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                Lanjutkan
              </a>
            @else
              <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center mx-auto bg-red-100 rounded-full dark:bg-red-800 mb-3">
                <svg class="text-red-600 dark:text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <p class="dashboard-text-md font-semibold text-gray-800 dark:text-white/90">Belum Dimulai</p>
              <p class="dashboard-label text-gray-500 dark:text-gray-400 mt-1">Segera mulai penilaian diri Anda</p>
              <a href="{{ route('guru.penilaian-diri.index') }}" class="mt-2 inline-block px-3 py-1.5 dashboard-text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                Mulai Sekarang
              </a>
            @endif
          </div>
        </div>
      </div>

      <!-- Peer Review Progress -->
      <div class="col-span-12 lg:col-span-4">
        <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Penilaian Sejawat</h4>
          <div class="text-center">
            <div class="mb-3">
              <span class="dashboard-large-number font-bold text-gray-800 dark:text-white/90">{{ $peerReviewProgress['completed'] }}</span>
              <span class="dashboard-metric-value text-gray-500 dark:text-gray-400">/ {{ $peerReviewProgress['total'] }}</span>
              <p class="dashboard-label text-gray-500 dark:text-gray-400 mt-1">Penilaian Selesai</p>
            </div>
            @if($peerReviewProgress['total'] > 0)
              <div class="w-full bg-gray-200 rounded-full dashboard-progress-bar mb-3 dark:bg-gray-700">
                <div class="bg-blue-600 dashboard-progress-bar rounded-full transition-all duration-300" style="width: {{ round(($peerReviewProgress['completed'] / $peerReviewProgress['total']) * 100, 2) }}%"></div>
              </div>
              @if($peerReviewProgress['completed'] < $peerReviewProgress['total'])
                <a href="{{ route('guru.penilaian-sejawat.index') }}" class="inline-block px-3 py-1.5 dashboard-text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                  Lanjutkan Penilaian
                </a>
              @else
                <div class="dashboard-alert flex items-center justify-center bg-green-50 rounded-lg dark:bg-green-500/10">
                  <svg class="text-green-600 dark:text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
                  <span class="dashboard-alert-text font-medium text-green-600 dark:text-green-500">Semua penilaian selesai!</span>
                </div>
              @endif
            @else
              <p class="dashboard-label text-gray-500 dark:text-gray-400">Tidak ada penugasan peer review</p>
            @endif
          </div>
        </div>
      </div>

      <!-- Hasil Penilaian -->
      @if($hasilPenilaian)
        <div class="col-span-12">
          <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Hasil Penilaian Kinerja</h4>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-4">
              <div class="text-center p-3 bg-blue-50 rounded-lg dark:bg-blue-500/10">
                <p class="dashboard-label text-gray-500 dark:text-gray-400">Nilai Akhir</p>
                <p class="dashboard-metric-value font-bold text-blue-600 dark:text-blue-500 mt-1">{{ number_format($hasilPenilaian->nilai_akhir, 2) }}</p>
              </div>
              <div class="text-center p-3 bg-gray-50 rounded-lg dark:bg-gray-800">
                <p class="dashboard-label text-gray-500 dark:text-gray-400">Penilaian Diri (20%)</p>
                <p class="dashboard-text-md font-bold text-gray-800 dark:text-white/90 mt-1">{{ number_format($hasilPenilaian->nilai_diri, 2) }}</p>
              </div>
              <div class="text-center p-3 bg-gray-50 rounded-lg dark:bg-gray-800">
                <p class="dashboard-label text-gray-500 dark:text-gray-400">Penilaian Atasan (50%)</p>
                <p class="dashboard-text-md font-bold text-gray-800 dark:text-white/90 mt-1">{{ number_format($hasilPenilaian->nilai_atasan, 2) }}</p>
              </div>
              <div class="text-center p-3 bg-gray-50 rounded-lg dark:bg-gray-800">
                <p class="dashboard-label text-gray-500 dark:text-gray-400">Penilaian Sejawat (30%)</p>
                <p class="dashboard-text-md font-bold text-gray-800 dark:text-white/90 mt-1">{{ number_format($hasilPenilaian->nilai_sejawat, 2) }}</p>
              </div>
            </div>
            <div class="mt-3 text-center">
              <a href="{{ route('guru.hasil-penilaian.index') }}" class="inline-block px-3 py-1.5 dashboard-text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                Lihat Detail Hasil
              </a>
            </div>
          </div>
        </div>
      @endif

      <!-- Performance History Chart -->
      @if(count($performanceHistory) > 0)
        <div class="col-span-12">
          <div class="dashboard-card dashboard-chart-container border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Riwayat Kinerja</h4>
            <x-charts.line-chart
              id="performanceChart"
              :labels="array_column($performanceHistory, 'periode')"
              :datasets="[
                [
                  'label' => 'Nilai Akhir',
                  'data' => array_column($performanceHistory, 'nilai_akhir'),
                  'borderColor' => 'rgba(59, 130, 246, 1)',
                  'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                  'tension' => 0.4,
                  'fill' => true,
                  'borderWidth' => 2
                ]
              ]"
              height="250"
            />
          </div>
        </div>
      @endif

      <!-- Quick Actions -->
      <div class="col-span-12">
        <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Aksi Cepat</h4>
          <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <a href="{{ route('guru.penilaian-diri.index') }}" class="dashboard-action-card flex items-center border border-gray-200 rounded-lg hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-white/[0.02] transition-colors">
              <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center bg-blue-100 rounded-lg dark:bg-blue-800">
                <svg class="text-blue-600 dark:text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
              </div>
              <div>
                <p class="dashboard-action-card-title text-gray-800 dark:text-white/90">Penilaian Diri</p>
                <p class="dashboard-action-card-subtitle text-gray-500 dark:text-gray-400">Evaluasi kinerja Anda</p>
              </div>
            </a>

            <a href="{{ route('guru.penilaian-sejawat.index') }}" class="dashboard-action-card flex items-center border border-gray-200 rounded-lg hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-white/[0.02] transition-colors">
              <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center bg-green-100 rounded-lg dark:bg-green-800">
                <svg class="text-green-600 dark:text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
              </div>
              <div>
                <p class="dashboard-action-card-title text-gray-800 dark:text-white/90">Penilaian Sejawat</p>
                <p class="dashboard-action-card-subtitle text-gray-500 dark:text-gray-400">Nilai rekan sejawat</p>
              </div>
            </a>

            <a href="{{ route('guru.hasil-penilaian.index') }}" class="dashboard-action-card flex items-center border border-gray-200 rounded-lg hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-white/[0.02] transition-colors">
              <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center bg-purple-100 rounded-lg dark:bg-purple-800">
                <svg class="text-purple-600 dark:text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
              </div>
              <div>
                <p class="dashboard-action-card-title text-gray-800 dark:text-white/90">Hasil Penilaian</p>
                <p class="dashboard-action-card-subtitle text-gray-500 dark:text-gray-400">Lihat hasil evaluasi</p>
              </div>
            </a>
          </div>
        </div>
      </div>

    @else
      <!-- No Active Periode -->
      <div class="col-span-12">
        <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <div class="dashboard-alert flex items-center bg-red-50 rounded-lg dark:bg-red-500/10">
            <svg class="text-red-600 dark:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="dashboard-alert-text font-medium text-red-600 dark:text-red-500">Tidak ada periode penilaian aktif. Hubungi Admin Sekolah untuk informasi lebih lanjut.</span>
          </div>
        </div>
      </div>
    @endif
  </div>
@endsection

@if(count($performanceHistory) > 0)
@push('scripts')
<script>
(function() {
    const chartId = 'performanceChart';
    const chartData = {
        labels: {!! json_encode(array_column($performanceHistory, 'periode')) !!},
        datasets: [{
            label: 'Nilai Akhir',
            data: {!! json_encode(array_column($performanceHistory, 'nilai_akhir')) !!},
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true
        }]
    };

    const chartOptions = {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Nilai: ' + context.parsed.y.toFixed(2);
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value;
                    }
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
            type: 'line',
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
