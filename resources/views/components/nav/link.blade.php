@props(['active' => false, 'href' => '#'])

<a href="{{ $href }}" @class([
    'group flex items-center px-2 py-2 text-sm font-medium rounded-md',
    'bg-gray-100 text-gray-900 dark:bg-gray-700 dark:text-white' => $active,
    'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' => !$active,
])>
    {{-- Icon slot --}}
    <span class="flex-shrink-0 -ml-1 mr-3 h-6 w-6 text-gray-400 group-hover:text-gray-500 dark:group-hover:text-gray-300">
        {{ $icon ?? '' }}
    </span>

    {{-- Label slot atau fallback ke $slot --}}
    <span class="truncate">
        {{ $label ?? $slot }}
    </span>
</a>
