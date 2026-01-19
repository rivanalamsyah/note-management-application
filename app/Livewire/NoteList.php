<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Note;
use Illuminate\Support\Facades\Auth;

class NoteList extends Component
{
    use WithPagination;

    public $search = '';
    public $category = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $perPage = 10;

    protected $queryString = [
        'search' => ['except' => ''],
        'category' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
        'perPage' => ['except' => 10]
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }

        $this->sortField = $field;
    }

    public function render()
    {
        $user = Auth::user();
        
        return view('livewire.note-list', [
            'notes' => Note::query()
                ->where('user_id', $user->id)
                ->when($this->search, function ($query) {
                    $query->where(function ($q) {
                        $q->where('title', 'like', '%'.$this->search.'%')
                          ->orWhere('content', 'like', '%'.$this->search.'%');
                    });
                })
                ->when($this->category, function ($query) {
                    $query->where('category_id', $this->category);
                })
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage),
            'categories' => $user->categories
        ]);
    }
}