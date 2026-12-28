<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    public function rules(): array
    {
        return [
            'site_title' => [
                'required',
                'string',
                'max:150',
            ],

            'site_description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'contact_email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'footer_text' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }
}
