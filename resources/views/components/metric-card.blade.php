@props(['title', 'value', 'icon' => null, 'color' => 'primary', 'trend' => null])

@php
$colorClasses = [
    'primary' => 'bg-primary text-white',
    'success' => 'bg-green-500 text-white',
    'warning' => 'bg-yellow-500 text-white',
    'danger' => 'bg-red-500 text-white',
    'info' => 'bg-blue-500 text-white',
];

$iconBgClass = $colorClasses[$color] ?? $colorClasses['primary'];
@endphp

<div class="rounded-sm border border-stroke bg-white py-6 px-7.5 shadow-default dark:border-strokedark dark:bg-boxdark">
    <div class="flex items-center justify-between">
        <div class="flex-1">
            <h4 class="text-title-md font-bold text-black dark:text-white">
                {{ $value }}
            </h4>
            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $title }}</span>

            @if($trend)
                <div class="mt-2 flex items-center gap-1 text-sm">
                    @if($trend > 0)
                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                        </svg>
                        <span class="text-green-500">{{ $trend }}%</span>
                    @else
                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                        </svg>
                        <span class="text-red-500">{{ abs($trend) }}%</span>
                    @endif
                </div>
            @endif
        </div>

        @if($icon)
            <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full {{ $iconBgClass }}">
                {!! $icon !!}
            </div>
        @endif
    </div>
</div>
