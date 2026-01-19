@extends('layouts.app')

@section('title', 'Categories')

@section('content')
    <section
        class="min-h-screen py-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-950 space-y-10">

        {{-- Page Header --}}
        <header
            class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 border-b border-gray-200 dark:border-gray-700 pb-6">
            <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white">Manage Categories</h1>
            <a href="{{ route('categories.create') }}"
                class="inline-flex items-center gap-2 px-6 py-3 text-lg font-semibold rounded-xl bg-blue-600 text-white shadow-lg
                      hover:bg-blue-700 transition-all duration-300 transform hover:-translate-y-1 hover:scale-105 focus-visible:outline-blue-600">
                <x-heroicon-o-plus class="w-6 h-6 group-hover:rotate-12 transition-transform" />
                <span>Add Category</span>
            </a>
        </header>

        {{-- Categories Grid --}}
        <div class="rounded-2xl shadow-xl ring-1 ring-gray-200 dark:ring-gray-700 overflow-hidden bg-white dark:bg-gray-800">
            @if ($categories->isNotEmpty())
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 divide-x divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach ($categories as $category)
                        <div
                            class="group p-6 bg-white dark:bg-gray-800 hover:bg-blue-50 dark:hover:bg-gray-750 transition-colors relative">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <span
                                            class="inline-block w-5 h-5 rounded-full shadow-md ring-1 ring-gray-300 dark:ring-gray-600"
                                            style="background-color: {{ $category->color }}"></span>
                                        <h2 class="text-xl font-bold text-gray-900 dark:text-white truncate">
                                            <a href="{{ route('categories.show', $category) }}"
                                                class="hover:text-blue-600 dark:hover:text-blue-400 focus:outline-none focus:underline">
                                                {{ $category->name }}
                                            </a>
                                        </h2>
                                    </div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        <x-heroicon-o-document-text class="w-4 h-4 inline-block mr-1 -mt-0.5" />
                                        {{ $category->notes_count }} {{ Str::plural('note', $category->notes_count) }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('categories.edit', $category) }}"
                                        class="p-2 rounded-full hover:bg-blue-100 dark:hover:bg-gray-700 text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        title="Edit">
                                        <x-heroicon-o-pencil-square class="w-5 h-5" />
                                    </a>
                                    <button type="button"
                                        class="p-2 rounded-full hover:bg-red-100 dark:hover:bg-gray-700 text-gray-400 hover:text-red-600 dark:hover:text-red-400 focus:outline-none focus:ring-2 focus:ring-red-500"
                                        data-category-id="{{ $category->id }}" data-category-name="{{ $category->name }}"
                                        data-delete-url="{{ route('categories.destroy', $category) }}"
                                        onclick="showDeleteModal(this)" title="Delete">
                                        <x-heroicon-o-trash class="w-5 h-5" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                {{-- Empty State --}}
                <div class="p-12 flex flex-col items-center justify-center text-center space-y-4">
                    <x-heroicon-o-tag class="w-20 h-20 text-gray-300 dark:text-gray-600" />
                    <h3 class="text-2xl font-semibold text-gray-900 dark:text-white">No categories yet</h3>
                    <p class="text-base text-gray-500 dark:text-gray-400 max-w-md">
                        You haven't created any categories yet. Start by adding your first one.
                    </p>
                    <a href="{{ route('categories.create') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 text-lg font-semibold rounded-xl bg-blue-600 text-white shadow-lg
                              hover:bg-blue-700 transform hover:-translate-y-1 hover:scale-105 transition-all duration-300">
                        <x-heroicon-o-plus class="w-6 h-6" />
                        <span>Create Category</span>
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- Modal: Delete Confirmation --}}
    <div id="deleteModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true"
        aria-labelledby="modal-title">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div
                class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <div class="px-6 py-5 sm:p-6">
                    <div class="sm:flex sm:items-start">
                        <div
                            class="flex-shrink-0 flex items-center justify-center w-12 h-12 rounded-full bg-red-100 sm:w-10 sm:h-10">
                            <x-heroicon-o-exclamation-triangle class="w-6 h-6 text-red-600" />
                        </div>
                        <div class="mt-3 sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white" id="modal-title">
                                Delete Category
                            </h3>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                Are you sure you want to delete "<strong id="categoryNameSpan"></strong>"?
                                All associated notes will become uncategorized. This action is irreversible.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 sm:flex sm:flex-row-reverse">
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex justify-center px-4 py-2 bg-red-600 text-white font-medium rounded-md shadow-sm hover:bg-red-700 focus:ring-2 focus:ring-red-500">
                            Delete
                        </button>
                    </form>
                    <button type="button" onclick="hideDeleteModal()"
                        class="mt-3 sm:mt-0 sm:ml-3 inline-flex justify-center px-4 py-2 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-md shadow-sm hover:bg-gray-100 dark:hover:bg-gray-750 focus:ring-2 focus:ring-blue-500">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const deleteModal = document.getElementById('deleteModal');
        const categoryNameSpan = document.getElementById('categoryNameSpan');
        const deleteForm = document.getElementById('deleteForm');

        function showDeleteModal(button) {
            const name = button.dataset.categoryName;
            const url = button.dataset.deleteUrl;
            categoryNameSpan.textContent = name;
            deleteForm.action = url;
            deleteModal.classList.remove('hidden');
        }

        function hideDeleteModal() {
            deleteModal.classList.add('hidden');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !deleteModal.classList.contains('hidden')) {
                hideDeleteModal();
            }
        });

        deleteModal.addEventListener('click', (e) => {
            if (e.target === deleteModal) hideDeleteModal();
        });
    </script>
@endpush
