@extends('layouts.app')

@section('content')
    <div class="space-y-6" id="printArea">
        <!-- Print Header (only visible when printing) -->
        <div class="print-header" style="display: none;">
            <h1>LAPORAN PENILAIAN KINERJA GURU</h1>
            <p>Periode: {{ $penilaian->periode->nama_periode }} ({{ $penilaian->periode->tahun_ajaran }})</p>
        </div>

        <!-- Header -->
        <div class="flex items-center justify-between no-print">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ $title }}</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Status:
                    <span class="inline-flex px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full dark:bg-green-800 dark:text-green-100">
                        Submitted
                    </span>
                </p>
            </div>
            <button
                onclick="window.print()"
                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Print
            </button>
        </div>

        <!-- Guru Info -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] print-section">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Informasi Guru</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 print-info-grid">
                <div class="print-info-item">
                    <span class="text-sm text-gray-500 dark:text-gray-400 print-info-label">Nama Guru:</span>
                    <span class="font-medium text-gray-900 dark:text-white/90 print-info-value">{{ $penilaian->guru->name }}</span>
                </div>
                <div class="print-info-item">
                    <span class="text-sm text-gray-500 dark:text-gray-400 print-info-label">NIP:</span>
                    <span class="font-medium text-gray-900 dark:text-white/90 print-info-value">{{ $penilaian->guru->nip }}</span>
                </div>
                <div class="print-info-item">
                    <span class="text-sm text-gray-500 dark:text-gray-400 print-info-label">Mata Pelajaran:</span>
                    <span class="font-medium text-gray-900 dark:text-white/90 print-info-value">{{ $penilaian->guru->mata_pelajaran ?? '-' }}</span>
                </div>
                <div class="print-info-item">
                    <span class="text-sm text-gray-500 dark:text-gray-400 print-info-label">Penilai:</span>
                    <span class="font-medium text-gray-900 dark:text-white/90 print-info-value">{{ $penilaian->penilai->name }}</span>
                </div>
            </div>
        </div>

        <!-- KPI Details -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden print-section">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Detail Penilaian KPI</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400" style="width: 5%;">
                                No
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400" style="width: 45%;">
                                Nama KPI
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400" style="width: 15%;">
                                Bobot (%)
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400" style="width: 15%;">
                                Nilai
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400" style="width: 20%;">
                                Nilai × Bobot
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:bg-white/[0.03] dark:divide-gray-800">
                        @foreach($penilaian->detailPenilaian as $index => $detail)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white/90 text-center">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white/90">{{ $detail->kpi->nama_kpi }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900 dark:text-white/90">
                                    {{ number_format($detail->kpi->bobot, 0) }}%
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="inline-flex px-3 py-1 text-sm font-semibold text-blue-800 bg-blue-100 rounded-full dark:bg-blue-800 dark:text-blue-100 print-badge">
                                        {{ number_format($detail->nilai, 2) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-semibold text-gray-900 dark:text-white/90">
                                    {{ number_format($detail->nilai * $detail->kpi->bobot / 100, 2) }}
                                </td>
                            </tr>
                        @endforeach
                        <tr class="bg-gray-50 dark:bg-gray-800 print-total-row">
                            <td colspan="4" class="px-6 py-4 text-right text-sm font-bold text-gray-900 dark:text-white/90">
                                NILAI AKHIR:
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex px-4 py-2 text-lg font-bold text-green-800 bg-green-100 rounded-full dark:bg-green-800 dark:text-green-100 print-final-score">
                                    {{ number_format($weightedAverage, 2) }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Catatan -->
        @if($penilaian->catatan)
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] print-section">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-3">Catatan</h3>
                <p class="text-gray-700 dark:text-gray-300 text-sm">{{ $penilaian->catatan }}</p>
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="no-print flex justify-end">
            <a href="{{ route('atasan.penilaian.index') }}"
               class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                Kembali ke Daftar
            </a>
        </div>
    </div>
@endsection

<style media="print">
    /* Sembunyikan elemen yang tidak perlu saat print */
    .no-print,
    button,
    .no-print * {
        display: none !important;
    }

    /* Tampilkan header print */
    .print-header {
        display: block !important;
        text-align: center;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #000;
    }

    .print-header h1 {
        font-size: 18pt;
        margin: 0;
        font-weight: bold;
    }

    .print-header p {
        font-size: 11pt;
        margin: 5px 0 0;
    }

    /* Reset margin/padding */
    #printArea, .space-y-6 {
        margin: 0 !important;
        padding: 0 !important;
    }

    .print-section {
        margin-bottom: 15px;
        page-break-inside: avoid;
    }

    /* Header section */
    .print-section h3 {
        font-size: 12pt;
        font-weight: bold;
        margin-bottom: 10px;
        border-bottom: 1px solid #000;
        padding-bottom: 5px;
    }

    /* Info grid jadi list */
    .print-info-grid {
        display: block !important;
    }

    .print-info-item {
        display: block;
        margin: 4px 0;
    }

    .print-info-label {
        font-weight: bold;
    }

    /* Tabel dengan border hitam */
    table {
        border-collapse: collapse !important;
        width: 100% !important;
    }

    th, td {
        border: 1px solid #000 !important;
        padding: 6px 8px !important;
    }

    th {
        background: #e0e0e0 !important;
        text-align: center !important;
    }

    /* Hilangkan efek badge/pill */
    span[class*="inline-flex"],
    .print-badge,
    .print-final-score {
        display: inline !important;
        padding: 0 !important;
        background: none !important;
        border: none !important;
        font-weight: bold;
    }

    /* Total row */
    .print-total-row,
    tr.bg-gray-50 {
        background: #e0e0e0 !important;
    }

    /* Catatan */
    .print-section p {
        font-size: 10pt;
        line-height: 1.4;
    }

    /* Page setting */
    @page {
        size: A4;
        margin: 15mm;
    }

    /* Warna hitam untuk semua teks */
    body, * {
        color: #000 !important;
        background: white !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
</style>
