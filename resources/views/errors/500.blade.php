@extends('layouts.fullscreen-layout')

@section('content')
    <div class="relative z-1 bg-white p-6 sm:p-0 dark:bg-gray-900">
        <div class="relative flex h-screen w-full flex-col items-center justify-center dark:bg-gray-900">
            <div class="mx-auto w-full max-w-md text-center">
                <div class="mb-8">
                    <h1 class="text-9xl font-bold text-gray-800 dark:text-white/90">500</h1>
                    <h2 class="mt-4 text-2xl font-semibold text-gray-800 dark:text-white/90">
                        Terjadi Kesalahan Server
                    </h2>
                    <p class="mt-2 text-gray-500 dark:text-gray-400">
                        {{ $message ?? 'Maaf, terjadi kesalahan pada server. Silakan coba lagi nanti.' }}
                    </p>
                </div>
                <div class="flex justify-center gap-4">
                    <a href="{{ url()->previous() }}"
                        class="inline-flex items-center justify-center rounded-lg bg-gray-100 px-6 py-3 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-200 dark:bg-white/5 dark:text-white/90 dark:hover:bg-white/10">
                        Kembali
                    </a>
                    <a href="{{ route('dashboard') }}"
                        class="bg-brand-500 hover:bg-brand-600 inline-flex items-center justify-center rounded-lg px-6 py-3 text-sm font-medium text-white transition-colors">
                        Ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
