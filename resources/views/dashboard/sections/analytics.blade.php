<section class="space-y-5"
         aria-label="{{ __('Portfolio analytics') }}">

    {{-- Charts --}}
    <div class="grid gap-5 xl:grid-cols-3">

        {{-- Activity Chart --}}
        <article class="dashboard-panel min-w-0 p-6 xl:col-span-2">

            <div class="mb-5">

                <h2 class="font-semibold
                           text-[var(--dash-text)]">

                    {{ __('Portfolio Activity') }}

                </h2>

                <p class="mt-1 text-xs
                          text-[var(--dash-muted)]">

                    {{ __('Projects and messages over the last 6 months.') }}

                </p>

            </div>

            {{-- Activity Summary --}}
            <div class="mb-5 flex flex-wrap gap-8">

                <div>

                    <p class="text-xs text-[var(--dash-muted)]">

                        {{ __('Projects Added') }}

                    </p>

                    <p class="mt-1 font-mono text-2xl font-bold tabular-nums text-[var(--dash-accent)]">

                        {{ array_sum(
                            $chartData['activity']['projects']
                        ) }}

                    </p>

                </div>

                <div>

                    <p class="text-xs text-[var(--dash-muted)]">

                        {{ __('Messages Received') }}

                    </p>

                    <p class="mt-1 font-mono text-2xl font-bold tabular-nums text-[var(--dash-text-secondary)]">

                        {{ array_sum(
                            $chartData['activity']['messages']
                        ) }}

                    </p>

                </div>

            </div>

            <div class="relative h-64 w-full">

                <canvas id="portfolio-activity-chart"
                        role="img"
                        aria-label="{{ __('Monthly projects and messages') }}">
                </canvas>

            </div>

        </article>

        {{-- Distribution Chart --}}
        <article class="dashboard-panel min-w-0 p-6">

            <h2 class="font-semibold
                       text-[var(--dash-text)]">

                {{ __('Project Distribution') }}

            </h2>

            <p class="mt-1 text-xs
                      text-[var(--dash-muted)]">

                {{ __('Projects by category.') }}

            </p>

            @if (!empty($chartData['distribution']['values']))

                <div class="relative mt-5 h-72 w-full">

                    <canvas id="project-distribution-chart"
                            role="img"
                            aria-label="{{ __('Project categories') }}">
                    </canvas>

                </div>

            @else

                <div class="flex h-64 flex-col
                            items-center justify-center
                            text-[var(--dash-muted)]">

                    <i data-lucide="folder-kanban"
                       class="mb-3 h-8 w-8"
                       aria-hidden="true"></i>

                    <p class="text-sm">

                        {{ __('No project data available.') }}

                    </p>

                </div>

            @endif

        </article>

    </div>

    {{-- Profile and Recent Messages --}}
    <div class="grid gap-5 xl:grid-cols-3">

        {{-- Profile Completion --}}
        <article class="dashboard-panel p-6">

            <h2 class="font-semibold
                       text-[var(--dash-text)]">

                {{ __('Profile Completion') }}

            </h2>

            <div class="relative mx-auto my-6
                        flex h-32 w-32 items-center
                        justify-center rounded-full"

                 role="progressbar"
                 aria-label="{{ __('Profile Completion') }}"
                 aria-valuenow="{{ $profileCompletion }}"
                 aria-valuemin="0"
                 aria-valuemax="100"

                 style="background: conic-gradient(
                     var(--dash-accent)
                     {{ $profileCompletion }}%,
                     var(--dash-border) 0
                 );">

                <div class="flex h-28 w-28
                            flex-col items-center justify-center
                            rounded-full
                            bg-[var(--dash-panel)]">

                    <span class="text-3xl font-bold
                                 text-[var(--dash-text)]">

                        {{ $profileCompletion }}%

                    </span>

                    <span class="text-xs
                                 text-[var(--dash-muted)]">

                        {{ __('Complete') }}

                    </span>

                </div>

            </div>

            <div class="space-y-3">

                @foreach ($profileFields as $label => $completed)

                    <div class="flex items-center
                                justify-between gap-3">

                        <span class="text-sm
                                     text-[var(--dash-muted)]">

                            {{ __($label) }}

                        </span>

                        <i data-lucide="{{ $completed
                            ? 'circle-check'
                            : 'circle-alert' }}"

                           @class([
                               'h-4 w-4',

                               'text-[var(--dash-accent)]'
                                   => $completed,

                               'text-amber-400'
                                   => !$completed,
                           ])

                           aria-label="{{ $completed
                               ? __('Completed')
                               : __('Incomplete') }}">

                        </i>

                    </div>

                @endforeach

            </div>

            <a href="{{ route('dashboard.profile.edit') }}"
               class="mt-6 flex items-center
                      justify-center gap-2 rounded-sm
                      border border-[var(--dash-border)]
                      px-4 py-2.5 text-sm
                      font-medium
                      text-[var(--dash-accent)]
                      hover:bg-[var(--dash-accent-soft)]">

                {{ __('Edit Profile') }}

                <i data-lucide="arrow-right"
                   class="h-4 w-4 rtl:rotate-180"
                   aria-hidden="true"></i>

            </a>

        </article>

        {{-- Recent Messages --}}
        <article class="dashboard-panel overflow-hidden xl:col-span-2">

            <div class="flex items-center
                        justify-between gap-3
                        border-b border-[var(--dash-border)]
                        p-5">

                <div>

                    <h2 class="font-semibold
                               text-[var(--dash-text)]">

                        {{ __('Recent Messages') }}

                    </h2>

                    <p class="mt-1 text-xs
                              text-[var(--dash-muted)]">

                        {{ __('Latest incoming messages.') }}

                    </p>

                </div>

                <a href="{{ route('dashboard.messages.index') }}"
                   class="text-xs font-medium
                          text-[var(--dash-accent)]">

                    {{ __('View All') }}

                </a>

            </div>

            <div class="divide-y
                        divide-[var(--dash-border)]">

                @forelse ($recentMessages as $message)

                    <a href="{{ route(
                        'dashboard.messages.show',
                        $message
                    ) }}"
                       class="flex items-center gap-4
                              p-5 transition-colors
                              hover:bg-[var(--dash-hover)]">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-sm
                                    border border-[var(--dash-accent-border)]
                                    bg-[var(--dash-accent-soft)]
                                    text-sm font-bold text-[var(--dash-accent)]">

                            {{ \Illuminate\Support\Str::upper(
                                \Illuminate\Support\Str::substr(
                                    $message->name,
                                    0,
                                    1
                                )
                            ) }}

                        </div>

                        <div class="min-w-0 flex-1">

                            <p class="truncate text-sm
                                      font-semibold
                                      text-[var(--dash-text)]">

                                {{ $message->name }}

                            </p>

                            <p class="mt-1 truncate text-xs
                                      text-[var(--dash-muted)]">

                                {{ $message->subject }}

                            </p>

                            <p class="mt-1 truncate text-xs
                                      text-[var(--dash-muted)]">

                                {{ \Illuminate\Support\Str::limit(
                                    $message->message,
                                    70
                                ) }}

                            </p>

                        </div>

                        <div class="shrink-0 text-end">

                            @if (
                                $message->status ===
                                \App\Models\ContactMessage::STATUS_NEW
                            )

                                <span class="rounded-md
                                             bg-[var(--dash-accent-soft)]
                                             px-2 py-1 text-xs
                                             text-[var(--dash-accent)]">

                                    {{ __('New') }}

                                </span>

                            @endif

                            <p class="mt-2 text-[10px]
                                      text-[var(--dash-muted)]">

                                {{ $message->created_at
                                    ?->diffForHumans() }}

                            </p>

                        </div>

                    </a>

                @empty

                    <div class="flex flex-col
                                items-center p-12">

                        <i data-lucide="mail"
                           class="mb-3 h-8 w-8
                                  text-[var(--dash-muted)]"
                           aria-hidden="true"></i>

                        <p class="text-sm
                                  text-[var(--dash-muted)]">

                            {{ __('No messages received yet.') }}

                        </p>

                    </div>

                @endforelse

            </div>

        </article>

    </div>

    {{-- Chart Data --}}
    <script type="application/json"
            id="dashboard-chart-data">
        @json($chartData)
    </script>

    <p id="dashboard-chart-error"
       data-message="{{ __('Charts could not be loaded.') }}"
       role="status"
       hidden
       class="text-sm text-amber-400">
    </p>

</section>
