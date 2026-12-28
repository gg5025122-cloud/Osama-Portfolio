<x-ui.table :headers="[
    __('Skill'),
    __('Icon'),
    __('Proficiency'),
    __('Actions'),
]">

    @forelse ($skills as $skill)

        @php
            $proficiency = max(
                0,
                min(100, (int) $skill->pivot->proficiency)
            );
        @endphp

        <tr>

            {{-- Skill Name --}}
            <td class="px-5 py-4">

                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 shrink-0
                                items-center justify-center rounded-sm
                                border border-[var(--dash-accent-border)] bg-[var(--dash-accent-soft)] text-[var(--dash-accent)]">

                        <i data-lucide="code-xml"
                           class="h-5 w-5"
                           aria-hidden="true"></i>

                    </div>

                    <span class="font-semibold text-[var(--dash-text)]">

                        {{ $skill->name }}

                    </span>

                </div>

            </td>

            {{-- Icon Name --}}
            <td class="px-5 py-4">

                <x-ui.badge>
                    {{ $skill->icon ?? __('Not set') }}
                </x-ui.badge>

            </td>

            {{-- Proficiency --}}
            <td class="min-w-56 px-5 py-4">

                <div class="max-w-xs space-y-2">

                    <div class="flex items-center justify-between gap-4">

                        <span class="text-xs text-[var(--dash-muted)]">
                            {{ __('Proficiency') }}
                        </span>

                        <span class="text-sm font-semibold
                                     text-[var(--dash-accent)]">

                            {{ $proficiency }}%

                        </span>

                    </div>

                    <progress
                        value="{{ $proficiency }}"
                        max="100"
                        aria-label="{{ __('Proficiency of :name', ['name' => $skill->name]) }}"
                        class="block h-2 w-full overflow-hidden
                               rounded-full appearance-none
                               bg-[var(--dash-subtle)]
                               [&::-webkit-progress-bar]:bg-[var(--dash-subtle)]
                               [&::-webkit-progress-value]:rounded-full
                               [&::-webkit-progress-value]:bg-emerald-500
                               [&::-moz-progress-bar]:rounded-full
                               [&::-moz-progress-bar]:bg-emerald-500">
                    </progress>

                </div>

            </td>

            {{-- Actions --}}
            <td class="px-5 py-4">

                <div class="flex items-center gap-2">

                    <a href="{{ route(
                        'dashboard.skills.edit', $skill
                    ) }}"
                       title="{{ __('Edit Skill') }}"
                       aria-label="{{ __('Edit :title', ['title' => $skill->name]) }}"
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
                              'dashboard.skills.destroy', $skill
                          ) }}"
                          data-confirm="{{ __('Remove this skill?') }}" onsubmit="return confirm(this.dataset.confirm)">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                title="{{ __('Remove Skill') }}"
                                aria-label="{{ __('Remove :name', ['name' => $skill->name]) }}"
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

            <td colspan="4" class="px-6 py-16 text-center">

                <div class="mx-auto mb-4 flex h-14 w-14
                            items-center justify-center rounded-sm
                            border border-[var(--dash-accent-border)] bg-[var(--dash-accent-soft)] text-[var(--dash-accent)]">

                    <i data-lucide="code-xml" class="h-7 w-7"
                       aria-hidden="true"></i>

                </div>

                <h3 class="font-semibold text-[var(--dash-text)]">
                    {{ __('No skills found') }}
                </h3>

                <a href="{{ route('dashboard.skills.create') }}"
                   class="mt-3 inline-block text-sm
                          text-[var(--dash-accent)]">

                    {{ __('Add your first skill') }}

                </a>

            </td>

        </tr>

    @endforelse

</x-ui.table>
