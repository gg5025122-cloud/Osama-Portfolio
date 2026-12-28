<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Education;
use Illuminate\Foundation\Http\FormRequest;

class EducationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $education = $this->route('education');

        if (! $user?->is_admin) {
            return false;
        }

        return ! ($education instanceof Education)
            || (int) $education->user_id === (int) $user->id;
    }

    public function rules(): array
    {
        return [
            'institution' => ['required', 'string', 'max:255'],

            'degree' => ['required', 'string', 'max:255'],

            'field_of_study' => ['required', 'string', 'max:255'],

            'start_date' => ['required', 'date_format:Y-m-d'],

            'end_date' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],

            'grade' => ['nullable', 'string', 'max:50'],
        ];
    }
}
