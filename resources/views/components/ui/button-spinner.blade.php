@props(['loading' => false, 'text' => 'Simpan', 'loadingText' => 'Memproses...'])

<button
    {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-primary']) }}
    :disabled="$wire.loading || {{ $loading ? 'true' : 'false' }}"
    :class="{ 'btn-loading': $wire.loading || {{ $loading ? 'true' : 'false' }} }"
>
    <span x-show="!($wire.loading || {{ $loading ? 'true' : 'false' }})">{{ $text }}</span>
    <span x-show="$wire.loading || {{ $loading ? 'true' : 'false' }}">{{ $loadingText }}</span>
</button>
