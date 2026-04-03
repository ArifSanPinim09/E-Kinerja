@extends('layouts.app')

@section('content')
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">Penugasan Peer Reviewer</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kelola penugasan peer reviewer untuk penilaian sejawat</p>
      </div>
      @if($activePeriode)
        <form method="POST" action="{{ route('admin-sekolah.peer-assignment.auto-assign') }}"
              onsubmit="return confirm('Apakah Anda yakin ingin melakukan auto-assign? Ini akan menghapus penugasan yang sudah ada.');">
          @csrf
          <button type="submit"
                  class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Auto-Assign (Random 5 Peers)
          </button>
        </form>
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
      <!-- Active Periode Info -->
      <div class="rounded-2xl border border-blue-200 bg-blue-50 p-6 dark:border-blue-800 dark:bg-blue-900/20">
        <div class="flex items-start justify-between">
          <div class="flex items-start gap-4">
            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
              <h3 class="text-sm font-medium text-blue-800 dark:text-blue-300">Periode Aktif</h3>
              <p class="mt-1 text-sm text-blue-700 dark:text-blue-400">
                {{ $activePeriode->nama_periode }} ({{ $activePeriode->tanggal_mulai->format('d/m/Y') }} - {{ $activePeriode->tanggal_selesai->format('d/m/Y') }})
              </p>
            </div>
          </div>
          <div class="text-right">
            <p class="text-sm font-medium text-blue-800 dark:text-blue-300">Kelengkapan Penugasan</p>
            <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $completionPercentage }}%</p>
          </div>
        </div>
      </div>

      <!-- Assignment Matrix -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white/90">Matriks Penugasan Peer Reviewer</h3>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Setiap guru harus memiliki minimal 5 peer reviewer</p>
        </div>

        @if($guru->count() > 0)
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
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Peer Reviewer yang Ditugaskan
                  </th>
                  <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Jumlah
                  </th>
                  <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Status
                  </th>
                  <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Aksi
                  </th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                @foreach($guru as $g)
                  @php
                    $assignedPeers = $assignmentMatrix[$g->id] ?? collect();
                    $peerCount = $assignedPeers->count();
                    $isComplete = $peerCount >= 5;
                  @endphp
                  <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30">
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm font-medium text-gray-900 dark:text-white/90">{{ $g->name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm text-gray-500 dark:text-gray-400">{{ $g->nip }}</div>
                    </td>
                    <td class="px-6 py-4">
                      @if($peerCount > 0)
                        <div class="flex flex-wrap gap-1">
                          @foreach($assignedPeers as $assignment)
                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium text-blue-700 bg-blue-100 rounded dark:bg-blue-900/30 dark:text-blue-300">
                              {{ $assignment->peer->name }}
                            </span>
                          @endforeach
                        </div>
                      @else
                        <span class="text-sm text-gray-400 dark:text-gray-500">Belum ada penugasan</span>
                      @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                      <span class="text-sm font-medium {{ $isComplete ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                        {{ $peerCount }}/5
                      </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                      @if($isComplete)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                          Lengkap
                        </span>
                      @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                          Belum Lengkap
                        </span>
                      @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                      <button onclick="openAssignModal({{ $g->id }}, '{{ $g->name }}', {{ json_encode($assignedPeers->pluck('peer_id')->toArray()) }})"
                              class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                        {{ $peerCount > 0 ? 'Edit' : 'Tugaskan' }}
                      </button>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <div class="p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white/90">Tidak ada data</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
              Belum ada guru yang terdaftar. Silakan tambahkan guru terlebih dahulu.
            </p>
          </div>
        @endif
      </div>
    @endif
  </div>

  <!-- Assignment Modal -->
  <div id="assignModal" class="hidden fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
      <form method="POST" action="{{ route('admin-sekolah.peer-assignment.store') }}">
        @csrf
        <input type="hidden" name="guru_id" id="modal_guru_id">

        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white/90">Tugaskan Peer Reviewer</h3>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">untuk <span id="modal_guru_name" class="font-medium"></span></p>
        </div>

        <div class="px-6 py-4">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
            Pilih Peer Reviewer (Minimal 5)
          </label>
          <div class="space-y-2 max-h-96 overflow-y-auto">
            @foreach($guru as $g)
              <label class="flex items-center p-3 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer peer-checkbox-container">
                <input type="checkbox"
                       name="peer_ids[]"
                       value="{{ $g->id }}"
                       data-guru-id="{{ $g->id }}"
                       class="peer-checkbox w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:border-gray-600 dark:focus:ring-blue-600">
                <span class="ml-3 text-sm text-gray-700 dark:text-gray-300">{{ $g->name }} ({{ $g->nip }})</span>
              </label>
            @endforeach
          </div>
          <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
            Catatan: Guru tidak dapat menilai diri sendiri sebagai peer reviewer
          </p>
        </div>

        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
          <button type="button"
                  onclick="closeAssignModal()"
                  class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
            Batal
          </button>
          <button type="submit"
                  class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
            Simpan Penugasan
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function openAssignModal(guruId, guruName, assignedPeerIds) {
      document.getElementById('modal_guru_id').value = guruId;
      document.getElementById('modal_guru_name').textContent = guruName;

      // Reset all checkboxes
      document.querySelectorAll('.peer-checkbox').forEach(checkbox => {
        checkbox.checked = false;
        checkbox.disabled = false;
      });

      // Disable self-selection
      document.querySelectorAll(`.peer-checkbox[data-guru-id="${guruId}"]`).forEach(checkbox => {
        checkbox.disabled = true;
        checkbox.closest('.peer-checkbox-container').classList.add('opacity-50', 'cursor-not-allowed');
      });

      // Check assigned peers
      assignedPeerIds.forEach(peerId => {
        document.querySelectorAll(`.peer-checkbox[value="${peerId}"]`).forEach(checkbox => {
          checkbox.checked = true;
        });
      });

      document.getElementById('assignModal').classList.remove('hidden');
    }

    function closeAssignModal() {
      document.getElementById('assignModal').classList.add('hidden');
    }

    // Close modal on outside click
    document.getElementById('assignModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeAssignModal();
      }
    });
  </script>
@endsection
