@props([
    'title' => '',
    'sekolah' => null,
    'periode' => null,
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            @page {
                margin: 2cm;
            }
        }
    </style>
</head>
<body class="bg-white">
    <!-- Print Header -->
    <header class="print-header mb-6">
        <div class="text-center">
            @if($sekolah)
                <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $sekolah->nama }}</h1>
                <p class="text-sm text-gray-600">{{ $sekolah->alamat }}</p>
                <p class="text-sm text-gray-600">Telp: {{ $sekolah->telepon }}</p>
            @else
                <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ config('app.name') }}</h1>
            @endif
        </div>
        <div class="mt-4 pt-4 border-t border-gray-300">
            <h2 class="text-xl font-semibold text-gray-900 text-center">{{ $title }}</h2>
            @if($periode)
                <p class="text-sm text-gray-600 text-center mt-2">
                    Periode: {{ $periode->nama_periode }} ({{ $periode->tahun_ajaran }})
                </p>
            @endif
        </div>
    </header>

    <!-- Main Content -->
    <main class="print-container">
        {{ $slot }}
    </main>

    <!-- Print Footer -->
    <footer class="print-footer mt-8 pt-4 border-t border-gray-300">
        <div class="flex justify-between items-center text-sm text-gray-600">
            <div>
                <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB</p>
            </div>
            <div class="text-right">
                <p>{{ config('app.name') }}</p>
            </div>
        </div>
    </footer>

    <!-- Print Button (hidden when printing) -->
    <div class="no-print fixed bottom-4 right-4">
        <x-ui.print-button />
    </div>
</body>
</html>
