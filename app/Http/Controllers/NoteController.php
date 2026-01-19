<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Models\Note;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function index(Request $request): View
    {
        $query = auth()->user()->notes()
            ->with(['category', 'user'])
            ->latest();

        // Search functionality
        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%'.$request->search.'%')
                  ->orWhere('content', 'like', '%'.$request->search.'%');
            });
        }

        // Category filter
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        // Get counts for dashboard stats
        $stats = [
            'pinnedCount' => auth()->user()->notes()->where('is_pinned', true)->count(),
            'completedCount' => auth()->user()->notes()->where('is_completed', true)->count(),
            'archivedCount' => auth()->user()->notes()->where('is_archived', true)->count(),
        ];

        $notes = $query->paginate(12);

        return view('notes.index', [
            'notes' => $notes,
            'categories' => auth()->user()->categories,
            'pinnedCount' => $stats['pinnedCount'],
            'completedCount' => $stats['completedCount'],
            'archivedCount' => $stats['archivedCount'],
            'searchQuery' => $request->search ?? '',
            'selectedCategory' => $request->category
        ]);
    }

    public function create(): View
    {
        return view('notes.form', [
            'note' => new Note(),
            'categories' => auth()->user()->categories,
            'selectedColor' => '#3b82f6' // Default blue color
        ]);
    }

    public function store(StoreNoteRequest $request): RedirectResponse
    {
        $note = auth()->user()->notes()->create($request->validated());

        // Handle tags if your app has them
        // if ($request->has('tags')) {
        //     $note->syncTags($request->tags);
        // }

        return redirect()->route('notes.show', $note)
            ->with('success', __('Note created successfully'))
            ->with('toast', [
                'type' => 'success',
                'title' => 'Success',
                'message' => 'Your note has been created!'
            ]);
    }

    public function show(Note $note): View
    {
        $this->authorize('view', $note);

        // Track view count if needed
        // $note->increment('views');

        return view('notes.show', [
            'note' => $note->load('category'),
            'relatedNotes' => auth()->user()->notes()
                ->where('category_id', $note->category_id)
                ->where('id', '!=', $note->id)
                ->limit(4)
                ->get()
        ]);
    }

    public function edit(Note $note): View
    {
        $this->authorize('update', $note);

        return view('notes.form', [
            'note' => $note,
            'categories' => auth()->user()->categories,
            'selectedColor' => $note->category->color ?? '#3b82f6'
        ]);
    }

    public function update(UpdateNoteRequest $request, Note $note): RedirectResponse
    {
        $this->authorize('update', $note);

        $note->update($request->validated());

        return redirect()->route('notes.show', $note)
            ->with('success', __('Note updated successfully'))
            ->with('toast', [
                'type' => 'success',
                'title' => 'Updated',
                'message' => 'Your changes have been saved!'
            ]);
    }

    public function destroy(Note $note): RedirectResponse
    {
        $this->authorize('delete', $note);

        $note->delete();

        return redirect()->route('notes.index')
            ->with('success', __('Note moved to trash'))
            ->with('toast', [
                'type' => 'success',
                'title' => 'Moved to Trash',
                'message' => 'Note has been moved to trash'
            ]);
    }

    public function togglePin(Note $note): RedirectResponse
    {
        $this->authorize('pin', $note);

        $note->update(['is_pinned' => !$note->is_pinned]);

        return back()->with('success', 
            $note->is_pinned ? __('Note pinned') : __('Note unpinned')
        )->with('toast', [
            'type' => 'success',
            'title' => $note->is_pinned ? 'Pinned' : 'Unpinned',
            'message' => $note->is_pinned 
                ? 'Note has been pinned to top' 
                : 'Note has been unpinned'
        ]);
    }

    public function toggleComplete(Note $note): RedirectResponse
    {
        $this->authorize('update', $note);

        $note->update(['is_completed' => !$note->is_completed]);

        return back()->with('success', 
            $note->is_completed ? __('Note marked complete') : __('Note marked incomplete')
        )->with('toast', [
            'type' => 'success',
            'title' => $note->is_completed ? 'Completed' : 'Incomplete',
            'message' => $note->is_completed 
                ? 'Note has been marked as completed' 
                : 'Note has been marked as incomplete'
        ]);
    }

    public function toggleArchive(Note $note): RedirectResponse
    {
        $this->authorize('update', $note);

        $note->update(['is_archived' => !$note->is_archived]);

        return back()->with('success', 
            $note->is_archived ? __('Note archived') : __('Note unarchived')
        )->with('toast', [
            'type' => 'success',
            'title' => $note->is_archived ? 'Archived' : 'Unarchived',
            'message' => $note->is_archived 
                ? 'Note has been archived' 
                : 'Note has been unarchived'
        ]);
    }

    // Additional methods for API/JSON responses
    public function search(Request $request)
    {
        $notes = auth()->user()->notes()
            ->where('title', 'like', '%'.$request->q.'%')
            ->orWhere('content', 'like', '%'.$request->q.'%')
            ->limit(5)
            ->get();

        return response()->json($notes);
    }
}