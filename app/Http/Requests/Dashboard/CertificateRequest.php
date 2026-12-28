<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Certificate;
use Illuminate\Foundation\Http\FormRequest;

class CertificateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $certificate = $this->route('certificate');

        if (! $user?->is_admin) {
            return false;
        }

        return ! ($certificate instanceof Certificate)
            || (int) $certificate->user_id === (int) $user->id;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'issuer' => [
                'required',
                'string',
                'max:255',
            ],

            'issue_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'credential_id' => [
                'nullable',
                'string',
                'max:255',
            ],

            'credential_url' => [
                'nullable',
                'url:http,https',
                'max:255',
            ],
        ];
    }
}
