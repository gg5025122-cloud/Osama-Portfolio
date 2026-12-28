<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'current_password' => [
                'required',
                'string',
                'current_password',
            ],
            'password' => [
                'required',
                'string',
                'confirmed',
                'different:current_password',
                Password::min(12)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
                function (string $attribute, mixed $value, $fail): void {
                    if (strlen((string) $value) > 72) {
                        $fail(__('The :attribute must not exceed 72 bytes.'));
                    }
                },
            ],
            'password_confirmation' => [
                'required',
                'string',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'current_password' => __('Current Password'),
            'password' => __('New Password'),
            'password_confirmation' => __('Confirm New Password'),
        ];
    }
}
