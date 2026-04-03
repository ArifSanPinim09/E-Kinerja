@props(['progress' => 0, 'label' => ''])

<div class="space-y-2">
    @if($label)
        <div class="flex justify-between text-sm">
            <span class="text-gray-700 dark:text-gray-300">{{ $label }}</span>
            <span class="text-gray-500 dark:text-gray-400">{{ $progress }}%</span>
        </div>
    @endif
    <div class="progress-bar">
        <div class="progress-bar-fill" style="width: {{ $progress }}%"></div>
    </div>
</div>
