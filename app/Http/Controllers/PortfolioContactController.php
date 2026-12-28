<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;

class PortfolioContactController extends Controller
{
    public function store(
        StoreContactMessageRequest $request
    ): RedirectResponse {

        ContactMessage::create([
            ...$request->validated(),
            'status' => ContactMessage::STATUS_NEW,
        ]);

        return redirect()
            ->to(route('portfolio.index') . '#contact')
            ->with(
                'contact_success',
                __('Your message has been sent successfully.')
            );
    }
}
