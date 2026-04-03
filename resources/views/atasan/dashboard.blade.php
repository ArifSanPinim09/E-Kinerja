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

        <!-- Pending Penilaian Card -->
        <div class="dashboard-card dashboard-metric-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center bg-yellow-100 dark:bg-yellow-800">
            <svg class="stroke-yellow-800 dark:stroke-white/90" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 8V12L15 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/>
            </svg>
          </div>
          <div class="dashboard-content-spacing">
            <span class="dashboard-label text-gray-500 dark:text-gray-400">Penilaian Pending</span>
            <h4 class="dashboard-metric-value font-bold text-gray-800 dark:text-white/90">{{ $pendingPenilaian }}</h4>
          </div>
        </div>

        <!-- Completed Penilaian Card -->
        <div class="dashboard-card dashboard-metric-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center bg-green-100 dark:bg-green-800">
            <svg class="stroke-green-800 dark:stroke-white/90" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9 12L11 14L15 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/>
            </svg>
          </div>
          <div class="dashboard-content-spacing">
            <span class="dashboard-label text-gray-500 dark:text-gray-400">Penilaian Selesai</span>
            <h4 class="dashboard-metric-value font-bold text-gray-800 dark:text-white/90">{{ $completedPenilaian }}</h4>
          </div>
        </div>
      </div>
    </div>

    <!-- Active Periode Info with Deadline -->
    @if($activePeriode)
      <div class="col-span-12 lg:col-span-7">
        <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Periode Penilaian Aktif</h4>
          <div class="grid grid-cols-1 sm:grid-cols-2 dashboard-gap-compact">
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

      <!-- Deadline Countdown -->
      <div class="col-span-12 lg:col-span-5">
        <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Deadline Penilaian</h4>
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
    @else
      <!-- No Active Periode -->
      <div class="col-span-12">
        <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <div class="dashboard-alert flex items-center bg-red-50 rounded-lg dark:bg-red-500/10">
            <svg class="text-red-600 dark:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="dashboard-alert-text font-medium text-red-600 dark:text-red-500">Tidak ada periode penilaian aktif. Hubungi Admin Sekolah untuk mengaktifkan periode.</span>
          </div>
        </div>
      </div>
    @endif

    <!-- Guru Pending Penilaian List -->
    @if($activePeriode && $guruPending->count() > 0)
      <div class="col-span-12">
        <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <div class="flex items-center justify-between dashboard-item-spacing mb-3">
            <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90 !mb-0">Guru dengan Penilaian Pending</h4>
            <span class="dashboard-badge text-yellow-600 bg-yellow-100 rounded-full dark:bg-yellow-500/15 dark:text-yellow-500">
              {{ $guruPending->count() }} Pending
            </span>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full dashboard-table">
              <thead>
                <tr class="border-b border-gray-200 dark:border-gray-800">
                  <th class="text-left font-medium text-gray-500 dark:text-gray-400">Nama Guru</th>
                  <th class="text-left font-medium text-gray-500 dark:text-gray-400">NIP</th>
                  <th class="text-left font-medium text-gray-500 dark:text-gray-400">Mata Pelajaran</th>
                  <th class="text-center font-medium text-gray-500 dark:text-gray-400">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                @foreach($guruPending as $guru)
                  <tr>
                    <td class="text-gray-800 dark:text-white/90">{{ $guru['nama'] }}</td>
                    <td class="text-gray-500 dark:text-gray-400">{{ $guru['nip'] }}</td>
                    <td class="text-gray-500 dark:text-gray-400">{{ $guru['mata_pelajaran'] ?? '-' }}</td>
                    <td class="text-center">
                      <a href="{{ route('atasan.penilaian.create', $guru['id']) }}" class="inline-flex items-center dashboard-gap-tight px-3 py-1.5 dashboard-text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Mulai Penilaian
                      </a>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    @endif

    <!-- Quick Actions -->
    @if($activePeriode)
      <div class="col-span-12">
        <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Aksi Cepat</h4>
          <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <a href="{{ route('atasan.penilaian.index') }}" class="dashboard-action-card flex items-center border border-gray-200 rounded-lg hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-white/[0.02] transition-colors">
              <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center bg-blue-100 rounded-lg dark:bg-blue-800">
                <svg class="text-blue-600 dark:text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
              </div>
              <div>
                <p class="dashboard-action-card-title text-gray-800 dark:text-white/90">Daftar Penilaian</p>
                <p class="dashboard-action-card-subtitle text-gray-500 dark:text-gray-400">Lihat semua penilaian</p>
              </div>
            </a>

            <a href="{{ route('atasan.approval.index') }}" class="dashboard-action-card flex items-center border border-gray-200 rounded-lg hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-white/[0.02] transition-colors">
              <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center bg-green-100 rounded-lg dark:bg-green-800">
                <svg class="text-green-600 dark:text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <div>
                <p class="dashboard-action-card-title text-gray-800 dark:text-white/90">Approval</p>
                <p class="dashboard-action-card-subtitle text-gray-500 dark:text-gray-400">Setujui hasil penilaian</p>
              </div>
            </a>

            <a href="{{ route('atasan.laporan.index') }}" class="dashboard-action-card flex items-center border border-gray-200 rounded-lg hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-white/[0.02] transition-colors">
              <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center bg-purple-100 rounded-lg dark:bg-purple-800">
                <svg class="text-purple-600 dark:text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
              </div>
              <div>
                <p class="dashboard-action-card-title text-gray-800 dark:text-white/90">Laporan</p>
                <p class="dashboard-action-card-subtitle text-gray-500 dark:text-gray-400">Lihat laporan kinerja</p>
              </div>
            </a>
          </div>
        </div>
      </div>
    @endif

    <!-- Progress Summary -->
    @if($activePeriode && $totalGuru > 0)
      <div class="col-span-12">
        <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Progress Penilaian Anda</h4>

          <div>
            <div class="flex items-center justify-between mb-2">
              <span class="dashboard-label text-gray-500 dark:text-gray-400">Penilaian Selesai</span>
              <span class="dashboard-text-base font-semibold text-gray-800 dark:text-white/90">
                {{ $completedPenilaian }} / {{ $totalGuru }}
              </span>
            </div>
            <div class="w-full bg-gray-200 rounded-full dashboard-progress-bar dark:bg-gray-700">
              <div class="bg-green-600 dashboard-progress-bar rounded-full transition-all duration-300" style="width: {{ $totalGuru > 0 ? round(($completedPenilaian / $totalGuru) * 100, 2) : 0 }}%"></div>
            </div>
            <div class="mt-3 text-center">
              <span class="dashboard-metric-value font-bold text-gray-800 dark:text-white/90">{{ $totalGuru > 0 ? round(($completedPenilaian / $totalGuru) * 100, 2) : 0 }}%</span>
              <p class="dashboard-label text-gray-500 dark:text-gray-400">Completion Rate</p>
            </div>
          </div>

          @if($completedPenilaian === $totalGuru)
            <div class="dashboard-alert flex items-center bg-green-50 rounded-lg dark:bg-green-500/10 mt-3">
              <svg class="text-green-600 dark:text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <span class="dashboard-alert-text font-medium text-green-600 dark:text-green-500">Semua penilaian telah selesai!</span>
            </div>
          @elseif($pendingPenilaian > 0)
            <div class="dashboard-alert flex items-center bg-yellow-50 rounded-lg dark:bg-yellow-500/10 mt-3">
              <svg class="text-yellow-600 dark:text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
              </svg>
              <span class="dashboard-alert-text font-medium text-yellow-600 dark:text-yellow-500">Masih ada {{ $pendingPenilaian }} penilaian yang perlu diselesaikan</span>
            </div>
          @endif
        </div>
      </div>
    @endif
  </div>
@endsection
