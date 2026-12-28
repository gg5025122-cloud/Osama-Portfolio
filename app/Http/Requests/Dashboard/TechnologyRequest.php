<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Technology;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TechnologyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug');

        if (blank($slug)) {
            $slug = $this->input('name');
        }

        if (is_string($slug)) {
            $this->merge([
                'slug' => Str::slug($slug),
            ]);
        }
    }

    public function rules(): array
    {
        $technology = $this->route('technology');

        $uniqueName = Rule::unique('technologies', 'name');
        $uniqueSlug = Rule::unique('technologies', 'slug');

        if ($technology instanceof Technology) {
            $uniqueName->ignore($technology);
            $uniqueSlug->ignore($technology);
        }

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                $uniqueName,
            ],

            'slug' => [
                'required',
                'string',
                'max:255',
                $uniqueSlug,
            ],

            'color' => [
                'nullable',
                'string',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],
        ];
    }
}
