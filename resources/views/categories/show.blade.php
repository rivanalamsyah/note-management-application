@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <section
        class="min-h-screen py-10 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-950 space-y-10">

        {{-- Header --}}
        <div
            class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 border-b pb-6 border-gray-200 dark:border-gray-700">
            <div class="flex items-center space-x-4">
                <span class="h-8 w-8 rounded-full shadow ring-1 ring-gray-300 dark:ring-gray-600"
                    style="background-color: {{ $category->color }}"></span>
                <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white">{{ $category->name }}</h1>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                {{-- Back --}}
                <a href="{{ route('categories.index') }}"
                    class="inline-flex items-center justify-center px-6 py-3 rounded-xl border border-gray-300 dark:border-gray-600 text-lg font-medium text-gray-700 dark:text-gray-300 shadow-sm
                          hover:bg-gray-100 dark:hover:bg-gray-700 transition transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 group">
                    <x-heroicon-o-arrow-left
                        class="-ml-1 mr-2 h-6 w-6 text-gray-600 dark:text-gray-300 group-hover:-translate-x-1 transition-transform" />
                    Back to Categories
                </a>

                {{-- Edit --}}
                <a href="{{ route('categories.edit', $category) }}"
                    class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-blue-600 text-lg font-semibold text-white shadow-lg
                          hover:bg-blue-700 transition transform hover:-translate-y-1 hover:scale-105 focus:outline focus:outline-2 focus:outline-offset-2 focus:outline-blue-600 group">
                    <x-heroicon-o-pencil-square
                        class="-ml-1 mr-2 h-6 w-6 text-white group-hover:rotate-12 transition-transform" />
                    Edit Category
                </a>

                {{-- Delete --}}
                <button type="button"
                    class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-red-600 text-lg font-semibold text-white shadow-lg
                               hover:bg-red-700 transition transform hover:-translate-y-1 hover:scale-105 focus:outline focus:outline-2 focus:outline-offset-2 focus:outline-red-600 group"
                    data-category-id="{{ $category->id }}" data-category-name="{{ $category->name }}"
                    data-delete-url="{{ route('categories.destroy', $category) }}" onclick="showDeleteModal(this)">
                    <x-heroicon-o-trash class="-ml-1 mr-2 h-6 w-6 text-white group-hover:rotate-12 transition-transform" />
                    Delete Category
                </button>
            </div>
        </div>

        {{-- Notes List --}}
        <div
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl ring-1 ring-gray-100 dark:ring-gray-700 overflow-hidden">
            @if ($notes->isNotEmpty())
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach ($notes as $note)
                        <a href="{{ route('notes.show', $note) }}"
                            class="block p-6 hover:bg-blue-50 dark:hover:bg-gray-750 transition duration-200 ease-in-out group">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-1">
                                        {{ $note->title }}
                                    </h2>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2">
                                        {{ $note->content }}
                                    </p>
                                    <div class="mt-3 flex items-center gap-6 text-sm text-gray-500 dark:text-gray-400">
                                        <div class="flex items-center">
                                            <x-heroicon-o-calendar class="h-5 w-5 mr-2 text-gray-400 dark:text-gray-500" />
                                            {{ $note->created_at->format('M d, Y') }}
                                        </div>
                                        @if ($note->is_pinned)
                                            <div class="flex items-center">
                                                <x-heroicon-o-map-pin class="h-5 w-5 mr-2 text-yellow-500" />
                                                <span class="font-medium">Pinned Note</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Hover Icon --}}
                                <div class="opacity-0 group-hover:opacity-100 transition-opacity self-center">
                                    <x-heroicon-o-arrow-right
                                        class="h-6 w-6 text-gray-400 group-hover:text-blue-600 transition-colors" />
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if ($notes->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                        {{ $notes->links() }}
                    </div>
                @endif
            @else
                {{-- Empty State --}}
                <div class="flex flex-col items-center text-center py-12">
                    <x-heroicon-o-document-text class="h-20 w-20 text-gray-300 dark:text-gray-600 mb-4" />
                    <h3 class="text-2xl font-semibold text-gray-900 dark:text-white">No notes in this category yet!</h3>
                    <p class="mt-2 text-base text-gray-500 dark:text-gray-400 max-w-sm">
                        Start organizing by creating your first note and assigning it to
                        "<strong>{{ $category->name }}</strong>".
                    </p>
                    <div class="mt-6">
                        <a href="{{ route('notes.create', ['category_id' => $category->id]) }}"
                            class="inline-flex items-center px-6 py-3 rounded-xl bg-blue-600 text-white text-lg font-semibold shadow-lg
                                  hover:bg-blue-700 transform transition-all hover:-translate-y-1 hover:scale-105 group">
                            <x-heroicon-o-plus
                                class="-ml-1 mr-2 h-6 w-6 text-white group-hover:rotate-12 transition-transform" />
                            Create New Note
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Delete Confirmation Modal --}}
    <x-modal.delete-confirmation />
@endsection

@push('scripts')
    <script>
        let deleteModal = document.getElementById('deleteModal');
        let categoryNameSpan = document.getElementById('categoryNameSpan');
        let deleteForm = document.getElementById('deleteForm');

        function showDeleteModal(button) {
            categoryNameSpan.textContent = button.dataset.categoryName;
            deleteForm.action = button.dataset.deleteUrl;
            deleteModal.classList.remove('hidden');
        }

        function hideDeleteModal() {
            deleteModal.classList.add('hidden');
        }

        // Close modal when clicking outside
        deleteModal.addEventListener('click', (e) => {
            if (e.target === deleteModal) hideDeleteModal();
        });

        // Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !deleteModal.classList.contains('hidden')) hideDeleteModal();
        });
    </script>
@endpush
