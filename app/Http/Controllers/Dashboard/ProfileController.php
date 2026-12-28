<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\UpdateProfileRequest;
use App\Http\Requests\Dashboard\UpdatePasswordRequest;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        $profile = $user->profile ?? new Profile([
            'is_available_for_hire' => true,
        ]);

        return view(
            'dashboard.profile.edit',
            compact('user', 'profile')
        );
    }

    public function update(
        UpdateProfileRequest $request
    ): RedirectResponse {
        $user = $request->user();

        $profile = $user->profile ?? new Profile();

        $data = Arr::except(
            $request->validated(),
            ['name', 'avatar', 'cv_file']
        );

        $data['is_available_for_hire'] =
            $request->boolean('is_available_for_hire');

        $newFiles = [];
        $oldFiles = [];

        try {
            foreach ([
                'avatar' => 'avatars',
                'cv_file' => 'resumes',
            ] as $field => $directory) {

                if (! $request->hasFile($field)) {
                    continue;
                }

                $path = $request->file($field)->store(
                    "profiles/{$user->id}/{$directory}",
                    'public'
                );

                if ($path === false) {
                    throw new RuntimeException(
                        'The file could not be saved.'
                    );
                }

                $newFiles[] = $path;
                $oldFiles[] = $profile->{$field};
                $data[$field] = $path;
            }

            DB::transaction(function () use (
                $user,
                $profile,
                $request,
                $data
            ) {
                $user->update([
                    'name' => $request->validated('name'),
                ]);

                $profile->fill($data);

                $user->profile()->save($profile);
            });

        } catch (Throwable $exception) {

            Storage::disk('public')->delete($newFiles);

            throw $exception;
        }

        foreach ($oldFiles as $oldFile) {

            if ($oldFile && str_starts_with(
                $oldFile,
                "profiles/{$user->id}/"
            )) {
                Storage::disk('public')->delete($oldFile);
            }
        }

        return redirect()
            ->route('dashboard.profile.edit')
            ->with('success', __('Profile updated successfully.'));
    }

    public function updatePassword(
        UpdatePasswordRequest $request
    ): RedirectResponse {
        $user = $request->user();

        Auth::logoutOtherDevices(
            $request->validated('current_password')
        );

        $user->update([
            'password' => $request->validated('password'),
        ]);

        $request->session()->regenerate();

        return redirect()
            ->route('dashboard.profile.edit')
            ->with(
                'password_success',
                __('Password changed successfully.')
            );
    }
}
