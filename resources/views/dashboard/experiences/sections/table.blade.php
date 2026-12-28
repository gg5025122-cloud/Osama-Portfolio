<x-ui.table :headers="[
    __('Company / Role'),
    __('Location'),
    __('Period'),
    __('Status'),
    __('Actions'),
]">

    @forelse ($experiences as $experience)

        <tr>

            {{-- Company and Role --}}
            <td class="min-w-56 px-5 py-4">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 shrink-0
                                items-center justify-center rounded-sm
                                bg-violet-500/10 text-violet-400">

                        <i data-lucide="briefcase-business"
                           class="h-5 w-5"
                           aria-hidden="true"></i>

                    </div>

                    <div>
                        <p class="font-semibold text-[var(--dash-text)]">
                            {{ $experience->company_name }}
                        </p>

                        <p class="mt-1 text-xs text-[var(--dash-muted)]">
                            {{ $experience->role }}
                        </p>
                    </div>

                </div>

            </td>

            {{-- Location --}}
            <td class="px-5 py-4 text-[var(--dash-muted)]">

                {{ $experience->location ?: __('Not specified') }}

            </td>

            {{-- Employment Period --}}
            <td class="whitespace-nowrap px-5 py-4">

                <span class="text-sm text-[var(--dash-text)]">

                    {{ $experience->start_date?->translatedFormat('M Y') ?? '-' }}

                    -

                    {{ $experience->is_current
                        ? __('Present')
                        : ($experience->end_date?->translatedFormat('M Y') ?? '-') }}

                </span>

            </td>

            {{-- Employment Status --}}
            <td class="px-5 py-4">

                <x-ui.badge :variant="$experience->is_current
                    ? 'success'
                    : 'default'">

                    {{ $experience->is_current ? __('Current') : __('Completed') }}

                </x-ui.badge>

            </td>

            {{-- Actions --}}
            <td class="px-5 py-4">

                <div class="flex items-center gap-2">

                    <a href="{{ route(
                        'dashboard.experiences.edit', $experience
                    ) }}"
                       title="{{ __('Edit Experience') }}"
                       aria-label="{{ __('Edit :title', ['title' => $experience->company_name]) }}"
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
                              'dashboard.experiences.destroy', $experience
                          ) }}"
                          data-confirm="{{ __('Delete this experience?') }}" onsubmit="return confirm(this.dataset.confirm)">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                title="{{ __('Delete Experience') }}"
                                aria-label="{{ __('Delete :name', ['name' => $experience->company_name]) }}"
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
                            bg-violet-500/10 text-violet-400">

                    <i data-lucide="briefcase-business"
                       class="h-7 w-7"
                       aria-hidden="true"></i>

                </div>

                <h3 class="font-semibold text-[var(--dash-text)]">
                    {{ __('No experiences found') }}
                </h3>

                <a href="{{ route('dashboard.experiences.create') }}"
                   class="mt-3 inline-block text-sm
                          text-[var(--dash-accent)]">

                    {{ __('Add your first experience') }}

                </a>

            </td>
        </tr>

    @endforelse

</x-ui.table>
