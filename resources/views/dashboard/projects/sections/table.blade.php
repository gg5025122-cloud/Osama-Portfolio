<x-ui.table :headers="[
    __('Project'),
    __('Category'),
    __('Technologies'),
    __('Images'),
    __('Status'),
    __('Actions'),
]">

    @forelse ($projects as $project)

        <tr>

            {{-- Project Information --}}
            <td class="min-w-64 px-5 py-4">

                <div class="flex items-center gap-4">

                    @if (
                        $project->thumbnail &&
                        \Illuminate\Support\Facades\Storage::disk('public')
                            ->exists($project->thumbnail)
                    )

                        <img src="{{ asset(
                            'storage/' . $project->thumbnail
                        ) }}"
                             alt=""
                             loading="lazy"
                             class="h-14 w-20 shrink-0
                                    rounded-sm object-cover">

                    @else

                        <div class="flex h-14 w-20
                                    shrink-0 items-center
                                    justify-center rounded-sm
                                    bg-[var(--dash-accent-soft)]
                                    text-[var(--dash-accent)]">

                            <i data-lucide="folder-kanban"
                               class="h-6 w-6"
                               aria-hidden="true"></i>

                        </div>

                    @endif

                    <div class="min-w-0">

                        <p class="font-semibold
                                  text-[var(--dash-text)]">

                            {{ $project->title }}

                        </p>

                        <p class="mt-1 max-w-xs truncate
                                  text-xs text-[var(--dash-muted)]">

                            {{ $project->summary }}

                        </p>

                    </div>

                </div>

            </td>

            {{-- Category --}}
            <td class="whitespace-nowrap px-5 py-4">

                <x-ui.badge variant="primary">

                    {{ $project->category?->name
                        ?? __('Uncategorized') }}

                </x-ui.badge>

            </td>

            {{-- Technologies --}}
            <td class="px-5 py-4">

                <div class="flex items-center gap-2
                            text-[var(--dash-muted)]">

                    <i data-lucide="cpu"
                       class="h-4 w-4"
                       aria-hidden="true"></i>

                    {{ $project->technologies_count }}

                </div>

            </td>

            {{-- Images --}}
            <td class="px-5 py-4">

                <div class="flex items-center gap-2
                            text-[var(--dash-muted)]">

                    <i data-lucide="image"
                       class="h-4 w-4"
                       aria-hidden="true"></i>

                    {{ $project->images_count }}

                </div>

            </td>

            {{-- Status --}}
            <td class="px-5 py-4">

                @if ($project->is_featured)

                    <x-ui.badge variant="success">

                        {{ __('Featured') }}

                    </x-ui.badge>

                @else

                    <x-ui.badge>

                        {{ __('Standard') }}

                    </x-ui.badge>

                @endif

            </td>

            {{-- Actions --}}
            <td class="px-5 py-4">

                <div class="flex items-center gap-2">

                    {{-- Edit --}}
                    <a href="{{ route(
                        'dashboard.projects.edit',
                        $project
                    ) }}"
                       title="{{ __('Edit project') }}"
                       aria-label="{{ __('Edit :title', ['title' => $project->title]) }}"
                       class="rounded-sm
                              border border-[var(--dash-border)]
                              p-2 text-[var(--dash-accent)]
                              hover:bg-[var(--dash-accent-soft)]">

                        <i data-lucide="pencil"
                           class="h-4 w-4"
                           aria-hidden="true"></i>

                    </a>

                    {{-- Gallery --}}
                    <a href="{{ route(
                        'dashboard.projects.images.index',
                        $project
                    ) }}"
                       title="{{ __('Manage gallery') }}"
                       aria-label="{{ __('Gallery for :title', ['title' => $project->title]) }}"
                       class="rounded-sm
                              border border-[var(--dash-border)]
                              p-2 text-[var(--dash-accent)] transition
                              hover:border-[var(--dash-accent-border)]
                              hover:bg-[var(--dash-accent-soft)]">

                        <i data-lucide="image"
                           class="h-4 w-4"
                           aria-hidden="true"></i>

                    </a>

                    {{-- Delete --}}
                    <form method="POST"
                          action="{{ route(
                              'dashboard.projects.destroy',
                              $project
                          ) }}"
                          data-confirm="{{ __('Delete this project?') }}" onsubmit="return confirm(this.dataset.confirm)">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                title="{{ __('Delete project') }}"
                                aria-label="{{ __('Delete :name', ['name' => $project->title]) }}"
                                class="rounded-sm
                                       border border-[var(--dash-border)]
                                       p-2 text-[var(--dash-danger)]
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

            <td colspan="6">

                <div class="flex flex-col
                            items-center px-6 py-16
                            text-center">

                    <div class="flex h-16 w-16
                                items-center justify-center
                                rounded-sm bg-[var(--dash-accent-soft)]
                                text-[var(--dash-accent)]">

                        <i data-lucide="folder-kanban"
                           class="h-8 w-8"
                           aria-hidden="true"></i>

                    </div>

                    <h3 class="mt-4 font-semibold
                               text-[var(--dash-text)]">

                        {{ __('No projects found') }}

                    </h3>

                    <p class="mt-2 text-sm
                              text-[var(--dash-muted)]">

                        {{ __('Try different filters or add a project.') }}

                    </p>

                    <a href="{{ route('dashboard.projects.index') }}"
                       class="mt-4 text-sm font-medium
                              text-[var(--dash-accent)]">

                        {{ __('Clear Filters') }}

                    </a>

                </div>

            </td>

        </tr>

    @endforelse

</x-ui.table>
