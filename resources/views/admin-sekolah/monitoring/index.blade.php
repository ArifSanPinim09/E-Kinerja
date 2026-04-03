@extends('layouts.app')

@section('content')
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">Monitoring Penilaian</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Monitor progress penilaian kinerja guru</p>
      </div>
      @if($activePeriode)
        <div class="flex gap-2">
          <a href="{{ route('admin-sekolah.monitoring.export-excel') }}"
             class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Export Excel
          </a>
        </div>
      @endif
    </div>

    @if(!$activePeriode)
      <!-- No Active Periode Alert -->
      <div class="rounded-2xl border border-yellow-200 bg-yellow-50 p-6 dark:border-yellow-800 dark:bg-yellow-900/20">
        <div class="flex items-start gap-4">
          <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
          </svg>
          <div>
            <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-300">Tidak Ada Periode Aktif</h3>
            <p class="mt-1 text-sm text-yellow-700 dark:text-yellow-400">
              Silakan aktifkan periode penilaian terlebih dahulu di menu Periode Penilaian.
            </p>
          </div>
        </div>
      </div>
    @else
      <!-- Active Periode Info & Overall Completion -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="rounded-2xl border border-blue-200 bg-blue-50 p-6 dark:border-blue-800 dark:bg-blue-900/20">
          <div class="flex items-start gap-4">
            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <div>
              <h3 class="text-sm font-medium text-blue-800 dark:text-blue-300">Periode Aktif</h3>
              <p class="mt-1 text-sm text-blue-700 dark:text-blue-400">
                {{ $activePeriode->nama_periode }}
              </p>
              <p class="text-xs text-blue-600 dark:text-blue-500">
                {{ $activePeriode->tanggal_mulai->format('d/m/Y') }} - {{ $activePeriode->tanggal_selesai->format('d/m/Y') }}
              </p>
            </div>
          </div>
        </div>

        <div class="rounded-2xl border border-green-200 bg-green-50 p-6 dark:border-green-800 dark:bg-green-900/20">
          <div class="flex items-start justify-between">
            <div class="flex items-start gap-4">
              <svg class="w-6 h-6 text-green-600 dark:text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              <div>
                <h3 class="text-sm font-medium text-green-800 dark:text-green-300">Kelengkapan Keseluruhan</h3>
                <p class="mt-1 text-sm text-green-700 dark:text-green-400">
                  Progress penilaian periode ini
                </p>
              </div>
            </div>
            <div class="text-right">
              <p class="text-3xl font-bold text-green-600 dark:text-green-400">{{ $overallCompletion }}%</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Filters -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <form method="GET" action="{{ route('admin-sekolah.monitoring.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Cari Guru
            </label>
            <input type="text"
                   name="search"
                   id="search"
                   value="{{ $searchQuery }}"
                   placeholder="Nama atau NIP"
                   data-search-debounce="500"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90">
          </div>

          <div>
            <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Filter Status
            </label>
            <select name="status"
                    id="status"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90">
              <option value="">Semua Status</option>
              <option value="draft" {{ $statusFilter === 'draft' ? 'selected' : '' }}>Draft</option>
              <option value="submitted" {{ $statusFilter === 'submitted' ? 'selected' : '' }}>Submitted</option>
              <option value="belum" {{ $statusFilter === 'belum' ? 'selected' : '' }}>Belum Dinilai</option>
            </select>
          </div>

          <div class="flex items-end gap-2">
            <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
              Filter
            </button>
            <a href="{{ route('admin-sekolah.monitoring.index') }}"
               class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:bg-gray-800 dark:text-white/90 dark:hover:bg-gray-700">
              Reset
            </a>
          </div>
        </form>
      </div>

      <!-- Monitoring Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden">
        @if($monitoringData->count() > 0)
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead class="bg-gray-50 dark:bg-gray-800/50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Nama Guru
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    NIP
                  </th>
                  <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Penilaian Diri
                  </th>
                  <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Penilaian Atasan
                  </th>
                  <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Peer Review
                  </th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                @foreach($monitoringData as $item)
                  <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30">
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm font-medium text-gray-900 dark:text-white/90">{{ $item['guru']->name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm text-gray-500 dark:text-gray-400">{{ $item['guru']->nip }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                      @if($item['penilaian_diri_status'] === 'submitted')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                          Submitted
                        </span>
                      @elseif($item['penilaian_diri_status'] === 'draft')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                          Draft
                        </span>
                      @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-300">
                          Belum
                        </span>
                      @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                      @if($item['penilaian_atasan_status'] === 'submitted')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                          Submitted
                        </span>
                      @elseif($item['penilaian_atasan_status'] === 'draft')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                          Draft
                        </span>
                      @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-300">
                          Belum
                        </span>
                      @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                      <div class="flex flex-col items-center gap-1">
                        <span class="text-sm font-medium text-gray-900 dark:text-white/90">{{ $item['peer_review_count'] }}</span>
                        <div class="w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                          <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $item['peer_review_progress'] }}%"></div>
                        </div>
                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $item['peer_review_progress'] }}%</span>
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <div class="p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white/90">Tidak ada data</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
              @if($searchQuery || $statusFilter)
                Tidak ada data yang sesuai dengan filter yang dipilih.
              @else
                Belum ada data monitoring untuk periode ini.
              @endif
            </p>
          </div>
        @endif
      </div>
    @endif
  </div>

  <script>
    function sendReminder() {
      if (confirm('Apakah Anda yakin ingin mengirim reminder ke guru dengan penilaian belum lengkap?')) {
        fetch('{{ route("admin-sekolah.monitoring.send-reminder") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          }
        })
        .then(response => response.json())
        .then(data => {
          window.location.reload();
        });
      }
    }
  </script>
@endsection
