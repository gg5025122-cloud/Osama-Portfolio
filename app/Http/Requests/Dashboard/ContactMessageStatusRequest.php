<?php

namespace App\Http\Requests\Dashboard;

use App\Models\ContactMessage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactMessageStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::in([
                    ContactMessage::STATUS_NEW,
                    ContactMessage::STATUS_READ,
                    ContactMessage::STATUS_IN_PROGRESS,
                    ContactMessage::STATUS_REPLIED,
                    ContactMessage::STATUS_ARCHIVED,
                ]),
            ],
        ];
    }
}
