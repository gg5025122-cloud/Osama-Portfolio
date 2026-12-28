<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\SocialLinkRequest;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SocialLinkController extends Controller
{
    public function index(Request $request): View
    {
        $socialLinks = $request->user()
            ->socialLinks()
            ->orderBy('id')
            ->paginate(10);

        return view(
            'dashboard.social-links.index',
            compact('socialLinks')
        );
    }

    public function create(): View
    {
        $socialLink = new SocialLink([
            'sort_order' => 0,
        ]);

        return view(
            'dashboard.social-links.create',
            compact('socialLink')
        );
    }

    public function store(
        SocialLinkRequest $request
    ): RedirectResponse {

        $request->user()->socialLinks()->create(
            $request->validated()
        );

        return redirect()
            ->route('dashboard.social-links.index')
            ->with('success', __('Social link created successfully.'));
    }

    public function edit(
        Request $request,
        SocialLink $socialLink
    ): View {

        $this->ensureOwner($request, $socialLink);

        return view(
            'dashboard.social-links.edit',
            compact('socialLink')
        );
    }

    public function update(
        SocialLinkRequest $request,
        SocialLink $socialLink
    ): RedirectResponse {

        $socialLink->update(
            $request->validated()
        );

        return redirect()
            ->route('dashboard.social-links.index')
            ->with('success', __('Social link updated successfully.'));
    }

    public function destroy(
        Request $request,
        SocialLink $socialLink
    ): RedirectResponse {

        $this->ensureOwner($request, $socialLink);

        $socialLink->delete();

        return redirect()
            ->route('dashboard.social-links.index')
            ->with('success', __('Social link deleted successfully.'));
    }

    private function ensureOwner(
        Request $request,
        SocialLink $socialLink
    ): void {

        abort_unless(
            (int) $socialLink->user_id
                === (int) $request->user()->id,
            404
        );
    }
}
