<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\ProfileController;

// Semua route hanya bisa diakses jika user sudah login
Route::middleware(['auth'])->group(function () {

    // 📊 Dashboard (beranda setelah login)
    Route::get('/', function () {
        return view('dashboard', [
            'stats' => [
                'total_notes' => auth()->user()->notes()->count(),
                'pinned_notes' => auth()->user()->pinnedNotes()->count(),
                'total_categories' => auth()->user()->categories()->count(),
                'weekly_notes' => auth()->user()->notes()
                    ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                    ->count(),
            ],
            'recentNotes' => auth()->user()->notes()
                ->with('category')
                ->latest()
                ->take(5)
                ->get(),
            'categoriesWithNotes' => auth()->user()->categories()
                ->withCount('notes')
                ->has('notes')
                ->orderByDesc('notes_count')
                ->take(6)
                ->get()
        ]);
    })->name('dashboard');

    // 📝 Notes - Semua fungsi (CRUD) + pin + search + toggle
    Route::resource('notes', NoteController::class);
    
    // Pin/Unpin Note
    Route::post('/notes/{note}/pin', [NoteController::class, 'togglePin'])->name('notes.pin');
    // Tandai note selesai
    Route::post('/notes/{note}/toggle-complete', [NoteController::class, 'toggleComplete'])->name('notes.toggle-complete');
    // Arsipkan note
    Route::post('/notes/{note}/toggle-archive', [NoteController::class, 'toggleArchive'])->name('notes.toggle-archive');
    // Pencarian
    Route::get('/notes/search', [NoteController::class, 'search'])->name('notes.search');

    // 🗂️ Categories - Gunakan resource tanpa `show`, lalu definisikan `show` secara eksplisit
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');


    // ⛔️ Tidak perlu tulis ulang update() karena sudah ada di resource

    // 🗑️ Trash - Catatan yang dihapus
    Route::prefix('trash')->name('trash.')->group(function () {
        Route::get('/', [TrashController::class, 'index'])->name('index');
        Route::patch('/{id}', [TrashController::class, 'restore'])->name('restore');
        Route::delete('/{id}', [TrashController::class, 'destroy'])->name('destroy');
        Route::delete('/', [TrashController::class, 'empty'])->name('empty');
    });

    // 👤 Profile - CRUD profile user
    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Route::get('/profile/show', [ProfileController::class, 'show'])->name('profile.show');
    // Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');

    // Cukup ini saja
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
Route::get('/profile/show', [ProfileController::class, 'show'])->name('profile.show');


});

// 🔐 Route Auth (login, register, dll)
require __DIR__.'/auth.php';