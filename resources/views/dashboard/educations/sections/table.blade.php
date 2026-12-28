<x-ui.table :headers="[
    __('Institution / Degree'),
    __('Field of Study'),
    __('Period'),
    __('Grade'),
    __('Status'),
    __('Actions'),
]">

    @forelse ($educations as $education)

        <tr>

            {{-- Institution and Degree --}}
            <td class="min-w-56 px-5 py-4">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 shrink-0 items-center
                                justify-center rounded-sm
                                bg-blue-500/10 text-blue-400">

                        <i data-lucide="graduation-cap"
                           class="h-5 w-5"
                           aria-hidden="true"></i>

                    </div>

                    <div>

                        <p class="font-semibold text-[var(--dash-text)]">

                            {{ $education->institution }}

                        </p>

                        <p class="mt-1 text-xs text-[var(--dash-muted)]">

                            {{ $education->degree }}

                        </p>

                    </div>

                </div>

            </td>

            {{-- Field of Study --}}
            <td class="px-5 py-4">

                <x-ui.badge variant="primary">

                    {{ $education->field_of_study ?: __('Not specified') }}

                </x-ui.badge>

            </td>

            {{-- Study Period --}}
            <td class="whitespace-nowrap px-5 py-4">

                {{ $education->start_date?->translatedFormat('M Y') ?? '-' }}

                -

                {{ $education->end_date?->translatedFormat('M Y') ?? __('Present') }}

            </td>

            {{-- Grade --}}
            <td class="px-5 py-4">

                @if ($education->grade !== null && $education->grade !== '')

                    <x-ui.badge variant="info">
                        {{ $education->grade }}
                    </x-ui.badge>

                @else

                    <span class="text-sm text-[var(--dash-muted)]">
                        {{ __('Not set') }}
                    </span>

                @endif

            </td>

            {{-- Status --}}
            <td class="px-5 py-4">

                <x-ui.badge :variant="
                    !$education->end_date ||
                    $education->end_date->isFuture()
                        ? 'success'
                        : 'default'
                ">

                    {{ !$education->end_date ||
                       $education->end_date->isFuture()
                        ? __('Ongoing')
                        : __('Completed') }}

                </x-ui.badge>

            </td>

            {{-- Actions --}}
            <td class="px-5 py-4">

                <div class="flex items-center gap-2">

                    <a href="{{ route(
                        'dashboard.educations.edit', $education
                    ) }}"
                       title="{{ __('Edit Education') }}"
                       aria-label="{{ __('Edit :title', ['title' => $education->institution]) }}"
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
                              'dashboard.educations.destroy', $education
                          ) }}"
                          data-confirm="{{ __('Delete this education record?') }}" onsubmit="return confirm(this.dataset.confirm)">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                title="{{ __('Delete Education') }}"
                                aria-label="{{ __('Delete :name', ['name' => $education->institution]) }}"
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

            <td colspan="6" class="px-6 py-16 text-center">

                <div class="mx-auto mb-4 flex h-14 w-14
                            items-center justify-center rounded-sm
                            bg-blue-500/10 text-blue-400">

                    <i data-lucide="graduation-cap"
                       class="h-7 w-7"
                       aria-hidden="true"></i>

                </div>

                <h3 class="font-semibold text-[var(--dash-text)]">
                    {{ __('No education records found') }}
                </h3>

                <a href="{{ route('dashboard.educations.create') }}"
                   class="mt-3 inline-block text-sm
                          text-[var(--dash-accent)]">

                    {{ __('Add an education record') }}

                </a>

            </td>

        </tr>

    @endforelse

</x-ui.table>
