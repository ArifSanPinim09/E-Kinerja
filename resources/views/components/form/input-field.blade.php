@props([
    'label' => '',
    'name' => '',
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'helpText' => '',
    'helpTooltip' => '',
    'example' => '',
    'error' => '',
])

<div class="form-col mb-4">
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            {{ $label }}
            @if($required)
                <span class="text-error-500" aria-label="wajib diisi">*</span>
            @endif
            @if($helpTooltip)
                <x-ui.help-icon :tooltip="$helpTooltip" />
            @endif
        </label>
    @endif

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        aria-required="{{ $required ? 'true' : 'false' }}"
        aria-invalid="{{ $error ? 'true' : 'false' }}"
        @if($error) aria-describedby="{{ $name }}-error" @endif
        @if($helpText) aria-describedby="{{ $name }}-help" @endif
        {{ $attributes->merge(['class' => 'w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-4 py-2.5 text-gray-900 dark:text-white focus:border-brand-500 focus:ring-brand-500 disabled:opacity-50 disabled:cursor-not-allowed']) }}
    />

    @if($helpText)
        <x-ui.help-text id="{{ $name }}-help">{{ $helpText }}</x-ui.help-text>
    @endif

    @if($example)
        <x-ui.input-example :example="$example" />
    @endif

    @if($error)
        <p class="error-message" id="{{ $name }}-error" role="alert">
            {{ $error }}
        </p>
    @elseif($errors->has($name))
        <p class="error-message" id="{{ $name }}-error" role="alert">
            {{ $errors->first($name) }}
        </p>
    @endif
</div>
