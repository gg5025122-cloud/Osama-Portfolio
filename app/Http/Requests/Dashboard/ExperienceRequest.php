<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Experience;
use Illuminate\Foundation\Http\FormRequest;

class ExperienceRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $experience = $this->route('experience');

        if (! $user?->is_admin) {
            return false;
        }

        return ! ($experience instanceof Experience)
            || (int) $experience->user_id === (int) $user->id;
    }

    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],

            'role' => ['required', 'string', 'max:255'],

            'location' => ['nullable', 'string', 'max:255'],

            'start_date' => ['required', 'date_format:Y-m-d'],

            'end_date' => [
                'exclude_if:is_current,1',
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],

            'is_current' => ['required', 'boolean'],

            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
