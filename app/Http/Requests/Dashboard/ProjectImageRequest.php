<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Foundation\Http\FormRequest;

class ProjectImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $project = $this->route('project');
        $image = $this->route('image');

        if (! $user?->is_admin) {
            return false;
        }

        if (! ($project instanceof Project)) {
            return false;
        }

        if ((int) $project->user_id !== (int) $user->id) {
            return false;
        }

        if ($image instanceof ProjectImage) {

            return (int) $image->project_id === (int) $project->id;
        }

        return true;
    }

    public function rules(): array
    {
        if ($this->isMethod('POST')) {

            return [
                'images' => [
                    'required',
                    'array',
                    'min:1',
                    'max:3',
                ],

                'images.*' => [
                    'required',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:2048',
                ],
            ];
        }

        return [
            'caption' => [
                'nullable',
                'string',
                'max:255',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
                'max:99999',
            ],
        ];
    }
}
