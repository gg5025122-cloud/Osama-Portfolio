<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\EducationRequest;
use App\Models\Education;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function index(Request $request): View
    {
        $educations = $request->user()
            ->educations()
            ->latest('start_date')
            ->paginate(10);

        return view(
            'dashboard.educations.index',
            compact('educations')
        );
    }

    public function create(): View
    {
        $education = new Education();

        return view(
            'dashboard.educations.create',
            compact('education')
        );
    }

    public function store(
        EducationRequest $request
    ): RedirectResponse {

        $request->user()->educations()->create(
            $request->validated()
        );

        return redirect()
            ->route('dashboard.educations.index')
            ->with('success', __('Education created successfully.'));
    }

    public function edit(
        Request $request,
        Education $education
    ): View {

        $this->ensureOwner($request, $education);

        return view(
            'dashboard.educations.edit',
            compact('education')
        );
    }

    public function update(
        EducationRequest $request,
        Education $education
    ): RedirectResponse {

        $education->update($request->validated());

        return redirect()
            ->route('dashboard.educations.index')
            ->with('success', __('Education updated successfully.'));
    }

    public function destroy(
        Request $request,
        Education $education
    ): RedirectResponse {

        $this->ensureOwner($request, $education);

        $education->delete();

        return redirect()
            ->route('dashboard.educations.index')
            ->with('success', __('Education deleted successfully.'));
    }

    private function ensureOwner(
        Request $request,
        Education $education
    ): void {

        abort_unless(
            (int) $education->user_id
                === (int) $request->user()->id,
            404
        );
    }
}
