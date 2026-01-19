@props(['label' => null, 'checked' => false])

<div class="mb-4 flex items-center">
    <label for="{{ $attributes->get('id', 'toggle-input') }}" class="flex items-center cursor-pointer">
        <div class="relative">
            <input type="checkbox" id="{{ $attributes->get('id', 'toggle-input') }}" class="sr-only"
                {{ $checked ? 'checked' : '' }} {{ $attributes }}>

            <div class="block w-10 h-6 bg-gray-300 dark:bg-gray-700 rounded-full"></div>

            <div
                class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition transform {{ $checked ? 'translate-x-full bg-blue-500' : '' }}">
            </div>
        </div>

        @if ($label)
            <span class="ml-3 text-sm font-medium text-gray-700 dark:text-gray-300">{{ $label }}</span>
        @endif
    </label>

    @error($attributes->get('wire:model') ?? $attributes->get('name'))
        <p class="mt-1 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
    @enderror
</div>