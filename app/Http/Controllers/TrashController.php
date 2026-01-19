<?php
namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TrashController extends Controller
{
    public function index(): View
    {
        $notes = auth()->user()->notes()
            ->onlyTrashed()
            ->with('category')
            ->latest('deleted_at')
            ->paginate(10);

        return view('notes.trash', compact('notes'));
    }

    public function restore($id): RedirectResponse
    {
        $note = Note::onlyTrashed()->findOrFail($id);
        
        $this->authorize('restore', $note);
        $note->restore();

        return back()->with('success', __('Note restored successfully'));
    }

    public function destroy($id): RedirectResponse
    {
        $note = Note::onlyTrashed()->findOrFail($id);
        
        $this->authorize('forceDelete', $note);
        $note->forceDelete();

        return back()->with('success', __('Note permanently deleted'));
    }

    public function empty(): RedirectResponse
    {
        auth()->user()->notes()
            ->onlyTrashed()
            ->forceDelete();

        return back()->with('success', __('Trash emptied successfully'));
    }
}