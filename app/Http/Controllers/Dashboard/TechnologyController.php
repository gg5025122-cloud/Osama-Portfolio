<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\TechnologyRequest;
use App\Models\Technology;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TechnologyController extends Controller
{
    public function index(): View
    {
        $technologies = Technology::withCount('projects')
            ->latest()
            ->paginate(10);

        return view(
            'dashboard.technologies.index',
            compact('technologies')
        );
    }

    public function create(): View
    {
        $technology = new Technology();

        return view(
            'dashboard.technologies.create',
            compact('technology')
        );
    }

    public function store(
        TechnologyRequest $request
    ): RedirectResponse {

        Technology::create($request->validated());

        return redirect()
            ->route('dashboard.technologies.index')
            ->with('success', __('Technology created successfully.'));
    }

    public function edit(Technology $technology): View
    {
        return view(
            'dashboard.technologies.edit',
            compact('technology')
        );
    }

    public function update(
        TechnologyRequest $request,
        Technology $technology
    ): RedirectResponse {

        $technology->update($request->validated());

        return redirect()
            ->route('dashboard.technologies.index')
            ->with('success', __('Technology updated successfully.'));
    }

    public function destroy(
        Technology $technology
    ): RedirectResponse {

        if ($technology->projects()->exists()) {

            return back()->with(
                'error',
                __('Cannot delete a technology used by projects.')
            );
        }

        $technology->delete();

        return redirect()
            ->route('dashboard.technologies.index')
            ->with('success', __('Technology deleted successfully.'));
    }
}
