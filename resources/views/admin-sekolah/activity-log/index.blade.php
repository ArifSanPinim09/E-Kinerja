@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
        <!-- Breadcrumb -->
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-title-md2 font-bold text-black dark:text-white">
                {{ $title }}
            </h2>
            <nav>
                <ol class="flex items-center gap-2">
                    <li>
                        <a class="font-medium text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400" href="{{ route('admin-sekolah.dashboard') }}">Dashboard /</a>
                    </li>
                    <li class="font-medium text-blue-600 dark:text-blue-400">Log Aktivitas</li>
                </ol>
            </nav>
        </div>

        <!-- Filter Section -->
        <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-default dark:border-gray-800 dark:bg-gray-900">
            <form method="GET" action="{{ route('admin-sekolah.activity-log.index') }}" data-no-spa class="grid grid-cols-1 gap-4 md:grid-cols-4">
                <div>
                    <label class="mb-2.5 block text-sm font-medium text-black dark:text-white">
                        Tanggal Mulai
                    </label>
                    <div class="relative">
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                            class="activity-log-date-input w-full rounded border border-gray-300 bg-white py-3 px-4.5 text-black focus:border-blue-500 focus-visible:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label class="mb-2.5 block text-sm font-medium text-black dark:text-white">
                        Tanggal Selesai
                    </label>
                    <div class="relative">
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                            class="activity-log-date-input w-full rounded border border-gray-300 bg-white py-3 px-4.5 text-black focus:border-blue-500 focus-visible:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label class="mb-2.5 block text-sm font-medium text-black dark:text-white">
                        User
                    </label>
                    <select name="user_id"
                        class="dark-mode-input w-full rounded border border-gray-300 bg-white py-3 px-4.5 text-black focus:border-blue-500 focus-visible:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-blue-500">
                        <option value="">Semua User</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2.5 block text-sm font-medium text-black dark:text-white">
                        Aksi
                    </label>
                    <select name="action"
                        class="dark-mode-input w-full rounded border border-gray-300 bg-white py-3 px-4.5 text-black focus:border-blue-500 focus-visible:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-blue-500">
                        <option value="">Semua Aksi</option>
                        @foreach ($actions as $action)
                            <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                {{ ucwords(str_replace('_', ' ', $action)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2 md:col-span-4">
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-6 py-3 text-center font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition-all">
                        <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        Filter
                    </button>
                    <a href="{{ route('admin-sekolah.activity-log.index') }}"
                        class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-6 py-3 text-center font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 dark:focus:ring-offset-gray-800 transition-all">
                        <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Activity Log Table -->
        <div class="rounded-2xl border border-gray-200 bg-white shadow-default dark:border-gray-800 dark:bg-gray-900">
            <div class="border-b border-gray-200 px-7 py-4 dark:border-gray-800">
                <h4 class="text-xl font-bold text-black dark:text-white">
                    Riwayat Aktivitas
                </h4>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full table-auto activity-log-table">
                    <thead>
                        <tr class="bg-gray-50 text-left dark:bg-gray-800">
                            <th class="px-4 py-4 font-medium text-black dark:text-white">
                                Waktu
                            </th>
                            <th class="px-4 py-4 font-medium text-black dark:text-white">
                                User
                            </th>
                            <th class="px-4 py-4 font-medium text-black dark:text-white">
                                Aksi
                            </th>
                            <th class="px-4 py-4 font-medium text-black dark:text-white">
                                Deskripsi
                            </th>
                            <th class="px-4 py-4 font-medium text-black dark:text-white">
                                IP Address
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr class="border-b border-gray-200 dark:border-gray-800">
                                <td class="px-4 py-4">
                                    <p class="text-sm text-black dark:text-white">
                                        {{ $log->created_at->format('d/m/Y H:i:s') }}
                                    </p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="text-sm text-black dark:text-white">
                                        {{ $log->user ? $log->user->name : 'System' }}
                                    </p>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="activity-log-badge inline-flex rounded-full px-3 py-1 text-sm font-medium text-white
                                        @if(str_contains($log->action, 'login')) bg-green-600
                                        @elseif(str_contains($log->action, 'logout')) bg-orange-600
                                        @elseif(str_contains($log->action, 'approved')) bg-green-600
                                        @elseif(str_contains($log->action, 'rejected')) bg-red-600
                                        @elseif(str_contains($log->action, 'deleted')) bg-red-600
                                        @elseif(str_contains($log->action, 'created')) bg-blue-600
                                        @else bg-gray-600
                                        @endif">
                                        {{ ucwords(str_replace('_', ' ', $log->action)) }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="text-sm text-black dark:text-white">
                                        {{ $log->description }}
                                    </p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="text-sm text-black dark:text-white">
                                        {{ $log->ip_address ?? '-' }}
                                    </p>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <svg class="h-12 w-12 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada log aktivitas</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($logs->hasPages())
                <div class="border-t border-gray-200 px-4 py-4 dark:border-gray-800">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
