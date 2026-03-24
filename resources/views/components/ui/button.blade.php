@props([
    'type' => 'button',
    'variant' => 'primary', // primary, secondary, danger
    'size' => 'md', // sm, md, lg
    'disabled' => false,
    'loading' => false,
])

@php
    $baseClasses = 'font-medium rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 flex items-center justify-center gap-2 whitespace-nowrap';
    
    $sizeClasses = match($size) {
        'sm' => 'px-3 py-1.5 text-sm',
        'lg' => 'px-6 py-3 text-lg',
        default => 'px-4 py-2 text-base',
    };
    
    $variantClasses = match($variant) {
        'primary' => 'bg-pink-700 text-white hover:bg-pink-800 focus:ring-pink-500 disabled:bg-gray-400 disabled:cursor-not-allowed',
        'secondary' => 'bg-gray-200 text-gray-900 hover:bg-gray-300 focus:ring-gray-400 disabled:bg-gray-300 disabled:cursor-not-allowed',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500 disabled:bg-gray-400 disabled:cursor-not-allowed',
        default => 'bg-pink-700 text-white hover:bg-pink-800 focus:ring-pink-500',
    };
    
    $finalClasses = "{$baseClasses} {$sizeClasses} {$variantClasses}";
@endphp

<button
    type="{{ $type }}"
    @if ($disabled || $loading) disabled @endif
    {{ $attributes->merge(['class' => $finalClasses]) }}
>
    @if ($loading)
        <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
    @endif
    
    {{ $slot }}
</button>
