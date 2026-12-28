<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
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
        $category = $this->route('category');

        $uniqueName = Rule::unique('categories', 'name');
        $uniqueSlug = Rule::unique('categories', 'slug');

        if ($category instanceof Category) {
            $uniqueName->ignore($category);
            $uniqueSlug->ignore($category);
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

            'description' => [
                'nullable',
                'string',
                'max:3000',
            ],
        ];
    }
}
