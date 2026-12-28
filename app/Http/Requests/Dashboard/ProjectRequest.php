<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $project = $this->route('project');

        if (! $user?->is_admin) {
            return false;
        }

        return ! ($project instanceof Project)
            || (int) $project->user_id === (int) $user->id;
    }

    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug');

        if (blank($slug)) {
            $slug = $this->input('title');
        }

        if (is_string($slug)) {
            $this->merge([
                'slug' => Str::slug($slug),
            ]);
        }
    }

    public function rules(): array
    {
        $project = $this->route('project');

        $uniqueSlug = Rule::unique('projects', 'slug');

        if ($project instanceof Project) {
            $uniqueSlug->ignore($project);
        }

        return [
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'title' => ['required', 'string', 'max:255'],

            'slug' => [
                'required',
                'string',
                'max:255',
                $uniqueSlug,
            ],

            'summary' => ['required', 'string', 'max:500'],

            'description' => ['required', 'string', 'max:20000'],

            'demo_url' => ['nullable', 'url:http,https', 'max:255'],

            'repo_url' => ['nullable', 'url:http,https', 'max:255'],

            'completed_at' => ['nullable', 'date'],

            'is_featured' => ['required', 'boolean'],

            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'technology_ids' => ['nullable', 'array', 'max:50'],

            'technology_ids.*' => [
                'integer',
                'distinct',
                'exists:technologies,id',
            ],
        ];
    }
}
