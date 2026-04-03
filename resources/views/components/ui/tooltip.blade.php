@props(['text' => '', 'position' => 'top'])

<div class="tooltip-wrapper inline-block">
    {{ $slot }}
    <div class="tooltip" role="tooltip">
        {{ $text }}
    </div>
</div>
