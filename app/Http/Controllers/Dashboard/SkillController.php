<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\SkillRequest;
use App\Models\Profile;
use App\Models\Skill;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function index(Request $request): View
    {
        $profile = $this->profile($request);

        $skills = $profile->skills()
            ->orderBy('skills.name')
            ->paginate(10);

        return view(
            'dashboard.skills.index',
            compact('skills')
        );
    }

    public function create(): View
    {
        $skill = new Skill();

        $proficiency = 50;

        return view(
            'dashboard.skills.create',
            compact('skill', 'proficiency')
        );
    }

    public function store(
        SkillRequest $request
    ): RedirectResponse {
        $profile = $this->profile($request);

        $data = $request->validated();

        DB::transaction(function () use ($profile, $data) {

            $skill = Skill::firstOrCreate(
                ['name' => $data['name']],
                ['icon' => $data['icon'] ?? null]
            );

            if ($profile->skills()->where(
                'skills.id',
                $skill->id
            )->exists()) {

                throw ValidationException::withMessages([
                    'name' => 'This skill has already been added.',
                ]);
            }

            $profile->skills()->attach(
                $skill->id,
                ['proficiency' => $data['proficiency']]
            );
        });

        return redirect()
            ->route('dashboard.skills.index')
            ->with('success', __('Skill added successfully.'));
    }

    public function edit(
        Request $request,
        Skill $skill
    ): View {

        $profile = $this->profile($request);

        $skill = $profile->skills()
            ->where('skills.id', $skill->id)
            ->firstOrFail();

        $proficiency = $skill->pivot->proficiency;

        return view(
            'dashboard.skills.edit',
            compact('skill', 'proficiency')
        );
    }

    public function update(
        SkillRequest $request,
        Skill $skill
    ): RedirectResponse {

        $profile = $this->profile($request);

        $skill = $profile->skills()
            ->where('skills.id', $skill->id)
            ->firstOrFail();

        $data = $request->validated();

        DB::transaction(function () use (
            $profile,
            $skill,
            $data
        ) {

            $skill->fill([
                'name' => $data['name'],
                'icon' => $data['icon'] ?? null,
            ]);

            if ($skill->isDirty(['name', 'icon'])) {

                $shared = DB::table('profile_skill')
                    ->where('skill_id', $skill->id)
                    ->where('profile_id', '!=', $profile->id)
                    ->exists();

                if ($shared) {
                    throw ValidationException::withMessages([
                        'name' => 'Shared skill details cannot be changed.',
                    ]);
                }

                if (Skill::where('name', $data['name'])
                    ->where('id', '!=', $skill->id)
                    ->exists()) {

                    throw ValidationException::withMessages([
                        'name' => 'This skill name already exists.',
                    ]);
                }

                $skill->save();
            }

            $profile->skills()->updateExistingPivot(
                $skill->id,
                ['proficiency' => $data['proficiency']]
            );
        });

        return redirect()
            ->route('dashboard.skills.index')
            ->with('success', __('Skill updated successfully.'));
    }

    public function destroy(
        Request $request,
        Skill $skill
    ): RedirectResponse {

        $profile = $this->profile($request);

        $profile->skills()
            ->where('skills.id', $skill->id)
            ->firstOrFail();

        $profile->skills()->detach($skill->id);

        return redirect()
            ->route('dashboard.skills.index')
            ->with('success', __('Skill removed successfully.'));
    }

    private function profile(Request $request): Profile
    {
        $profile = $request->user()->profile;

        if (! $profile) {

            throw new HttpResponseException(
                redirect()->route('dashboard.profile.edit')
            );
        }

        return $profile;
    }
}
