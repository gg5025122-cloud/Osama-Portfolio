<x-ui.table :headers="[
    __('Platform'),
    __('Profile URL'),
    __('Icon'),
    __('Sort Order'),
    __('Actions'),
]">

    @forelse ($socialLinks as $socialLink)

        @php
            $url = $socialLink->url;

            $validUrl = $url &&
                filter_var($url, FILTER_VALIDATE_URL) &&
                in_array(
                    strtolower((string) parse_url($url, PHP_URL_SCHEME)),
                    ['http', 'https'],
                    true
                );
        @endphp

        <tr>

            {{-- Platform --}}
            <td class="px-5 py-4">

                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 shrink-0 items-center
                                justify-center rounded-sm
                                border border-[var(--dash-accent-border)] bg-[var(--dash-accent-soft)] text-[var(--dash-accent)]">

                        <i data-lucide="link" class="h-5 w-5"
                           aria-hidden="true"></i>

                    </div>

                    <span class="font-semibold text-[var(--dash-text)]">
                        {{ $socialLink->platform }}
                    </span>

                </div>

            </td>

            {{-- Profile URL --}}
            <td class="px-5 py-4">

                @if ($validUrl)

                    <a href="{{ $url }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2
                              text-sm text-[var(--dash-accent)]
                              hover:underline">

                        {{ \Illuminate\Support\Str::limit($url, 40) }}

                        <i data-lucide="external-link"
                           class="h-4 w-4"
                           aria-hidden="true"></i>

                    </a>

                @else

                    <x-ui.badge variant="warning">
                        {{ __('Invalid URL') }}
                    </x-ui.badge>

                @endif

            </td>

            {{-- Icon Name --}}
            <td class="px-5 py-4">

                <x-ui.badge>

                    {{ $socialLink->icon ?? __('Not set') }}

                </x-ui.badge>

            </td>

            {{-- Sort Order --}}
            <td class="px-5 py-4">

                <x-ui.badge variant="primary">

                    {{ $socialLink->sort_order }}

                </x-ui.badge>

            </td>

            {{-- Actions --}}
            <td class="px-5 py-4">

                <div class="flex items-center gap-2">

                    <a href="{{ route(
                        'dashboard.social-links.edit', $socialLink
                    ) }}"
                       title="{{ __('Edit Social Link') }}"
                       aria-label="{{ __('Edit :name', ['name' => $socialLink->platform]) }}"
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
                              'dashboard.social-links.destroy', $socialLink
                          ) }}"
                          data-confirm="{{ __('Delete this social link?') }}" onsubmit="return confirm(this.dataset.confirm)">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                title="{{ __('Delete Social Link') }}"
                                aria-label="{{ __('Delete :name', ['name' => $socialLink->platform]) }}"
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

                <i data-lucide="link"
                   class="mx-auto mb-4 h-10 w-10 text-[var(--dash-accent)]"
                   aria-hidden="true"></i>

                <h3 class="font-semibold text-[var(--dash-text)]">
                    {{ __('No social links found') }}
                </h3>

                <a href="{{ route('dashboard.social-links.create') }}"
                   class="mt-3 inline-block text-sm
                          text-[var(--dash-accent)]">

                    {{ __('Add your first social link') }}

                </a>

            </td>

        </tr>

    @endforelse

</x-ui.table>
