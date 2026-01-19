<div>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="w-full sm:w-64">
            <input type="text" wire:model.debounce.300ms="search" placeholder="Search notes..."
                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
        </div>

        <div class="flex items-center space-x-3">
            <div class="w-full sm:w-48">
                <select wire:model="category"
                    class="block w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-base focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <a href="{{ route('notes.create') }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                <x-heroicon-o-plus class="-ml-0.5 mr-1.5 h-5 w-5" />
                New Note
            </a>
        </div>
    </div>

    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 rounded-lg">
        <table class="min-w-full divide-y divide-gray-300">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">
                        <button type="button" class="group inline-flex" wire:click="sortBy('title')">
                            Title
                            <span class="ml-2 flex-none rounded text-gray-400 group-hover:visible group-focus:visible">
                                @if ($sortField === 'title' && $sortDirection === 'asc')
                                    <x-heroicon-o-chevron-up class="h-5 w-5" />
                                @elseif($sortField === 'title' && $sortDirection === 'desc')
                                    <x-heroicon-o-chevron-down class="h-5 w-5" />
                                @else
                                    <x-heroicon-o-arrows-up-down class="h-5 w-5" />
                                @endif
                            </span>
                        </button>
                    </th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                        Category
                    </th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                        <button type="button" class="group inline-flex" wire:click="sortBy('created_at')">
                            Date
                            <span class="ml-2 flex-none rounded text-gray-400 group-hover:visible group-focus:visible">
                                @if ($sortField === 'created_at' && $sortDirection === 'asc')
                                    <x-heroicon-o-chevron-up class="h-5 w-5" />
                                @elseif($sortField === 'created_at' && $sortDirection === 'desc')
                                    <x-heroicon-o-chevron-down class="h-5 w-5" />
                                @else
                                    <x-heroicon-o-arrows-up-down class="h-5 w-5" />
                                @endif
                            </span>
                        </button>
                    </th>
                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                        <span class="sr-only">Actions</span>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($notes as $note)
                    <tr>
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                            <div class="flex items-center">
                                @if ($note->is_pinned)
                                    <x-heroicon-o-map-pin class="h-4 w-4 text-yellow-500 mr-2" />
                                @endif
                                <a href="{{ route('notes.show', $note) }}"
                                    class="hover:text-blue-600">{{ $note->title }}</a>
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            @if ($note->category)
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    style="background-color: {{ $note->category->color }}20; color: {{ $note->category->color }};">
                                    {{ $note->category->name }}
                                </span>
                            @else
                                <span class="text-gray-400">No category</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                            {{ $note->created_at->format('M d, Y') }}
                        </td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                            <div class="flex items-center justify-end space-x-3">
                                <a href="{{ route('notes.edit', $note) }}" class="text-blue-600 hover:text-blue-900">
                                    <x-heroicon-o-pencil-square class="h-5 w-5" />
                                    <span class="sr-only">Edit</span>
                                </a>
                                <button wire:click="confirmNoteDeletion({{ $note->id }})"
                                    class="text-red-600 hover:text-red-900">
                                    <x-heroicon-o-trash class="h-5 w-5" />
                                    <span class="sr-only">Delete</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">
                            <div class="flex flex-col items-center justify-center py-12">
                                <x-heroicon-o-document-text class="mx-auto h-12 w-12 text-gray-400" />
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No notes</h3>
                                <p class="mt-1 text-sm text-gray-500">Get started by creating a new note.</p>
                                <div class="mt-6">
                                    <a href="{{ route('notes.create') }}"
                                        class="inline-flex items-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                                        <x-heroicon-o-plus class="-ml-0.5 mr-1.5 h-5 w-5" />
                                        New Note
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($notes->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $notes->links() }}
            </div>
        @endif
    </div>

    <!-- Delete confirmation modal -->
    <x-confirmation-modal wire:model="confirmingNoteDeletion">
        <x-slot name="title">
            Delete Note
        </x-slot>

        <x-slot name="content">
            Are you sure you want to delete this note? This action cannot be undone.
        </x-slot>

        <x-slot name="footer">
            <button type="button"
                class="rounded-md border border-gray-300 bg-white py-2 px-4 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                wire:click="$set('confirmingNoteDeletion', false)">
                Cancel
            </button>

            <button type="button"
                class="ml-3 inline-flex justify-center rounded-md border border-transparent bg-red-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                wire:click="deleteNote">
                Delete
            </button>
        </x-slot>
    </x-confirmation-modal>
</div>
