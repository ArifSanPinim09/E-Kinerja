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
        </div>

        <!-- Progress Summary -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Progress Penilaian</h3>
                <span class="text-lg font-semibold text-gray-800 dark:text-white/90">
                    {{ $completedCount }} / {{ $totalCount }} Selesai
                </span>
            </div>
            @if($totalCount > 0)
                <div class="w-full bg-gray-200 rounded-full h-3 dark:bg-gray-700">
                    <div class="bg-blue-600 h-3 rounded-full transition-all duration-300" style="width: {{ round(($completedCount / $totalCount) * 100, 2) }}%"></div>
                </div>
                <p class="mt-2 text-center text-sm text-gray-500 dark:text-gray-400">
                    {{ round(($completedCount / $totalCount) * 100, 2) }}% Completion Rate
                </p>
            @endif
        </div>

        <!-- Assigned Peers List -->
        @if(count($assignedPeers) > 0)
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden">
                <div class="p-6 border-b border-gray-200 dark:border-gray-800">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Daftar Guru yang Perlu Dinilai</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Penilaian bersifat anonim. Identitas Anda tidak akan ditampilkan kepada guru yang dinilai.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
                                    No
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
                                    Nama Guru
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
                                    NIP
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
                                    Mata Pelajaran
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 dark:bg-white/[0.03] dark:divide-gray-800">
                            @foreach($assignedPeers as $index => $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white/90">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white/90">{{ $item['peer']->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white/90">
                                        {{ $item['peer']->nip }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white/90">
                                        {{ $item['peer']->mata_pelajaran ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($item['status'] === 'submitted')
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 text-green-800 bg-green-100 rounded-full dark:bg-green-800 dark:text-green-100">
                                                Submitted
                                            </span>
                                        @elseif($item['status'] === 'draft')
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 text-yellow-800 bg-yellow-100 rounded-full dark:bg-yellow-800 dark:text-yellow-100">
                                                Draft
                                            </span>
                                        @else
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold leading-5 text-red-800 bg-red-100 rounded-full dark:bg-red-800 dark:text-red-100">
                                                Belum Dinilai
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        @if($item['status'] === 'submitted')
                                            <a href="{{ route('guru.penilaian-sejawat.show', $item['penilaian_id']) }}"
                                               class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                                                Lihat
                                            </a>
                                        @else
                                            <a href="{{ route('guru.penilaian-sejawat.create', $item['peer']->id) }}"
                                               class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                                                {{ $item['status'] === 'draft' ? 'Lanjutkan' : 'Nilai' }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex flex-col items-center justify-center py-12">
                    <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <p class="text-lg font-medium text-gray-900 dark:text-white/90">Tidak ada penugasan peer review</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Hubungi Admin Sekolah untuk informasi lebih lanjut</p>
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
