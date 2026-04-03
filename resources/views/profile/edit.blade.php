@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl">
    <!-- Breadcrumb -->
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-title-md2 font-bold text-black dark:text-white">
            Profil Saya
        </h2>
        <nav>
            <ol class="flex items-center gap-2">
                <li>
                    <a class="font-medium text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400" href="{{ route(str_replace('_', '-', auth()->user()->role) . '.dashboard') }}">Dashboard /</a>
                </li>
                <li class="font-medium text-blue-600 dark:text-blue-400">Profil</li>
            </ol>
        </nav>
    </div>

    <div class="grid grid-cols-1 gap-6">
        <!-- Profile Information Card -->
        <div class="rounded-2xl border border-gray-200 bg-white shadow-default dark:border-gray-800 dark:bg-gray-900">
            <div class="border-b border-gray-200 px-7 py-4 dark:border-gray-800">
                <h3 class="font-medium text-black dark:text-white">
                    Informasi Profil
                </h3>
            </div>
            <div class="p-7">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Profile Photo -->
                    <div class="mb-5.5 flex flex-col gap-5.5 sm:flex-row">
                        <div class="w-full sm:w-1/3">
                            <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                                Foto Profil
                            </label>
                            <div class="flex items-center gap-4">
                                <div class="h-20 w-20 rounded-full overflow-hidden bg-gray-100 dark:bg-gray-800">
                                    @if($user->photo)
                                        <img src="{{ Storage::url($user->photo) }}" alt="Profile" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-2xl font-semibold text-gray-400">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <input type="file" name="photo" id="photo" accept="image/jpeg,image/png" class="hidden">
                                    <label for="photo" class="cursor-pointer inline-flex items-center justify-center rounded-md bg-blue-600 px-5 py-2.5 text-center font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                                        Pilih Foto
                                    </label>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">JPG atau PNG. Maksimal 2MB</p>
                                </div>
                            </div>
                            @error('photo')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Name -->
                    <div class="mb-5.5">
                        <label class="mb-3 block text-sm font-medium text-black dark:text-white" for="name">
                            Nama Lengkap
                        </label>
                        <input
                            class="w-full rounded border border-gray-300 bg-white py-3 px-4.5 text-black focus:border-blue-500 focus-visible:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-blue-500"
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $user->name) }}"
                            required
                        />
                        @error('name')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-5.5">
                        <label class="mb-3 block text-sm font-medium text-black dark:text-white" for="email">
                            Email
                        </label>
                        <input
                            class="w-full rounded border border-gray-300 bg-white py-3 px-4.5 text-black focus:border-blue-500 focus-visible:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-blue-500"
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email', $user->email) }}"
                            required
                        />
                        @error('email')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- NIP (for Guru only) -->
                    @if($user->role === 'guru')
                    <div class="mb-5.5">
                        <label class="mb-3 block text-sm font-medium text-black dark:text-white" for="nip">
                            NIP
                        </label>
                        <input
                            class="w-full rounded border border-gray-300 bg-gray-50 py-3 px-4.5 text-gray-600 dark:border-gray-600 dark:bg-gray-600 dark:text-gray-300"
                            type="text"
                            id="nip"
                            value="{{ $user->nip }}"
                            disabled
                            readonly
                        />
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">NIP tidak dapat diubah</p>
                    </div>

                    <!-- Mata Pelajaran -->
                    <div class="mb-5.5">
                        <label class="mb-3 block text-sm font-medium text-black dark:text-white" for="mata_pelajaran">
                            Mata Pelajaran
                        </label>
                        <input
                            class="w-full rounded border border-gray-300 bg-white py-3 px-4.5 text-black focus:border-blue-500 focus-visible:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-blue-500"
                            type="text"
                            name="mata_pelajaran"
                            id="mata_pelajaran"
                            value="{{ old('mata_pelajaran', $user->mata_pelajaran) }}"
                        />
                        @error('mata_pelajaran')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    @endif

                    <!-- Sekolah (read-only) -->
                    @if($user->sekolah)
                    <div class="mb-5.5">
                        <label class="mb-3 block text-sm font-medium text-black dark:text-white" for="sekolah">
                            Sekolah
                        </label>
                        <input
                            class="w-full rounded border border-gray-300 bg-gray-50 py-3 px-4.5 text-gray-600 dark:border-gray-600 dark:bg-gray-600 dark:text-gray-300"
                            type="text"
                            id="sekolah"
                            value="{{ $user->sekolah->nama }}"
                            disabled
                            readonly
                        />
                    </div>
                    @endif

                    <!-- Role (read-only) -->
                    <div class="mb-5.5">
                        <label class="mb-3 block text-sm font-medium text-black dark:text-white" for="role">
                            Role
                        </label>
                        <input
                            class="w-full rounded border border-gray-300 bg-gray-50 py-3 px-4.5 text-gray-600 dark:border-gray-600 dark:bg-gray-600 dark:text-gray-300"
                            type="text"
                            id="role"
                            value="{{ ucwords(str_replace('_', ' ', $user->role)) }}"
                            disabled
                            readonly
                        />
                    </div>

                    <div class="flex justify-end gap-4">
                        <button type="submit" class="flex justify-center rounded bg-blue-600 px-6 py-2.5 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Change Password Card -->
        <div class="rounded-2xl border border-gray-200 bg-white shadow-default dark:border-gray-800 dark:bg-gray-900">
            <div class="border-b border-gray-200 px-7 py-4 dark:border-gray-800">
                <h3 class="font-medium text-black dark:text-white">
                    Ubah Password
                </h3>
            </div>
            <div class="p-7">
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Current Password -->
                    <div class="mb-5.5">
                        <label class="mb-3 block text-sm font-medium text-black dark:text-white" for="current_password">
                            Password Saat Ini
                        </label>
                        <div class="relative">
                            <input
                                class="w-full rounded border border-gray-300 bg-white py-3 px-4.5 pr-12 text-black focus:border-blue-500 focus-visible:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-blue-500"
                                type="password"
                                name="current_password"
                                id="current_password"
                                required
                            />
                            <button
                                type="button"
                                data-password-toggle="current_password"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 focus:outline-none"
                            >
                                <svg data-icon="show" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg data-icon="hide" class="h-5 w-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- New Password -->
                    <div class="mb-5.5">
                        <label class="mb-3 block text-sm font-medium text-black dark:text-white" for="new_password">
                            Password Baru
                        </label>
                        <div class="relative">
                            <input
                                class="w-full rounded border border-gray-300 bg-white py-3 px-4.5 pr-12 text-black focus:border-blue-500 focus-visible:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-blue-500"
                                type="password"
                                name="new_password"
                                id="new_password"
                                required
                            />
                            <button
                                type="button"
                                data-password-toggle="new_password"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 focus:outline-none"
                            >
                                <svg data-icon="show" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg data-icon="hide" class="h-5 w-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Minimal 8 karakter</p>
                        @error('new_password')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-5.5">
                        <label class="mb-3 block text-sm font-medium text-black dark:text-white" for="new_password_confirmation">
                            Konfirmasi Password Baru
                        </label>
                        <div class="relative">
                            <input
                                class="w-full rounded border border-gray-300 bg-white py-3 px-4.5 pr-12 text-black focus:border-blue-500 focus-visible:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-blue-500"
                                type="password"
                                name="new_password_confirmation"
                                id="new_password_confirmation"
                                required
                            />
                            <button
                                type="button"
                                data-password-toggle="new_password_confirmation"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 focus:outline-none"
                            >
                                <svg data-icon="show" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg data-icon="hide" class="h-5 w-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        @error('new_password_confirmation')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-4">
                        <button type="submit" class="flex justify-center rounded bg-green-600 px-6 py-2.5 font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                            Ubah Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notifications -->
@if(session('success'))
<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
     class="fixed top-4 right-4 z-9999 flex items-center gap-3 rounded-lg bg-green-500 px-6 py-4 text-white shadow-lg">
    <span>{{ session('success') }}</span>
    <button @click="show = false" class="ml-4">
        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
            <path d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/>
        </svg>
    </button>
</div>
@endif
@endsection
