<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ProjectRequest;
use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],

            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],

            'featured' => [
                'nullable',
                'in:0,1',
            ],
        ]);

        $user = $request->user();

        $base = $user->projects();

        // Overall statistics
        $stats = [
            'total' => (clone $base)->count(),

            'featured' => (clone $base)
                ->where('is_featured', true)
                ->count(),

            'images' => DB::table('project_images')
                ->whereIn(
                    'project_id',
                    (clone $base)->select('projects.id')
                )
                ->count(),
        ];

        // Available categories
        $categories = Category::orderBy('name')
            ->get(['id', 'name']);

        // Projects query
        $query = (clone $base)
            ->with('category')
            ->withCount(['technologies', 'images']);

        $search = trim($filters['q'] ?? '');

        if ($search !== '') {

            $query->where(function ($builder) use ($search) {

                $builder
                    ->where('title', 'like', '%' . $search . '%')
                    ->orWhere('summary', 'like', '%' . $search . '%');

            });
        }

        if (!empty($filters['category_id'])) {

            $query->where(
                'category_id',
                $filters['category_id']
            );

        }

        if (isset($filters['featured'])) {

            $query->where(
                'is_featured',
                (string) $filters['featured'] === '1'
            );

        }

        $projects = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.projects.index', compact(
            'projects',
            'categories',
            'stats',
            'filters'
        ));
    }

    public function create(): View
    {
        $project = new Project();

        $categories = Category::orderBy('name')->get();

        $technologies = Technology::orderBy('name')->get();

        $selectedTechnologies = [];

        return view(
            'dashboard.projects.create',
            compact(
                'project',
                'categories',
                'technologies',
                'selectedTechnologies'
            )
        );
    }

    public function store(
        ProjectRequest $request
    ): RedirectResponse {

        $this->saveProject($request, new Project());

        return redirect()
            ->route('dashboard.projects.index')
            ->with('success', __('Project created successfully.'));
    }

    public function edit(
        Request $request,
        Project $project
    ): View {

        $this->ensureOwner($request, $project);

        $categories = Category::orderBy('name')->get();

        $technologies = Technology::orderBy('name')->get();

        $selectedTechnologies = $project->technologies()
            ->pluck('technologies.id')
            ->all();

        return view(
            'dashboard.projects.edit',
            compact(
                'project',
                'categories',
                'technologies',
                'selectedTechnologies'
            )
        );
    }

    public function update(ProjectRequest $request,
     Project $project):
      RedirectResponse {

        $this->ensureOwner($request, $project);

        $this->saveProject($request, $project);

        return redirect()
            ->route('dashboard.projects.index')
            ->with('success', __('Project updated successfully.'));
    }

    public function destroy(
        Request $request,
        Project $project
    ): RedirectResponse {

        $this->ensureOwner($request, $project);

        $paths = $project->images()
            ->pluck('image_path')
            ->all();

        $paths[] = $project->thumbnail;

        DB::transaction(function () use ($project) {
            $project->delete();
        });

        foreach ($paths as $path) {
            $this->deleteFile(
                $path,
                $request->user()->id
            );
        }

        return redirect()
            ->route('dashboard.projects.index')
            ->with('success', __('Project deleted successfully.'));
    }

    private function saveProject(
        ProjectRequest $request,
        Project $project
    ): void {

        $user = $request->user();

        $data = Arr::except(
            $request->validated(),
            ['thumbnail', 'technology_ids']
        );

        $data['is_featured'] =
            $request->boolean('is_featured');

        $oldThumbnail = $project->thumbnail;
        $newThumbnail = null;

        try {

            if ($request->hasFile('thumbnail')) {

                $newThumbnail = $request
                    ->file('thumbnail')
                    ->store(
                        "projects/{$user->id}/thumbnails",
                        'public'
                    );

                if ($newThumbnail === false) {
                    throw new RuntimeException(
                        'Thumbnail upload failed.'
                    );
                }

                $data['thumbnail'] = $newThumbnail;
            }

            DB::transaction(function () use (
                $request,
                $user,
                $project,
                $data
            ) {

                $project->fill($data);

                $user->projects()->save($project);

                $project->technologies()->sync(
                    $request->validated('technology_ids', []) ?? []
                );
            });

        } catch (Throwable $exception) {

            $this->deleteFile(
                $newThumbnail ?: null,
                $user->id
            );

            throw $exception;
        }

        if ($newThumbnail !== null) {

            $this->deleteFile(
                $oldThumbnail,
                $user->id
            );
        }
    }

    private function ensureOwner(
        Request $request,
        Project $project
    ): void {

        abort_unless(
            (int) $project->user_id === (int) $request->user()->id,
            404
        );
    }

    private function deleteFile(
        ?string $path,
        int $userId
    ): void {

        if ($path && str_starts_with(
            $path,
            "projects/{$userId}/"
        )) {
            Storage::disk('public')->delete($path);
        }
    }
}
