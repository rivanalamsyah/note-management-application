@extends('layouts.app')

@section('title', isset($category) ? 'Edit Category' : 'Create Category')

@section('content')
    <section
        class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-950">
        <div
            class="w-full max-w-lg bg-white dark:bg-gray-800 rounded-2xl shadow-xl ring-1 ring-gray-200 dark:ring-gray-700 p-6 sm:p-8 space-y-8">

            {{-- Header --}}
            <header class="text-center border-b border-gray-200 dark:border-gray-700 pb-6">
                <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white">
                    {{ isset($category) ? 'Edit Category' : 'Create New Category' }}
                </h2>
            </header>

            {{-- Form --}}
            <form method="POST"
                action="{{ isset($category) && $category->id ? route('categories.update', $category->id) : route('categories.store') }}"
                class="space-y-6">
                @csrf
                @if (isset($category) && $category->id)
                    @method('PUT')
                @endif


                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Category Name
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $category->name ?? '') }}"
                        required placeholder="e.g., Work, Personal"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm p-3 placeholder-gray-400 dark:placeholder-gray-500 focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Color --}}
                <div>
                    <label for="color" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Category Color
                    </label>
                    <x-color-picker name="color" value="{{ old('color', $category->color ?? '#3b82f6') }}"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
                    @error('color')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div
                    class="flex flex-col sm:flex-row-reverse sm:justify-between gap-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-blue-600 text-white text-lg font-semibold shadow-lg hover:bg-blue-700 transition-all duration-300 transform hover:-translate-y-1 hover:scale-105 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                        <span>{{ isset($category) ? 'Update Category' : 'Create Category' }}</span>
                        <x-heroicon-o-check-circle class="w-6 h-6 transition-transform group-hover:scale-110" />
                    </button>

                    <a href="{{ route('categories.index') }}"
                        class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 text-lg font-medium text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm hover:bg-gray-100 dark:hover:bg-gray-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-105">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const colorInput = document.getElementById('color');
            const colorTextInput = document.getElementById('color_text');

            if (colorInput && colorTextInput) {
                colorInput.addEventListener('input', () => {
                    colorTextInput.value = colorInput.value;
                });

                colorTextInput.addEventListener('input', () => {
                    const hex = colorTextInput.value.trim();
                    if (/^#[0-9A-Fa-f]{6}$/.test(hex)) {
                        colorInput.value = hex;
                    }
                });
            }
        });
    </script>
@endpush
