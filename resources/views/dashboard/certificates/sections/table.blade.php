<x-ui.table :headers="[
    __('Certificate / Issuer'),
    __('Issue Date'),
    __('Credential ID'),
    __('Verification'),
    __('Actions'),
]">

    @forelse ($certificates as $certificate)

        @php
            $credentialUrl = $certificate->credential_url;

            $hasValidUrl = $credentialUrl &&
                filter_var($credentialUrl, FILTER_VALIDATE_URL) &&
                in_array(
                    strtolower((string) parse_url(
                        $credentialUrl,
                        PHP_URL_SCHEME
                    )),
                    ['http', 'https'],
                    true
                );
        @endphp

        <tr>

            {{-- Certificate and Issuer --}}
            <td class="min-w-64 px-5 py-4">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 shrink-0
                                items-center justify-center rounded-sm
                                bg-amber-500/10 text-amber-400">

                        <i data-lucide="award"
                           class="h-5 w-5"
                           aria-hidden="true"></i>

                    </div>

                    <div>

                        <p class="font-semibold text-[var(--dash-text)]">

                            {{ $certificate->title }}

                        </p>

                        <p class="mt-1 text-xs text-[var(--dash-muted)]">

                            {{ $certificate->issuer }}

                        </p>

                    </div>

                </div>

            </td>

            {{-- Issue Date --}}
            <td class="whitespace-nowrap px-5 py-4">

                {{ $certificate->issue_date?->translatedFormat('M d, Y') ?? '-' }}

            </td>

            {{-- Credential ID --}}
            <td class="px-5 py-4">

                @if ($certificate->credential_id)

                    <x-ui.badge>
                        {{ $certificate->credential_id }}
                    </x-ui.badge>

                @else

                    <span class="text-sm text-[var(--dash-muted)]">
                        {{ __('Not set') }}
                    </span>

                @endif

            </td>

            {{-- Verification Link --}}
            <td class="px-5 py-4">

                @if ($hasValidUrl)

                    <a href="{{ $credentialUrl }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2
                              rounded-sm border
                              border-[var(--dash-border)]
                              px-3 py-2 text-xs font-medium
                              text-[var(--dash-accent)]
                              hover:bg-[var(--dash-accent-soft)]">

                        <i data-lucide="external-link"
                           class="h-4 w-4"
                           aria-hidden="true"></i>

                        {{ __('Verify Certificate') }}

                    </a>

                @elseif ($credentialUrl)

                    <x-ui.badge variant="warning">
                        {{ __('Invalid URL') }}
                    </x-ui.badge>

                @else

                    <span class="text-sm text-[var(--dash-muted)]">

                        {{ __('No link') }}

                    </span>

                @endif

            </td>

            {{-- Actions --}}
            <td class="px-5 py-4">

                <div class="flex items-center gap-2">

                    <a href="{{ route(
                        'dashboard.certificates.edit', $certificate
                    ) }}"
                       title="{{ __('Edit Certificate') }}"
                       aria-label="{{ __('Edit :title', ['title' => $certificate->title]) }}"
                       class="rounded-sm border
                              border-[var(--dash-border)] p-2
                              text-[var(--dash-accent)]
                              hover:bg-[var(--dash-accent-soft)]">

                        <i data-lucide="pencil"
                           class="h-4 w-4"
                           aria-hidden="true"></i>

                    </a>

                    <form method="POST"
                          action="{{ route(
                              'dashboard.certificates.destroy', $certificate
                          ) }}"
                          data-confirm="{{ __('Delete this certificate?') }}" onsubmit="return confirm(this.dataset.confirm)">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                title="{{ __('Delete Certificate') }}"
                                aria-label="{{ __('Delete :name', ['name' => $certificate->title]) }}"
                                class="rounded-sm border
                                       border-[var(--dash-border)] p-2
                                       text-[var(--dash-danger)]
                                       hover:bg-red-500/10">

                            <i data-lucide="trash-2"
                               class="h-4 w-4"
                               aria-hidden="true"></i>

                        </button>

                    </form>

                </div>

            </td>

        </tr>

    @empty

        <tr>
            <td colspan="5" class="px-6 py-16 text-center">

                <div class="mx-auto mb-4 flex h-14 w-14
                            items-center justify-center rounded-sm
                            bg-amber-500/10 text-amber-400">

                    <i data-lucide="award"
                       class="h-7 w-7"
                       aria-hidden="true"></i>

                </div>

                <h3 class="font-semibold text-[var(--dash-text)]">
                    {{ __('No certificates found') }}
                </h3>

                <a href="{{ route('dashboard.certificates.create') }}"
                   class="mt-3 inline-block text-sm
                          text-[var(--dash-accent)]">

                    {{ __('Add your first certificate') }}

                </a>

            </td>
        </tr>

    @endforelse

</x-ui.table>
