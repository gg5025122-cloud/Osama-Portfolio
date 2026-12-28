<x-ui.table :headers="[
    __('Technology'),
    __('Slug'),
    __('Color'),
    __('Projects'),
    __('Actions'),
]">

    @forelse ($technologies as $technology)

        <tr>

            {{-- Technology Name --}}
            <td class="px-5 py-4">

                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 shrink-0
                                items-center justify-center rounded-sm
                                border border-[var(--dash-accent-border)] bg-[var(--dash-accent-soft)] text-[var(--dash-accent)]">

                        <i data-lucide="cpu"
                           class="h-5 w-5"
                           aria-hidden="true"></i>

                    </div>

                    <span class="font-semibold text-[var(--dash-text)]">

                        {{ $technology->name }}

                    </span>

                </div>

            </td>

            {{-- Slug --}}
            <td class="px-5 py-4">

                <x-ui.badge>
                    {{ $technology->slug }}
                </x-ui.badge>

            </td>

            {{-- Technology Color --}}
            <td class="px-5 py-4">

                @if ($technology->color)

                    <div class="flex items-center gap-3">

                        @if (preg_match(
                            '/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i',
                            $technology->color
                        ))

                            <span class="h-6 w-6 shrink-0 rounded-md
                                         border border-[var(--dash-border)]"
                                  style="background-color: {{ $technology->color }}"
                                  aria-hidden="true"></span>

                        @endif

                        <span class="text-xs text-[var(--dash-muted)]">

                            {{ $technology->color }}

                        </span>

                    </div>

                @else

                    <span class="text-sm text-[var(--dash-muted)]">
                        {{ __('Not set') }}
                    </span>

                @endif

            </td>

            {{-- Projects Count --}}
            <td class="px-5 py-4">

                <x-ui.badge variant="primary">

                    {{ __('Projects: :count', ['count' => $technology->projects_count]) }}

                </x-ui.badge>

            </td>

            {{-- Actions --}}
            <td class="px-5 py-4">

                <div class="flex items-center gap-2">

                    <a href="{{ route(
                        'dashboard.technologies.edit', $technology
                    ) }}"
                       title="{{ __('Edit Technology') }}"
                       aria-label="{{ __('Edit :title', ['title' => $technology->name]) }}"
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
                              'dashboard.technologies.destroy',
                              $technology
                          ) }}"
                          data-confirm="{{ __('Delete this technology?') }}" onsubmit="return confirm(this.dataset.confirm)">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                title="{{ __('Delete Technology') }}"
                                aria-label="{{ __('Delete :name', ['name' => $technology->name]) }}"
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
                            border border-[var(--dash-accent-border)] bg-[var(--dash-accent-soft)] text-[var(--dash-accent)]">

                    <i data-lucide="cpu" class="h-7 w-7"
                       aria-hidden="true"></i>

                </div>

                <h3 class="font-semibold text-[var(--dash-text)]">
                    {{ __('No technologies found') }}
                </h3>

                <a href="{{ route('dashboard.technologies.create') }}"
                   class="mt-3 inline-block text-sm
                          text-[var(--dash-accent)]">

                    {{ __('Add a technology') }}

                </a>

            </td>

        </tr>

    @endforelse

</x-ui.table>
