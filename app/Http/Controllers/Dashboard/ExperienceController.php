<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ExperienceRequest;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    public function index(Request $request): View
    {
        $experiences = $request->user()
            ->experiences()
            ->latest('start_date')
            ->paginate(10);

        return view(
            'dashboard.experiences.index',
            compact('experiences')
        );
    }

    public function create(): View
    {
        $experience = new Experience();

        return view(
            'dashboard.experiences.create',
            compact('experience')
        );
    }

    public function store(
        ExperienceRequest $request
    ): RedirectResponse {

        $request->user()->experiences()->create(
            $this->experienceData($request)
        );

        return redirect()
            ->route('dashboard.experiences.index')
            ->with('success', __('Experience created successfully.'));
    }

    public function edit(
        Request $request,
        Experience $experience
    ): View {

        $this->ensureOwner($request, $experience);

        return view(
            'dashboard.experiences.edit',
            compact('experience')
        );
    }

    public function update(
        ExperienceRequest $request,
        Experience $experience
    ): RedirectResponse {

        $experience->update(
            $this->experienceData($request)
        );

        return redirect()
            ->route('dashboard.experiences.index')
            ->with('success', __('Experience updated successfully.'));
    }

    public function destroy(
        Request $request,
        Experience $experience
    ): RedirectResponse {

        $this->ensureOwner($request, $experience);

        $experience->delete();

        return redirect()
            ->route('dashboard.experiences.index')
            ->with('success', __('Experience deleted successfully.'));
    }

    private function experienceData(
        ExperienceRequest $request
    ): array {

        $data = $request->validated();

        $data['is_current'] =
            $request->boolean('is_current');

        $data['end_date'] = $data['is_current']
            ? null
            : ($data['end_date'] ?? null);

        return $data;
    }

    private function ensureOwner(
        Request $request,
        Experience $experience
    ): void {

        abort_unless(
            (int) $experience->user_id
                === (int) $request->user()->id,
            404
        );
    }
}
