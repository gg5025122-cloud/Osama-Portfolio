<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {

            $this->merge([
                'email' => Str::lower(
                    trim($this->input('email'))
                ),
            ]);

        }
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],

            'password' => [
                'required',
                'string',
                'max:72',
            ],

            'remember' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    protected function failedValidation(
        Validator $validator
    ): void {

        throw new HttpResponseException(
            redirect()->route('login.failed')
        );

    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // Reject passwords exceeding 72 bytes.
        if (strlen($this->input('password')) > 72) {

            RateLimiter::hit(
                $this->throttleKey(),
                60
            );

            $this->throwAuthenticationFailure();

        }

        $credentials = [
            'email' => $this->input('email'),

            'password' => $this->input('password'),

            'is_admin' => true,
        ];

        if (! Auth::attempt(
            $credentials,
            $this->boolean('remember')
        )) {

            RateLimiter::hit(
                $this->throttleKey(),
                60
            );

            $this->throwAuthenticationFailure();

        }

        RateLimiter::clear(
            $this->throttleKey()
        );
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts(
            $this->throttleKey(),
            5
        )) {
            return;
        }

        $this->throwAuthenticationFailure();
    }

    private function throwAuthenticationFailure(): never
    {
        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    public function throttleKey(): string
    {
        return 'portfolio-login:' .
            Str::lower(
                (string) $this->input('email')
            ) .
            '|' .
            $this->ip();
    }
}
