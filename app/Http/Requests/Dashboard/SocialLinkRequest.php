<?php

namespace App\Http\Requests\Dashboard;

use App\Models\SocialLink;
use Illuminate\Foundation\Http\FormRequest;

class SocialLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $socialLink = $this->route('socialLink');

        if (! $user?->is_admin) {
            return false;
        }

        return ! ($socialLink instanceof SocialLink)
            || (int) $socialLink->user_id === (int) $user->id;
    }

    public function rules(): array
    {
        return [
            'platform' => [
                'required',
                'string',
                'max:50',
            ],

            'url' => [
                'required',
                'url:http,https',
                'max:255',
            ],

            'icon' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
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
