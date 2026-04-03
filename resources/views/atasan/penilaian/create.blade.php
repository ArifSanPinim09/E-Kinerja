@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ $title }}</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Periode: {{ $activePeriode->nama_periode }} ({{ $activePeriode->tanggal_mulai->format('d M Y') }} - {{ $activePeriode->tanggal_selesai->format('d M Y') }})
            </p>
        </div>

        <form method="POST" action="{{ route('atasan.penilaian.store', $guru->id) }}" id="penilaianForm" data-no-spa>
            @csrf

            <!-- Guru Info -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] mb-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Informasi Guru</h3>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Nama Guru</p>
                        <p class="font-medium text-gray-900 dark:text-white/90">{{ $guru->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">NIP</p>
                        <p class="font-medium text-gray-900 dark:text-white/90">{{ $guru->nip }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Mata Pelajaran</p>
                        <p class="font-medium text-gray-900 dark:text-white/90">{{ $guru->mata_pelajaran ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- KPI Assessment -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] mb-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Penilaian KPI</h3>

                @if($kpis->count() > 0)
                    <div class="space-y-4">
                        @foreach($kpis as $kpi)
                            <div class="border border-gray-200 rounded-lg p-4 dark:border-gray-700">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900 dark:text-white/90">{{ $kpi->nama_kpi }}</h4>
                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $kpi->deskripsi }}</p>
                                    </div>
                                    <span class="ml-4 inline-flex px-3 py-1 text-sm font-semibold text-blue-800 bg-blue-100 rounded-full dark:bg-blue-800 dark:text-blue-100">
                                        Bobot: {{ $kpi->bobot }}%
                                    </span>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Nilai (0-100) <span class="text-red-600">*</span>
                                    </label>
                                    <input
                                        type="number"
                                        name="nilai[{{ $kpi->id }}]"
                                        min="0"
                                        max="100"
                                        step="0.01"
                                        value="{{ old('nilai.' . $kpi->id, $existingPenilaian?->detailPenilaian->where('kpi_id', $kpi->id)->first()?->nilai) }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('nilai.' . $kpi->id) border-red-500 @enderror"
                                        placeholder="Masukkan nilai 0-100"
                                        required
                                    />
                                    @error('nilai.' . $kpi->id)
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-center text-gray-500 dark:text-gray-400 py-4">Belum ada KPI yang terdaftar untuk sekolah ini.</p>
                @endif
            </div>

            <!-- Catatan -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Catatan (Opsional)
                </label>
                <textarea
                    name="catatan"
                    rows="4"
                    maxlength="1000"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('catatan') border-red-500 @enderror"
                    placeholder="Tambahkan catatan penilaian (maksimal 1000 karakter)"
                >{{ old('catatan', $existingPenilaian?->catatan) }}</textarea>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    <span id="catatanCount">{{ strlen(old('catatan', $existingPenilaian?->catatan ?? '')) }}</span>/1000 karakter
                </p>
                @error('catatan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('atasan.penilaian.index') }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:bg-gray-800 dark:text-white/90 dark:hover:bg-gray-700">
                    Batal
                </a>

                <div class="flex gap-3">
                    @if($kpis->count() > 0)
                        <button
                            type="submit"
                            name="action"
                            value="draft"
                            class="px-4 py-2 text-sm font-medium text-blue-600 bg-white border border-blue-600 rounded-lg hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-blue-400 dark:border-blue-500 dark:hover:bg-gray-700">
                            Simpan Draft
                        </button>
                        <button
                            type="button"
                            id="submitPenilaianBtn"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            Submit Penilaian
                        </button>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 dark:bg-black/70 px-4" style="backdrop-filter: blur(4px);">
        <div class="w-full max-w-md rounded-2xl bg-white dark:bg-gray-800 p-8 shadow-2xl border border-gray-200 dark:border-gray-700">
            <div class="text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900/50">
                    <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-gray-900 dark:text-white/90">
                    Konfirmasi Submit Penilaian
                </h3>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                    Setelah di-submit, penilaian tidak dapat diubah lagi. Apakah Anda yakin ingin melanjutkan?
                </p>
                <div class="mt-6 flex gap-3 justify-center">
                    <button
                        type="button"
                        onclick="closeModal()"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:bg-gray-700 dark:text-white/90 dark:hover:bg-gray-600">
                        Batal
                    </button>
                    <button
                        type="button"
                        onclick="submitForm()"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        Ya, Submit
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function() {
        'use strict';

        // Character counter for catatan
        const catatanTextarea = document.querySelector('textarea[name="catatan"]');
        const catatanCount = document.getElementById('catatanCount');

        if (catatanTextarea && catatanCount) {
            catatanTextarea.addEventListener('input', function() {
                catatanCount.textContent = this.value.length;
            });
        }

        // Get form and submit button
        const form = document.getElementById('penilaianForm');
        const submitButton = document.getElementById('submitPenilaianBtn');

        if (!form || !submitButton) {
            return;
        }

        // Add direct submit handler
        submitButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            // Validate form
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            // Check if all KPI values are filled
            const nilaiInputs = form.querySelectorAll('input[name^="nilai"]');
            let allFilled = true;

            nilaiInputs.forEach(input => {
                if (!input.value || input.value === '') {
                    allFilled = false;
                    input.classList.add('border-red-500');
                } else {
                    input.classList.remove('border-red-500');
                }
            });

            if (!allFilled) {
                alert('Mohon isi semua nilai KPI sebelum submit');
                return;
            }

            // Remove any existing hidden action input
            const existingActions = form.querySelectorAll('input[name="action"][value="submit"]');
            existingActions.forEach(el => el.remove());

            // Create hidden input for submit action
            const submitInput = document.createElement('input');
            submitInput.type = 'hidden';
            submitInput.name = 'action';
            submitInput.value = 'submit';
            form.appendChild(submitInput);

            // Submit form directly - NO DIALOG
            form.submit();
        });
    })();
</script>
@endpush
