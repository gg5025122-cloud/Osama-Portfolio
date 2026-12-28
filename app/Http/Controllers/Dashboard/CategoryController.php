<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('projects')
            ->latest()
            ->paginate(10);

        return view(
            'dashboard.categories.index',
            compact('categories')
        );
    }

    public function create(): View
    {
        $category = new Category();

        return view(
            'dashboard.categories.create',
            compact('category')
        );
    }

    public function store(
        CategoryRequest $request
    ): RedirectResponse {
        Category::create($request->validated());

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', __('Category created successfully.'));
    }

    public function edit(Category $category): View
    {
        return view(
            'dashboard.categories.edit',
            compact('category')
        );
    }

    public function update(
        CategoryRequest $request,
        Category $category
    ): RedirectResponse {

        $category->update($request->validated());

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', __('Category updated successfully.'));
    }

    public function destroy(
        Category $category
    ): RedirectResponse {

        if ($category->projects()->exists()) {

            return back()->with(
                'error',
                __('Cannot delete a category containing projects.')
            );
        }

        $category->delete();

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', __('Category deleted successfully.'));
    }
}
