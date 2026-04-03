@props([
    'label' => '',
    'name' => '',
    'value' => '',
    'required' => false,
    'helpText' => '',
    'helpTooltip' => '',
    'error' => '',
    'options' => [],
    'placeholder' => 'Pilih...',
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

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $required ? 'required' : '' }}
        aria-required="{{ $required ? 'true' : 'false' }}"
        aria-invalid="{{ $error ? 'true' : 'false' }}"
        @if($error) aria-describedby="{{ $name }}-error" @endif
        @if($helpText) aria-describedby="{{ $name }}-help" @endif
        {{ $attributes->merge(['class' => 'w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-4 py-2.5 text-gray-900 dark:text-white focus:border-brand-500 focus:ring-brand-500 disabled:opacity-50 disabled:cursor-not-allowed']) }}
    >
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" {{ old($name, $value) == $optionValue ? 'selected' : '' }}>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>

    @if($helpText)
        <x-ui.help-text id="{{ $name }}-help">{{ $helpText }}</x-ui.help-text>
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
