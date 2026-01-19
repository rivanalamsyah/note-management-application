@extends('layouts.app')

@section('title', $note->title)

@section('content')
    <div
        class="max-w-3xl mx-auto bg-white dark:bg-gray-800 shadow-lg rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 transition-all duration-300">

        {{-- Header Section --}}
        <div
            class="px-6 py-6 border-b border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-3">
                    @if ($note->is_pinned)
                        <x-heroicon-o-map-pin class="h-5 w-5 text-yellow-400" />
                    @endif
                    <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
                        {{ $note->title }}
                    </h1>
                </div>

                <div class="mt-2 flex items-center flex-wrap text-sm text-gray-500 dark:text-gray-400 gap-x-6 gap-y-2">
                    <div class="flex items-center">
                        <x-heroicon-o-calendar class="mr-1.5 h-4 w-4" />
                        <span>{{ $note->created_at->format('M d, Y') }}</span>
                    </div>

                    @if ($note->category)
                        <div class="flex items-center">
                            <span class="inline-block h-3 w-3 rounded-full mr-1.5"
                                style="background-color: {{ $note->category->color }}"></span>
                            <span class="capitalize">{{ $note->category->name }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex space-x-2">
                <a href="{{ route('notes.edit', $note->id) }}"
                    class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium text-gray-800 dark:text-white bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                    <x-heroicon-o-pencil-square class="h-5 w-5 mr-1.5" />
                    Edit
                </a>

                <form action="{{ route('notes.destroy', $note->id) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this note?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium text-white bg-red-600 hover:bg-red-500 transition">
                        <x-heroicon-o-trash class="h-5 w-5 mr-1.5" />
                        Delete
                    </button>
                </form>
            </div>
        </div>

        {{-- Content Section --}}
        <div class="px-6 py-6 prose dark:prose-invert max-w-none leading-relaxed text-base">
            {!! Str::markdown($note->content) !!}
        </div>

        {{-- Reminder Section --}}
        @if ($note->reminder_at)
            <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                    <x-heroicon-o-bell-alert class="h-5 w-5" />
                    <span class="italic">Reminder set for {{ $note->reminder_at->format('M j, Y g:i A') }}</span>
                </div>
            </div>
        @endif
    </div>
@endsection
