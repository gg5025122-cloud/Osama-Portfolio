<section class="dashboard-panel overflow-hidden">

    {{-- Section Header --}}
    <div class="flex flex-wrap items-center
                justify-between gap-4
                border-b border-[var(--dash-border)]
                px-5 py-5">

        <div>

            <h2 class="text-base font-semibold
                       text-[var(--dash-text)]">

                {{ __('Recent Projects') }}

            </h2>

            <p class="mt-1 text-xs
                      text-[var(--dash-muted)]">

                {{ __('Your latest added projects.') }}

            </p>

        </div>

        <a href="{{ route('dashboard.projects.index') }}"
           class="inline-flex items-center gap-2
                  rounded-sm border
                  border-[var(--dash-border)]
                  px-3 py-2 text-xs font-medium
                  text-[var(--dash-accent)]
                  hover:bg-[var(--dash-accent-soft)]">

            {{ __('View All Projects') }}

            <i data-lucide="arrow-right"
               class="h-4 w-4 rtl:rotate-180"
               aria-hidden="true"></i>

        </a>

    </div>

    @if ($recentProjects->isNotEmpty())

        {{-- Projects Table --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="border-b
                              border-[var(--dash-border)]
                              bg-[var(--dash-subtle)]">

                    <tr class="text-start
                               text-[var(--dash-muted)]">

                        <th scope="col"
                            class="px-5 py-4 font-medium">

                            {{ __('Project') }}

                        </th>

                        <th scope="col"
                            class="px-5 py-4 font-medium">

                            {{ __('Category') }}

                        </th>

                        <th scope="col"
                            class="px-5 py-4 font-medium">

                            {{ __('Featured') }}

                        </th>

                        <th scope="col"
                            class="px-5 py-4 font-medium">

                            {{ __('Created') }}

                        </th>

                        <th scope="col"
                            class="px-5 py-4 font-medium">

                            {{ __('Actions') }}

                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y
                              divide-[var(--dash-border)]">

                    @foreach ($recentProjects as $project)

                        <tr class="transition-colors
                                   hover:bg-[var(--dash-hover)]">

                            {{-- Project --}}
                            <td class="whitespace-nowrap
                                       px-5 py-4">

                                <div class="flex items-center gap-3">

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
                                             class="h-11 w-14 shrink-0
                                                    rounded-sm
                                                    object-cover">

                                    @else

                                        <div class="flex h-11 w-14
                                                    shrink-0 items-center
                                                    justify-center rounded-sm
                                                    bg-[var(--dash-accent-soft)]
                                                    text-[var(--dash-accent)]">

                                            <i data-lucide="folder-kanban"
                                               class="h-5 w-5"
                                               aria-hidden="true"></i>

                                        </div>

                                    @endif

                                    <span class="font-medium
                                                 text-[var(--dash-text)]">

                                        {{ $project->title }}

                                    </span>

                                </div>

                            </td>

                            {{-- Category --}}
                            <td class="whitespace-nowrap
                                       px-5 py-4">

                                    <span class="border border-[var(--dash-border-strong)]
                                                 bg-[var(--dash-subtle)]
                                                 px-2 py-0.5 font-mono text-[10px] font-semibold
                                                 text-[var(--dash-text-secondary)]">

                                    {{ $project->category?->name
                                        ?? __('Uncategorized') }}

                                </span>

                            </td>

                            {{-- Featured --}}
                            <td class="whitespace-nowrap
                                       px-5 py-4">

                                @if ($project->is_featured)

                                    <span class="border border-[var(--dash-accent-border)]
                                                 bg-[var(--dash-accent-soft)]
                                                 px-2 py-0.5 font-mono text-[10px] font-semibold
                                                 text-[var(--dash-accent)]">

                                        {{ __('Featured') }}

                                    </span>

                                @else

                                    <span class="text-xs
                                                 text-[var(--dash-muted)]">

                                        {{ __('Standard') }}

                                    </span>

                                @endif

                            </td>

                            {{-- Created Date --}}
                            <td class="whitespace-nowrap
                                       px-5 py-4 text-xs
                                       text-[var(--dash-muted)]">

                                {{ $project->created_at?->translatedFormat(
                                    'M d, Y'
                                ) ?? '-' }}

                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-2">

                                    <a href="{{ route(
                                        'portfolio.projects.show',
                                        $project->slug
                                    ) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       aria-label="{{ __('View :title', ['title' => $project->title]) }}"
                                       title="{{ __('View project') }}"
                                       class="rounded-sm p-2
                                              text-[var(--dash-muted)]
                                              hover:bg-[var(--dash-subtle)]
                                              hover:text-[var(--dash-accent)]">

                                        <i data-lucide="eye"
                                           class="h-4 w-4"
                                           aria-hidden="true"></i>

                                    </a>

                                    <a href="{{ route(
                                        'dashboard.projects.edit',
                                        $project
                                    ) }}"
                                       aria-label="{{ __('Edit :title', ['title' => $project->title]) }}"
                                       title="{{ __('Edit project') }}"
                                       class="rounded-sm p-2
                                              text-[var(--dash-muted)]
                                              hover:bg-[var(--dash-subtle)]
                                              hover:text-[var(--dash-accent)]">

                                        <i data-lucide="pencil"
                                           class="h-4 w-4"
                                           aria-hidden="true"></i>

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        {{-- Empty State --}}
        <div class="flex flex-col
                    items-center px-6 py-14
                    text-center">

            <div class="flex h-14 w-14
                        items-center justify-center
                        rounded-sm bg-[var(--dash-accent-soft)]
                        text-[var(--dash-accent)]">

                <i data-lucide="folder-kanban"
                   class="h-7 w-7"
                   aria-hidden="true"></i>

            </div>

            <h3 class="mt-4 font-semibold
                       text-[var(--dash-text)]">

                {{ __('No projects yet') }}

            </h3>

            <p class="mt-2 text-sm
                      text-[var(--dash-muted)]">

                {{ __('Add your first portfolio project.') }}

            </p>

            <a href="{{ route('dashboard.projects.create') }}"
               class="mt-5 inline-flex items-center
                      gap-2 rounded-sm bg-[#d9411e]
                      px-4 py-2.5 text-sm
                      font-semibold text-white
                      hover:bg-[#b83315]">

                <i data-lucide="plus"
                   class="h-4 w-4"
                   aria-hidden="true"></i>

                {{ __('Add Project') }}

            </a>

        </div>

    @endif

</section>
