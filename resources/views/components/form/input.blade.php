@props([
    'name' => '',
    'label' => '',
    'type' => 'text',
    'value' => old($name),
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'placeholder' => '',
])

<div class="mb-4">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-2">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif
    
    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ $value }}"
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($required) required @endif
        @if ($disabled) disabled @endif
        @if ($readonly) readonly @endif
        {{ $attributes->merge([
            'class' => 'w-full px-4 py-2 border rounded-lg text-gray-900 ' .
                       'placeholder-gray-400 focus:outline-none focus:ring-2 ' .
                       'focus:ring-offset-0 transition-colors ' .
                       ($errors->has($name) 
                           ? 'border-red-500 focus:ring-red-500' 
                           : 'border-gray-300 focus:ring-pink-500')
        ]) }}
    />
    
    @error($name)
        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
    @enderror
</div>
