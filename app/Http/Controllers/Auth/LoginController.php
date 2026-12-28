<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(
        LoginRequest $request
    ): RedirectResponse {

        try {

            $request->authenticate();

        } catch (ValidationException $exception) {

            return redirect()
                ->route('login.failed');

        }

        // Regenerate the session after authentication.
        $request->session()->regenerate();

        return redirect()->intended(
            route('dashboard.index')
        );
    }

    public function destroy(
        Request $request
    ): RedirectResponse {

        // Preserve the selected application language.
        $locale = app()->getLocale();

        // Logout the authenticated user.
        Auth::logout();

        // Invalidate the existing session.
        $request->session()->invalidate();

        // Regenerate the CSRF token.
        $request->session()->regenerateToken();

        // Restore only the language preference.
        $request->session()->put(
            'locale',
            $locale
        );

        return redirect()->route('login');
    }
}
