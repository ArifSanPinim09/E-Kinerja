@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ $title }}</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Periode: {{ $activePeriode->nama_periode }} ({{ $activePeriode->tanggal_mulai->format('d M Y') }} - {{ $activePeriode->tanggal_selesai->format('d M Y') }})
                </p>
            </div>

            @if(count($guruList) > 0)
                <button type="button"
                        onclick="openBulkApproveModal()"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Bulk Approve
                </button>
            @endif
        </div>

        <!-- Table -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden">
            @if(count($guruList) > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th class="px-6 py-3 text-left">
                                    <input type="checkbox" id="selectAll" onclick="toggleSelectAll(this)"
                                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
                                    No
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
                                    Nama Guru
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
                                    NIP
                                </th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
                                    Nilai Diri<br>(20%)
                                </th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
                                    Nilai Atasan<br>(50%)
                                </th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
                                    Nilai Sejawat<br>(30%)
                                </th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
                                    Nilai Akhir
                                </th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 dark:bg-white/[0.03] dark:divide-gray-800">
                            @foreach($guruList as $index => $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="checkbox" name="guru_ids[]" value="{{ $item['guru']->id }}"
                                               class="guru-checkbox w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                               {{ $item['status'] === 'approved' ? 'disabled' : '' }}>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white/90">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white/90">{{ $item['guru']->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white/90">
                                        {{ $item['guru']->nip }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="text-sm text-gray-900 dark:text-white/90">{{ number_format($item['nilai_diri'], 2) }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ number_format($item['nilai_diri'] * 0.20, 2) }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="text-sm text-gray-900 dark:text-white/90">{{ number_format($item['nilai_atasan'], 2) }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ number_format($item['nilai_atasan'] * 0.50, 2) }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="text-sm text-gray-900 dark:text-white/90">{{ number_format($item['nilai_sejawat'], 2) }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ number_format($item['nilai_sejawat'] * 0.30, 2) }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="text-lg font-bold text-blue-600 dark:text-blue-400">{{ number_format($item['nilai_akhir'], 2) }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($item['status'] === 'approved')
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 text-green-800 bg-green-100 rounded-full dark:bg-green-800 dark:text-green-100">
                                                Approved
                                            </span>
                                        @else
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 text-yellow-800 bg-yellow-100 rounded-full dark:bg-yellow-800 dark:text-yellow-100">
                                                Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        @if($item['status'] === 'approved')
                                            <span class="text-gray-400 dark:text-gray-600">Sudah Approved</span>
                                        @else
                                            <div class="flex justify-end gap-2">
                                                <button type="button"
                                                        onclick="approveGuru({{ $item['guru']->id }}, '{{ $item['guru']->name }}')"
                                                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">
                                                    Approve
                                                </button>
                                                <button type="button"
                                                        onclick="openRejectModal({{ $item['guru']->id }}, '{{ $item['guru']->name }}')"
                                                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">
                                                    Reject
                                                </button>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-12">
                    <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-lg font-medium text-gray-900 dark:text-white/90">Tidak ada penilaian yang siap untuk di-approve</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Pastikan semua jenis penilaian (diri, atasan, sejawat) sudah di-submit</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Approve Confirmation Modal -->
    <div id="approveModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
            <div class="mt-3">
                <div class="flex items-center justify-center w-12 h-12 mx-auto bg-green-100 rounded-full dark:bg-green-900 mb-4">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-white/90 mb-4 text-center">
                    Approve Penilaian
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4 text-center">
                    Apakah Anda yakin ingin meng-approve penilaian untuk:<br>
                    <span id="approveGuruName" class="font-semibold text-gray-900 dark:text-white/90"></span>
                </p>
                <form id="approveForm" method="POST">
                    @csrf
                    <div class="flex gap-2 justify-end">
                        <button type="button"
                                onclick="closeApproveModal()"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-white/90 dark:hover:bg-gray-600">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">
                            Ya, Approve
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div id="rejectModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
            <div class="mt-3">
                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-white/90 mb-4">
                    Reject Penilaian
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                    Guru: <span id="rejectGuruName" class="font-semibold"></span>
                </p>
                <form id="rejectForm" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="rejection_reason" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Alasan Penolakan <span class="text-red-500">*</span>
                        </label>
                        <textarea name="rejection_reason"
                                  id="rejection_reason"
                                  rows="4"
                                  required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white/90"
                                  placeholder="Jelaskan alasan penolakan..."></textarea>
                    </div>
                    <div class="flex gap-2 justify-end">
                        <button type="button"
                                onclick="closeRejectModal()"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-white/90 dark:hover:bg-gray-600">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">
                            Reject
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk Approve Modal -->
    <div id="bulkApproveModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
            <div class="mt-3">
                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-white/90 mb-4">
                    Bulk Approve Penilaian
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                    Anda akan meng-approve <span id="selectedCount" class="font-semibold">0</span> penilaian guru.
                </p>
                <form id="bulkApproveForm" method="POST" action="{{ route('atasan.approval.bulk-approve') }}">
                    @csrf
                    <div id="selectedGuruList" class="mb-4"></div>
                    <div class="flex gap-2 justify-end">
                        <button type="button"
                                onclick="closeBulkApproveModal()"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-white/90 dark:hover:bg-gray-600">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">
                            Approve Semua
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function approveGuru(guruId, guruName) {
            document.getElementById('approveGuruName').textContent = guruName;
            document.getElementById('approveForm').action = `/atasan/approval/approve/${guruId}`;
            document.getElementById('approveModal').classList.remove('hidden');
        }

        function closeApproveModal() {
            document.getElementById('approveModal').classList.add('hidden');
        }

        function openRejectModal(guruId, guruName) {
            document.getElementById('rejectGuruName').textContent = guruName;
            document.getElementById('rejectForm').action = `/atasan/approval/reject/${guruId}`;
            document.getElementById('rejectModal').classList.remove('hidden');
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
            document.getElementById('rejection_reason').value = '';
        }

        function toggleSelectAll(checkbox) {
            const checkboxes = document.querySelectorAll('.guru-checkbox:not([disabled])');
            checkboxes.forEach(cb => cb.checked = checkbox.checked);
        }

        function openBulkApproveModal() {
            const checkboxes = document.querySelectorAll('.guru-checkbox:checked');

            if (checkboxes.length === 0) {
                alert('Pilih minimal 1 guru untuk di-approve');
                return;
            }

            document.getElementById('selectedCount').textContent = checkboxes.length;

            // Clear previous selections
            const form = document.getElementById('bulkApproveForm');
            const existingInputs = form.querySelectorAll('input[name="guru_ids[]"]');
            existingInputs.forEach(input => input.remove());

            // Add selected guru IDs
            checkboxes.forEach(checkbox => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'guru_ids[]';
                input.value = checkbox.value;
                form.appendChild(input);
            });

            document.getElementById('bulkApproveModal').classList.remove('hidden');
        }

        function closeBulkApproveModal() {
            document.getElementById('bulkApproveModal').classList.add('hidden');
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const approveModal = document.getElementById('approveModal');
            const rejectModal = document.getElementById('rejectModal');
            const bulkModal = document.getElementById('bulkApproveModal');

            if (event.target === approveModal) {
                closeApproveModal();
            }
            if (event.target === rejectModal) {
                closeRejectModal();
            }
            if (event.target === bulkModal) {
                closeBulkApproveModal();
            }
        }

        // Close modals with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeApproveModal();
                closeRejectModal();
                closeBulkApproveModal();
            }
        });
    </script>
    @endpush
@endsection
