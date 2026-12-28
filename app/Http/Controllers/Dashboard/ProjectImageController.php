<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ProjectImageRequest;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class ProjectImageController extends Controller
{
    public function index(
        Request $request,
        Project $project
    ): View {

        $this->ensureOwner($request, $project);

        $images = $project->images()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view(
            'dashboard.projects.gallery.index',
            compact('project', 'images')
        );
    }

    public function store(
        ProjectImageRequest $request,
        Project $project
    ): RedirectResponse {

        $paths = [];

        try {

            DB::transaction(function () use (
                $request,
                $project,
                &$paths
            ) {

                $sortOrder = (
                    $project->images()->max('sort_order') ?? -1
                ) + 1;

                foreach ($request->file('images') as $image) {

                    $path = $image->store(
                        "projects/{$project->user_id}/gallery/{$project->id}",
                        'public'
                    );

                    if ($path === false) {
                        throw new RuntimeException(
                            'Image upload failed.'
                        );
                    }

                    $paths[] = $path;

                    $project->images()->create([
                        'image_path' => $path,
                        'sort_order' => $sortOrder++,
                    ]);
                }
            });

        } catch (Throwable $exception) {

            Storage::disk('public')->delete($paths);

            throw $exception;
        }

        return redirect()
            ->route('dashboard.projects.images.index', $project)
            ->with('success', __('Images uploaded successfully.'));
    }

    public function update(
        ProjectImageRequest $request,
        Project $project,
        ProjectImage $image
    ): RedirectResponse {

        $this->ensureImageBelongsToProject(
            $project,
            $image
        );

        $image->update($request->validated());

        return redirect()
            ->route('dashboard.projects.images.index', $project)
            ->with('success', __('Image updated successfully.'));
    }

    public function destroy(
        Request $request,
        Project $project,
        ProjectImage $image
    ): RedirectResponse {

        $this->ensureOwner($request, $project);

        $this->ensureImageBelongsToProject(
            $project,
            $image
        );

        $path = $image->image_path;

        $image->delete();

        if (str_starts_with(
            $path,
            "projects/{$project->user_id}/gallery/{$project->id}/"
        )) {

            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('dashboard.projects.images.index', $project)
            ->with('success', __('Image deleted successfully.'));
    }

    private function ensureOwner(
        Request $request,
        Project $project
    ): void {

        abort_unless(
            (int) $project->user_id
                === (int) $request->user()->id,
            404
        );
    }

    private function ensureImageBelongsToProject(
        Project $project,
        ProjectImage $image
    ): void {

        abort_unless(
            (int) $image->project_id === (int) $project->id,
            404
        );
    }
}
