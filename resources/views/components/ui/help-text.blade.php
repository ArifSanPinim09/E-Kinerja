@props(['inline' => false])

<p {{ $attributes->merge(['class' => $inline ? 'help-text-inline' : 'help-text']) }}>
    {{ $slot }}
</p>
