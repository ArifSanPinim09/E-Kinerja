@extends('layouts.app')

@section('content')
  <div class="grid grid-cols-12 dashboard-grid">
    <!-- Metric Cards -->
    <div class="col-span-12">
      <div class="dashboard-metrics-grid">
        <!-- Total Guru Card -->
        <div class="dashboard-card dashboard-metric-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center bg-blue-100 dark:bg-blue-800">
            <svg class="stroke-blue-800 dark:stroke-white/90" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H5C3.93913 15 2.92172 15.4214 2.17157 16.1716C1.42143 16.9217 1 17.9391 1 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M9 11C11.2091 11 13 9.20914 13 7C13 4.79086 11.2091 3 9 3C6.79086 3 5 4.79086 5 7C5 9.20914 6.79086 11 9 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div class="dashboard-content-spacing">
            <span class="dashboard-label text-gray-500 dark:text-gray-400">Total Guru</span>
            <h4 class="dashboard-metric-value font-bold text-gray-800 dark:text-white/90">{{ $totalGuru }}</h4>
          </div>
        </div>

        <!-- Total Atasan Card -->
        <div class="dashboard-card dashboard-metric-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center bg-green-100 dark:bg-green-800">
            <svg class="stroke-green-800 dark:stroke-white/90" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div class="dashboard-content-spacing">
            <span class="dashboard-label text-gray-500 dark:text-gray-400">Total Atasan</span>
            <h4 class="dashboard-metric-value font-bold text-gray-800 dark:text-white/90">{{ $totalAtasan }}</h4>
          </div>
        </div>

        <!-- Active Periode Card -->
        <div class="dashboard-card dashboard-metric-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center bg-purple-100 dark:bg-purple-800">
            <svg class="stroke-purple-800 dark:stroke-white/90" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <line x1="16" y1="2" x2="16" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <line x1="8" y1="2" x2="8" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <line x1="3" y1="10" x2="21" y2="10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div class="dashboard-content-spacing">
            <span class="dashboard-label text-gray-500 dark:text-gray-400">Periode Aktif</span>
            <h4 class="dashboard-metric-value font-bold text-gray-800 dark:text-white/90">
              {{ $activePeriode ? '1' : '0' }}
            </h4>
          </div>
        </div>
      </div>
    </div>

    <!-- KPI Bobot Status -->
    <div class="col-span-12 lg:col-span-6">
      <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Status KPI</h4>
        <div class="dashboard-space-y-compact">
          <div class="flex items-center justify-between">
            <span class="dashboard-label text-gray-500 dark:text-gray-400">Total Bobot KPI</span>
            <span class="dashboard-text-base font-semibold text-gray-800 dark:text-white/90">{{ $totalBobot }}%</span>
          </div>

          @if($kpiBobotComplete)
            <div class="dashboard-alert flex items-center bg-green-50 rounded-lg dark:bg-green-500/10">
              <svg class="text-green-600 dark:text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <span class="dashboard-alert-text font-medium text-green-600 dark:text-green-500">Total bobot KPI sudah 100%</span>
            </div>
          @else
            <div class="dashboard-alert flex items-center bg-yellow-50 rounded-lg dark:bg-yellow-500/10">
              <svg class="text-yellow-600 dark:text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
              </svg>
              <span class="dashboard-alert-text font-medium text-yellow-600 dark:text-yellow-500">Total bobot KPI harus 100% (saat ini: {{ $totalBobot }}%)</span>
            </div>
          @endif

          @if(!$activePeriode)
            <div class="dashboard-alert flex items-center bg-red-50 rounded-lg dark:bg-red-500/10">
              <svg class="text-red-600 dark:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <span class="dashboard-alert-text font-medium text-red-600 dark:text-red-500">Tidak ada periode penilaian aktif</span>
            </div>
          @endif
        </div>
      </div>
    </div>

    <!-- Peer Assignment Status -->
    <div class="col-span-12 lg:col-span-6">
      <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Status Peer Assignment</h4>
        <div class="dashboard-space-y-compact">
          <div class="flex items-center justify-between">
            <span class="dashboard-label text-gray-500 dark:text-gray-400">Guru dengan Peer Lengkap</span>
            <span class="dashboard-text-base font-semibold text-gray-800 dark:text-white/90">
              {{ $peerAssignmentStatus['assigned'] }} / {{ $peerAssignmentStatus['total_guru'] }}
            </span>
          </div>

          <div class="w-full bg-gray-200 rounded-full dashboard-progress-bar dark:bg-gray-700">
            <div class="bg-blue-600 dashboard-progress-bar rounded-full" style="width: {{ $peerAssignmentStatus['percentage'] }}%"></div>
          </div>

          <div class="text-center">
            <span class="dashboard-metric-value font-bold text-gray-800 dark:text-white/90">{{ $peerAssignmentStatus['percentage'] }}%</span>
            <p class="dashboard-label text-gray-500 dark:text-gray-400">Completion Rate</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Penilaian Progress -->
    @if($activePeriode && $penilaianProgress)
      <div class="col-span-12 lg:col-span-7">
        <div class="dashboard-card dashboard-chart-container border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Progress Penilaian</h4>

          <div>
            <x-charts.doughnut-chart
              id="penilaianProgressChart"
              :labels="['Selesai', 'Belum Selesai']"
              :data="[$penilaianProgress['completed'], $penilaianProgress['total_guru'] - $penilaianProgress['completed']]"
              :backgroundColor="[
                'rgba(16, 185, 129, 0.8)',
                'rgba(239, 68, 68, 0.8)'
              ]"
              height="220"
            />
          </div>

        </div>
      </div>

      <!-- Guru Incomplete List -->
      <div class="col-span-12 lg:col-span-5">
        <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <h5 class="dashboard-section-title font-semibold text-gray-800 dark:text-white/90">Guru Belum Lengkap</h5>
          @if($guruIncomplete->count() > 0)
              <div class="overflow-x-auto dashboard-scrollable">
                <table class="w-full dashboard-table">
                  <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-800">
                      <th class="text-left font-medium text-gray-500 dark:text-gray-400">Nama</th>
                      <th class="text-left font-medium text-gray-500 dark:text-gray-400">NIP</th>
                      <th class="text-center font-medium text-gray-500 dark:text-gray-400">Diri</th>
                      <th class="text-center font-medium text-gray-500 dark:text-gray-400">Atasan</th>
                      <th class="text-center font-medium text-gray-500 dark:text-gray-400">Peer</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @foreach($guruIncomplete as $guru)
                      <tr>
                        <td class="text-gray-800 dark:text-white/90">{{ $guru['nama'] }}</td>
                        <td class="text-gray-500 dark:text-gray-400">{{ $guru['nip'] }}</td>
                        <td class="text-center">
                          @if($guru['penilaian_diri'] === 'submitted')
                            <span class="dashboard-badge text-green-600 bg-green-100 rounded-full dark:bg-green-500/15 dark:text-green-500">
                              ✓
                            </span>
                          @else
                            <span class="dashboard-badge text-yellow-600 bg-yellow-100 rounded-full dark:bg-yellow-500/15 dark:text-yellow-500">
                              -
                            </span>
                          @endif
                        </td>
                        <td class="text-center">
                          @if($guru['penilaian_atasan'] === 'submitted')
                            <span class="dashboard-badge text-green-600 bg-green-100 rounded-full dark:bg-green-500/15 dark:text-green-500">
                              ✓
                            </span>
                          @else
                            <span class="dashboard-badge text-yellow-600 bg-yellow-100 rounded-full dark:bg-yellow-500/15 dark:text-yellow-500">
                              -
                            </span>
                          @endif
                        </td>
                        <td class="text-center text-gray-800 dark:text-white/90">
                          {{ $guru['peer_review'] }}
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
          @else
            <div class="py-6 text-center">
              <p class="dashboard-label text-gray-500 dark:text-gray-400">Semua guru sudah menyelesaikan penilaian</p>
            </div>
          @endif
        </div>
      </div>
    @endif

    <!-- Active Periode Info -->
    @if($activePeriode)
      <div class="col-span-12">
        <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Periode Penilaian Aktif</h4>
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 dashboard-gap-compact">
            <div>
              <p class="dashboard-label text-gray-500 dark:text-gray-400">Nama Periode</p>
              <p class="dashboard-content-spacing dashboard-text-base font-semibold text-gray-800 dark:text-white/90">{{ $activePeriode->nama_periode }}</p>
            </div>
            <div>
              <p class="dashboard-label text-gray-500 dark:text-gray-400">Tahun Ajaran</p>
              <p class="dashboard-content-spacing dashboard-text-base font-semibold text-gray-800 dark:text-white/90">{{ $activePeriode->tahun_ajaran }}</p>
            </div>
            <div>
              <p class="dashboard-label text-gray-500 dark:text-gray-400">Tanggal Mulai</p>
              <p class="dashboard-content-spacing dashboard-text-base font-semibold text-gray-800 dark:text-white/90">{{ $activePeriode->tanggal_mulai->format('d M Y') }}</p>
            </div>
            <div>
              <p class="dashboard-label text-gray-500 dark:text-gray-400">Tanggal Selesai</p>
              <p class="dashboard-content-spacing dashboard-text-base font-semibold text-gray-800 dark:text-white/90">{{ $activePeriode->tanggal_selesai->format('d M Y') }}</p>
            </div>
          </div>
        </div>
      </div>
    @endif
  </div>
@endsection
