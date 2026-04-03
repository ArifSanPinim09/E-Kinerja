@extends('layouts.app')

@section('content')
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Sekolah</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Perbarui informasi sekolah</p>
      </div>
      <a href="{{ route('super-admin.sekolah.index') }}"
         class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-white/90 dark:border-gray-700 dark:hover:bg-gray-700">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
      </a>
    </div>

    <!-- Form -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] md:p-8">
      <form method="POST" action="{{ route('super-admin.sekolah.update', $sekolah->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
          <label for="yayasan_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Yayasan <span class="text-red-500">*</span>
          </label>
          <select name="yayasan_id"
                  id="yayasan_id"
                  required
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('yayasan_id') border-red-500 @enderror">
            <option value="">Pilih Yayasan</option>
            @foreach($yayasanList as $yayasan)
              <option value="{{ $yayasan->id }}" {{ old('yayasan_id', $sekolah->yayasan_id) == $yayasan->id ? 'selected' : '' }}>
                {{ $yayasan->nama }}
              </option>
            @endforeach
          </select>
          @error('yayasan_id')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="nama" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Nama Sekolah <span class="text-red-500">*</span>
          </label>
          <input type="text"
                 name="nama"
                 id="nama"
                 value="{{ old('nama', $sekolah->nama) }}"
                 required
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('nama') border-red-500 @enderror"
                 placeholder="Masukkan nama sekolah">
          @error('nama')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="npsn" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            NPSN <span class="text-red-500">*</span>
          </label>
          <input type="text"
                 name="npsn"
                 id="npsn"
                 value="{{ old('npsn', $sekolah->npsn) }}"
                 required
                 maxlength="20"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('npsn') border-red-500 @enderror"
                 placeholder="Masukkan NPSN">
          @error('npsn')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="alamat" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Alamat <span class="text-red-500">*</span>
          </label>
          <textarea name="alamat"
                    id="alamat"
                    rows="3"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('alamat') border-red-500 @enderror"
                    placeholder="Masukkan alamat lengkap sekolah">{{ old('alamat', $sekolah->alamat) }}</textarea>
          @error('alamat')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="telepon" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Telepon <span class="text-red-500">*</span>
          </label>
          <input type="text"
                 name="telepon"
                 id="telepon"
                 value="{{ old('telepon', $sekolah->telepon) }}"
                 required
                 maxlength="20"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:text-white/90 @error('telepon') border-red-500 @enderror"
                 placeholder="Contoh: 021-12345678 atau 08123456789">
          @error('telepon')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
          @enderror
        </div>

        <div class="flex items-center gap-3 pt-4">
          <button type="submit"
                  class="px-6 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
            Perbarui
          </button>
          <a href="{{ route('super-admin.sekolah.index') }}"
             class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:bg-gray-800 dark:text-white/90 dark:hover:bg-gray-700">
            Batal
          </a>
        </div>
      </form>
    </div>
  </div>
@endsection
