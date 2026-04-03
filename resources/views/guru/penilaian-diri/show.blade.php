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

        <!-- Status Badge -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Status Penilaian</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Penilaian diri Anda telah di-submit</p>
                </div>
                <span class="inline-flex px-4 py-2 text-sm font-semibold text-green-800 bg-green-100 rounded-full dark:bg-green-800 dark:text-green-100">
                    Submitted
                </span>
            </div>
        </div>

        <!-- Weighted Average -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Nilai Rata-rata Tertimbang</h3>
            <div class="text-center p-6 bg-blue-50 rounded-lg dark:bg-blue-500/10">
                <p class="text-sm text-gray-500 dark:text-gray-400">Nilai Akhir</p>
                <p class="mt-2 text-5xl font-bold text-blue-600 dark:text-blue-500">{{ number_format($weightedAverage, 2) }}</p>
            </div>
        </div>

        <!-- KPI Details -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Detail Penilaian KPI</h3>

            <div class="space-y-4">
                @foreach($penilaian->detailPenilaian as $detail)
                    <div class="border border-gray-200 rounded-lg p-4 dark:border-gray-700">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900 dark:text-white/90">{{ $detail->kpi->nama_kpi }}</h4>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $detail->kpi->deskripsi }}</p>
                            </div>
                            <span class="ml-4 inline-flex px-3 py-1 text-sm font-semibold text-blue-800 bg-blue-100 rounded-full dark:bg-blue-800 dark:text-blue-100">
                                Bobot: {{ $detail->kpi->bobot }}%
                            </span>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="flex-1">
                                <div class="w-full bg-gray-200 rounded-full h-3 dark:bg-gray-700">
                                    <div class="bg-blue-600 h-3 rounded-full transition-all duration-300" style="width: {{ $detail->nilai }}%"></div>
                                </div>
                            </div>
                            <span class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ number_format($detail->nilai, 2) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Catatan -->
        @if($penilaian->catatan)
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Catatan</h3>
                <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $penilaian->catatan }}</p>
            </div>
        @endif>

        <!-- Action Buttons -->
        <div class="flex items-center justify-between">
            <a href="{{ route('guru.dashboard') }}"
               class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-white/90 dark:hover:bg-gray-700">
                Kembali ke Dashboard
            </a>

            <div class="text-sm text-gray-500 dark:text-gray-400">
                Di-submit pada: {{ $penilaian->updated_at->format('d M Y H:i') }}
            </div>
        </div>
    </div>
@endsection
