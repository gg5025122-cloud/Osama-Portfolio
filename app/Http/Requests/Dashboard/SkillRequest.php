<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class SkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'icon' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
            ],

            'proficiency' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],
        ];
    }
}
