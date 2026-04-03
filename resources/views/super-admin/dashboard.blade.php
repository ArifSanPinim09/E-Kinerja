@extends('layouts.app')

@section('content')
  <div class="grid grid-cols-12 dashboard-grid">
    <!-- Metric Cards -->
    <div class="col-span-12">
      <div class="dashboard-metrics-grid">
        <!-- Total Yayasan Card -->
        <div class="dashboard-card dashboard-metric-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center bg-blue-100 dark:bg-blue-800">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M3 9L12 2L21 9V20C21 20.5304 20.7893 21.0391 20.4142 21.4142C20.0391 21.7893 19.5304 22 19 22H5C4.46957 22 3.96086 21.7893 3.58579 21.4142C3.21071 21.0391 3 20.5304 3 20V9Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M9 22V12H15V22" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div class="dashboard-content-spacing">
            <span class="dashboard-label text-gray-500 dark:text-gray-400">Total Yayasan</span>
            <h4 class="dashboard-metric-value font-bold text-gray-800 dark:text-white/90">{{ $totalYayasan }}</h4>
          </div>
        </div>

        <!-- Total Sekolah Card -->
        <div class="dashboard-card dashboard-metric-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center bg-green-100 dark:bg-green-800">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 14L21 9L12 4L3 9L12 14Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M12 14L21 9V16C21 16.5304 20.7893 17.0391 20.4142 17.4142C20.0391 17.7893 19.5304 18 19 18H5C4.46957 18 3.96086 17.7893 3.58579 17.4142C3.21071 17.0391 3 16.5304 3 16V9L12 14Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div class="dashboard-content-spacing">
            <span class="dashboard-label text-gray-500 dark:text-gray-400">Total Sekolah</span>
            <h4 class="dashboard-metric-value font-bold text-gray-800 dark:text-white/90">{{ $totalSekolah }}</h4>
          </div>
        </div>

        <!-- Total Users Card -->
        <div class="dashboard-card dashboard-metric-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
          <div class="dashboard-icon-container dashboard-icon-white flex items-center justify-center bg-purple-100 dark:bg-purple-800">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H5C3.93913 15 2.92172 15.4214 2.17157 16.1716C1.42143 16.9217 1 17.9391 1 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M9 11C11.2091 11 13 9.20914 13 7C13 4.79086 11.2091 3 9 3C6.79086 3 5 4.79086 5 7C5 9.20914 6.79086 11 9 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M23 21V19C22.9993 18.1137 22.7044 17.2528 22.1614 16.5523C21.6184 15.8519 20.8581 15.3516 20 15.13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16 3.13C16.8604 3.35031 17.623 3.85071 18.1676 4.55232C18.7122 5.25392 19.0078 6.11683 19.0078 7.005C19.0078 7.89318 18.7122 8.75608 18.1676 9.45769C17.623 10.1593 16.8604 10.6597 16 10.88" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div class="dashboard-content-spacing">
            <span class="dashboard-label text-gray-500 dark:text-gray-400">Total Pengguna</span>
            <h4 class="dashboard-metric-value font-bold text-gray-800 dark:text-white/90">{{ $totalUsers }}</h4>
          </div>
        </div>
      </div>
    </div>

    <!-- User Distribution Chart -->
    <div class="col-span-12 lg:col-span-7">
      <div class="dashboard-card dashboard-chart-container border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Distribusi Pengguna Berdasarkan Role</h4>
        <x-charts.bar-chart
          id="userDistributionChart"
          :labels="['Super Admin', 'Admin Sekolah', 'Atasan', 'Guru']"
          :data="[
            $userDistribution['super_admin'],
            $userDistribution['admin_sekolah'],
            $userDistribution['atasan'],
            $userDistribution['guru']
          ]"
          label="Jumlah Pengguna"
          backgroundColor="rgba(59, 130, 246, 0.8)"
          borderColor="rgba(59, 130, 246, 1)"
          height="300"
        />
      </div>
    </div>

    <!-- Active Periode Summary -->
    <div class="col-span-12 lg:col-span-5">
      <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Periode Penilaian Aktif</h4>
        <div class="dashboard-space-y-compact">
          <div class="flex items-center justify-between">
            <span class="dashboard-label text-gray-500 dark:text-gray-400">Total Periode Aktif</span>
            <span class="dashboard-text-base font-semibold text-gray-800 dark:text-white/90">{{ $activePeriodeCount }}</span>
          </div>

          @if($activePeriode->count() > 0)
            <div class="dashboard-space-y-tight dashboard-scrollable">
              @foreach($activePeriode as $periode)
                <div class="p-2.5 bg-gray-50 rounded-lg dark:bg-gray-800/50">
                  <div class="flex items-start justify-between dashboard-gap-tight">
                    <div class="flex-1">
                      <p class="dashboard-text-base font-medium text-gray-800 dark:text-white/90">{{ $periode->nama_periode }}</p>
                      <p class="dashboard-label text-gray-500 dark:text-gray-400">{{ $periode->sekolah->nama }}</p>
                      <p class="dashboard-text-xs text-gray-400 dark:text-gray-500 mt-1">
                        {{ $periode->tanggal_mulai->format('d M Y') }} - {{ $periode->tanggal_selesai->format('d M Y') }}
                      </p>
                    </div>
                    <span class="dashboard-badge text-green-600 bg-green-100 rounded-full dark:bg-green-500/15 dark:text-green-500">
                      Aktif
                    </span>
                  </div>
                </div>
              @endforeach
            </div>
          @else
            <div class="py-6 text-center">
              <p class="dashboard-label text-gray-500 dark:text-gray-400">Tidak ada periode penilaian aktif</p>
            </div>
          @endif
        </div>
      </div>
    </div>

    <!-- Recent Activities -->
    <div class="col-span-12">
      <div class="dashboard-card border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <h4 class="dashboard-section-title font-bold text-gray-800 dark:text-white/90">Aktivitas Terbaru</h4>

        @if($recentActivities->count() > 0)
          <div class="overflow-x-auto">
            <table class="w-full dashboard-table">
              <thead>
                <tr class="border-b border-gray-200 dark:border-gray-800">
                  <th class="text-left font-medium text-gray-500 dark:text-gray-400">Aktivitas</th>
                  <th class="text-left font-medium text-gray-500 dark:text-gray-400">User</th>
                  <th class="text-left font-medium text-gray-500 dark:text-gray-400">Sekolah</th>
                  <th class="text-left font-medium text-gray-500 dark:text-gray-400">Waktu</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                @foreach($recentActivities as $activity)
                  <tr>
                    <td class="text-gray-800 dark:text-white/90">{{ $activity['description'] }}</td>
                    <td class="text-gray-600 dark:text-gray-300">{{ $activity['user'] }}</td>
                    <td class="text-gray-500 dark:text-gray-400">{{ $activity['sekolah'] }}</td>
                    <td class="text-gray-500 dark:text-gray-400">{{ $activity['created_at']->diffForHumans() }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <div class="py-6 text-center">
            <p class="dashboard-label text-gray-500 dark:text-gray-400">Belum ada aktivitas</p>
          </div>
        @endif
      </div>
    </div>
  </div>
@endsection
