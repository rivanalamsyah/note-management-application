<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        /** @var User $user */
        $user = auth()->user();
        
        $stats = $this->getDashboardStats($user);
        
        return view('dashboard', [
            'stats' => $stats,
            'recentNotes' => $user->recentNotes(5),
            'categoriesWithNotes' => $this->getCategoriesWithNotes($user)
        ]);
    }

    /**
     * Get dashboard statistics for the user
     *
     * @param User $user
     * @return array<string, int>
     */
    protected function getDashboardStats(User $user): array
    {
        return [
            'total_notes' => $user->notes()->count(),
            'pinned_notes' => $user->pinnedNotes()->count(),
            'total_categories' => $user->categories()->count(),
            'weekly_notes' => $user->notes()
                ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->count(),
        ];
    }

    /**
     * Get categories with notes count for the user
     *
     * @param User $user
     * @return Collection
     */
    protected function getCategoriesWithNotes(User $user): Collection
    {
        return $user->categories()
            ->withCount('notes')
            ->has('notes')
            ->orderBy('notes_count', 'desc')
            ->limit(6)
            ->get();
    }
}