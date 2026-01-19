@props(['type' => 'primary', 'size' => 'md'])

@php
    $classes = match ($type) {
        'primary' => 'bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white',
        'secondary'
            => 'bg-gray-200 hover:bg-gray-300 active:bg-gray-400 text-gray-800 dark:bg-gray-700 dark:hover:bg-gray-600 dark:active:bg-gray-500 dark:text-gray-200',
        'success' => 'bg-green-600 hover:bg-green-700 active:bg-green-800 text-white',
        'danger' => 'bg-red-600 hover:bg-red-700 active:bg-red-800 text-white',
        'link' => 'text-blue-600 hover:text-blue-700 hover:underline dark:text-blue-400 dark:hover:text-blue-300',
        default => 'bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white',
    };

    $sizeClasses = match ($size) {
        'sm' => 'px-2 py-1 text-xs',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-6 py-3 text-base',
        default => 'px-4 py-2 text-sm',
    };
@endphp

<button
    {{ $attributes->merge(['type' => 'button', 'class' => "$sizeClasses $classes rounded font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200"]) }}>
    {{ $slot }}
</button>