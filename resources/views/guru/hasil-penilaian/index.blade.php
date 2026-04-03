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
            @if($hasilPenilaian)
                <a href="{{ route('guru.hasil-penilaian.export-pdf') }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">
                    <svg class="inline-block w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Download PDF
                </a>
            @endif
        </div>

        @if($hasilPenilaian)
            <!-- Nilai Akhir Card -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-6">Hasil Penilaian Kinerja</h3>
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <div class="text-center p-8 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl dark:from-blue-900/20 dark:to-blue-800/20">
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Nilai Akhir</p>
                        <p class="text-6xl font-bold text-blue-600 dark:text-blue-400 mb-2">{{ number_format($hasilPenilaian->nilai_akhir, 2) }}</p>
                        <span class="inline-flex px-4 py-2 text-sm font-semibold
                            @if($category === 'Sangat Baik') text-green-800 bg-green-100 dark:bg-green-800 dark:text-green-100
                            @elseif($category === 'Baik') text-blue-800 bg-blue-100 dark:bg-blue-800 dark:text-blue-100
                            @elseif($category === 'Cukup') text-yellow-800 bg-yellow-100 dark:bg-yellow-800 dark:text-yellow-100
                            @else text-red-800 bg-red-100 dark:bg-red-800 dark:text-red-100
                            @endif
                            rounded-full">
                            {{ $category }}
                        </span>
                    </div>

                    <div class="space-y-4">
                        <div class="p-4 bg-gray-50 rounded-lg dark:bg-gray-800">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Penilaian Diri (20%)</span>
                                <span class="text-xl font-bold text-gray-800 dark:text-white/90">{{ number_format($hasilPenilaian->nilai_diri, 2) }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $hasilPenilaian->nilai_diri }}%"></div>
                            </div>
                        </div>

                        <div class="p-4 bg-gray-50 rounded-lg dark:bg-gray-800">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Penilaian Atasan (50%)</span>
                                <span class="text-xl font-bold text-gray-800 dark:text-white/90">{{ number_format($hasilPenilaian->nilai_atasan, 2) }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ $hasilPenilaian->nilai_atasan }}%"></div>
                            </div>
                        </div>

                        <div class="p-4 bg-gray-50 rounded-lg dark:bg-gray-800">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Penilaian Sejawat (30%)</span>
                                <span class="text-xl font-bold text-gray-800 dark:text-white/90">{{ number_format($hasilPenilaian->nilai_sejawat, 2) }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                                <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $hasilPenilaian->nilai_sejawat }}%"></div>
                            </div>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                Berdasarkan {{ $peerReviewCount }} penilaian sejawat (anonim)
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comparison Chart -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Perbandingan Penilaian</h3>
                <canvas id="comparisonChart" height="80"></canvas>
            </div>

            <!-- KPI Breakdown -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Detail Nilai per KPI</h3>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase dark:text-gray-400">KPI</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-gray-400">Bobot</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-gray-400">Penilaian Diri</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-gray-400">Penilaian Atasan</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-gray-400">Penilaian Sejawat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                            @foreach($penilaianDiri->detailPenilaian as $detail)
                                @php
                                    $kpiId = $detail->kpi_id;
                                    $nilaiAtasan = $penilaianAtasan->detailPenilaian->where('kpi_id', $kpiId)->first()?->nilai ?? 0;
                                @endphp
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-white/90">{{ $detail->kpi->nama_kpi }}</td>
                                    <td class="px-4 py-3 text-center text-sm text-gray-900 dark:text-white/90">{{ $detail->kpi->bobot }}%</td>
                                    <td class="px-4 py-3 text-center text-sm font-semibold text-blue-600 dark:text-blue-400">{{ number_format($detail->nilai, 2) }}</td>
                                    <td class="px-4 py-3 text-center text-sm font-semibold text-green-600 dark:text-green-400">{{ number_format($nilaiAtasan, 2) }}</td>
                                    <td class="px-4 py-3 text-center text-sm font-semibold text-purple-600 dark:text-purple-400">-</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                    <strong>Catatan:</strong> Nilai sejawat per KPI tidak ditampilkan untuk menjaga anonimitas reviewer.
                </p>
            </div>

            <!-- Catatan Atasan -->
            @if($penilaianAtasan->catatan)
                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Catatan dari Atasan</h3>
                    <div class="p-4 bg-blue-50 rounded-lg dark:bg-blue-500/10">
                        <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $penilaianAtasan->catatan }}</p>
                    </div>
                </div>
            @endif

            <!-- Previous Periode Comparison -->
            @if($previousHasil)
                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Perbandingan dengan Periode Sebelumnya</h3>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="p-4 bg-gray-50 rounded-lg dark:bg-gray-800">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Periode Sebelumnya</p>
                            <p class="mt-2 text-3xl font-bold text-gray-800 dark:text-white/90">{{ number_format($previousHasil->nilai_akhir, 2) }}</p>
                        </div>
                        <div class="p-4 bg-blue-50 rounded-lg dark:bg-blue-500/10">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Periode Saat Ini</p>
                            <p class="mt-2 text-3xl font-bold text-blue-600 dark:text-blue-400">{{ number_format($hasilPenilaian->nilai_akhir, 2) }}</p>
                        </div>
                    </div>
                    @php
                        $difference = $hasilPenilaian->nilai_akhir - $previousHasil->nilai_akhir;
                    @endphp
                    <div class="mt-4 text-center">
                        @if($difference > 0)
                            <p class="text-green-600 dark:text-green-400 font-semibold">
                                <svg class="inline-block w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                </svg>
                                Meningkat {{ number_format(abs($difference), 2) }} poin
                            </p>
                        @elseif($difference < 0)
                            <p class="text-red-600 dark:text-red-400 font-semibold">
                                <svg class="inline-block w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                </svg>
                                Menurun {{ number_format(abs($difference), 2) }} poin
                            </p>
                        @else
                            <p class="text-gray-600 dark:text-gray-400 font-semibold">Tidak ada perubahan</p>
                        @endif
                    </div>
                </div>
            @endif

        @else
            <!-- No Results Available -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex flex-col items-center justify-center py-12">
                    <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p class="text-lg font-medium text-gray-900 dark:text-white/90">Hasil penilaian belum tersedia</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Hasil akan ditampilkan setelah disetujui oleh Atasan</p>
                </div>
            </div>
        @endif

        <!-- Back Button -->
        <div class="flex items-center justify-between">
            <a href="{{ route('guru.dashboard') }}"
               class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-white/90 dark:hover:bg-gray-700">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
@endsection

@if($hasilPenilaian)
@push('scripts')
<script>
(function() {
    const chartId = 'comparisonChart';
    const chartData = {
        labels: ['Penilaian Diri', 'Penilaian Atasan', 'Penilaian Sejawat', 'Nilai Akhir'],
        datasets: [{
            label: 'Nilai',
            data: [
                {{ $hasilPenilaian->nilai_diri }},
                {{ $hasilPenilaian->nilai_atasan }},
                {{ $hasilPenilaian->nilai_sejawat }},
                {{ $hasilPenilaian->nilai_akhir }}
            ],
            backgroundColor: [
                'rgba(59, 130, 246, 0.8)',
                'rgba(34, 197, 94, 0.8)',
                'rgba(168, 85, 247, 0.8)',
                'rgba(234, 179, 8, 0.8)'
            ],
            borderColor: [
                'rgb(59, 130, 246)',
                'rgb(34, 197, 94)',
                'rgb(168, 85, 247)',
                'rgb(234, 179, 8)'
            ],
            borderWidth: 2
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
            type: 'bar',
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
