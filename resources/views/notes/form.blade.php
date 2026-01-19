@extends('layouts.app')

@section('title', isset($note) && $note->id ? 'Edit Note' : 'Create Note')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-200 dark:border-gray-700">

            {{-- Header --}}
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-5">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-white">
                        {{ isset($note) && $note->id ? 'Edit Note' : 'Create New Note' }}
                    </h2>

                    @if (isset($note) && $note->id)
                        <a href="{{ route('notes.show', ['note' => $note->id]) }}"
                            class="p-1.5 rounded-full bg-white/10 hover:bg-white/20 transition duration-150" title="View">
                            <x-heroicon-o-eye class="h-5 w-5 text-white" />
                        </a>
                    @endif
                </div>
            </div>

            {{-- Form --}}
            <form
                action="{{ isset($note) && $note->id ? route('notes.update', ['note' => $note->id]) : route('notes.store') }}"
                method="POST" class="p-6">
                @csrf
                @if (isset($note) && $note->id)
                    @method('PUT')
                @endif

                <div class="space-y-6">

                    {{-- Title --}}
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Title
                            *</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <x-heroicon-o-bookmark class="h-5 w-5 text-gray-400" />
                            </div>
                            <input type="text" id="title" name="title"
                                value="{{ old('title', $note->title ?? '') }}" required placeholder="Note title"
                                class="block w-full pl-10 pr-3 py-2.5 rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white placeholder-gray-400">
                        </div>
                        @error('title')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Content --}}
                    <div>
                        <label for="content"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Content</label>
                        <textarea id="content" name="content" rows="10" placeholder="Write your note content here..."
                            class="block w-full px-3 py-2.5 rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white placeholder-gray-400">{{ old('content', $note->content ?? '') }}</textarea>
                        @error('content')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Category & Reminder --}}
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        {{-- Category --}}
                        <div>
                            <label for="category_id"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <x-heroicon-o-tag class="h-5 w-5 text-gray-400" />
                                </div>
                                <select name="category_id" id="category_id"
                                    class="appearance-none block w-full pl-10 pr-10 py-2.5 rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                                    <option value="">No category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected(old('category_id', $note->category_id ?? '') == $category->id)>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <x-heroicon-o-chevron-down class="h-5 w-5 text-gray-400" />
                                </div>
                            </div>
                            @error('category_id')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Reminder --}}
                        <div>
                            <label for="reminder_at"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Reminder</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <x-heroicon-o-bell-alert class="h-5 w-5 text-gray-400" />
                                </div>
                                <input type="datetime-local" name="reminder_at" id="reminder_at"
                                    value="{{ old('reminder_at', isset($note->reminder_at) ? $note->reminder_at->format('Y-m-d\TH:i') : '') }}"
                                    class="block w-full pl-10 pr-3 py-2.5 rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white sm:text-sm">
                            </div>
                            @error('reminder_at')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Status Options --}}
                    <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                        <div class="flex items-center space-x-4">
                            {{-- Pinned --}}
                            <div class="flex items-center">
                                <input type="checkbox" id="is_pinned" name="is_pinned" @checked(old('is_pinned', $note->is_pinned ?? false))
                                    class="h-5 w-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                                <label for="is_pinned" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Pin to top
                                </label>
                            </div>

                            {{-- Completed --}}
                            @if (isset($note) && Schema::hasColumn('notes', 'is_completed'))
                                <div class="flex items-center">
                                    <input type="checkbox" id="is_completed" name="is_completed"
                                        @checked(old('is_completed', $note->is_completed ?? false))
                                        class="h-5 w-5 rounded border-gray-300 text-green-600 focus:ring-green-500 dark:border-gray-600 dark:bg-gray-700">
                                    <label for="is_completed"
                                        class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Mark as completed
                                    </label>
                                </div>
                            @endif
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex space-x-3">
                            <a href="{{ route('notes.index') }}"
                                class="inline-flex items-center px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                Cancel
                            </a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2.5 rounded-lg shadow-sm text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transform hover:scale-[1.02]">
                                <x-heroicon-o-check class="h-5 w-5 mr-2" />
                                {{ isset($note) && $note->id ? 'Update Note' : 'Create Note' }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            const textarea = document.getElementById('content');
            if (textarea) {
                textarea.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = (this.scrollHeight) + 'px';
                });
                textarea.dispatchEvent(new Event('input'));
            }
        </script>
    @endpush
@endsection
