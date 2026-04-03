@props(['caption' => ''])

<div class="table-responsive">
    <table {{ $attributes->merge(['class' => 'w-full']) }} role="table">
        @if($caption)
            <caption class="sr-only">{{ $caption }}</caption>
        @endif
        {{ $slot }}
    </table>
</div>
