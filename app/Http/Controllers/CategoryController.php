<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = auth()->user()->categories()
            ->withCount('notes')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('categories.form', [
            'category' => new Category()
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        auth()->user()->categories()->create($request->validated());

        return redirect()->route('categories.index')
            ->with('success', __('Category created successfully'));
    }

    public function show(Category $category): View
    {
        $this->authorize('view', $category);

        $notes = $category->notes()
            ->where('user_id', auth()->id())
            ->paginate(10);

        return view('categories.show', [
            'category' => $category,
            'notes' => $notes
        ]);
    }

    public function edit(Category $category): View
    {
        $this->authorize('update', $category);

        return view('categories.form', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $this->authorize('update', $category);

        $category->update($request->validated());

        return redirect()->route('categories.index')
            ->with('success', __('Category updated successfully'));
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        if ($category->notes()->exists()) {
            return back()->with('error', 
                __('Cannot delete category with notes. Please reassign notes first.')
            );
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', __('Category deleted successfully'));
    }
}