@props(['show' => false, 'message' => 'Memuat data...'])

<div
    x-data="{ show: {{ $show ? 'true' : 'false' }} }"
    x-show="show"
    x-cloak
    class="loading-overlay"
    style="display: none;"
>
    <div class="loading-overlay-content">
        <div class="spinner"></div>
        <p class="text-gray-700 dark:text-gray-300 font-medium">{{ $message }}</p>
    </div>
</div>
