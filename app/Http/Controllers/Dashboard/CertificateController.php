<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\CertificateRequest;
use App\Models\Certificate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        $certificates = $request->user()
            ->certificates()
            ->latest('issue_date')
            ->paginate(10);

        return view(
            'dashboard.certificates.index',
            compact('certificates')
        );
    }

    public function create(): View
    {
        $certificate = new Certificate();

        return view(
            'dashboard.certificates.create',
            compact('certificate')
        );
    }

    public function store(
        CertificateRequest $request
    ): RedirectResponse {

        $request->user()->certificates()->create(
            $request->validated()
        );

        return redirect()
            ->route('dashboard.certificates.index')
            ->with('success', __('Certificate created successfully.'));
    }

    public function edit(
        Request $request,
        Certificate $certificate
    ): View {

        $this->ensureOwner($request, $certificate);

        return view(
            'dashboard.certificates.edit',
            compact('certificate')
        );
    }

    public function update(
        CertificateRequest $request,
        Certificate $certificate
    ): RedirectResponse {

        $certificate->update(
            $request->validated()
        );

        return redirect()
            ->route('dashboard.certificates.index')
            ->with('success', __('Certificate updated successfully.'));
    }

    public function destroy(
        Request $request,
        Certificate $certificate
    ): RedirectResponse {

        $this->ensureOwner($request, $certificate);

        $certificate->delete();

        return redirect()
            ->route('dashboard.certificates.index')
            ->with('success', __('Certificate deleted successfully.'));
    }

    private function ensureOwner(
        Request $request,
        Certificate $certificate
    ): void {

        abort_unless(
            (int) $certificate->user_id
                === (int) $request->user()->id,
            404
        );
    }
}
