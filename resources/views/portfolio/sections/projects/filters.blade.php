@if ($categories->isNotEmpty())

    <div id="project-filters"
         hidden
         class="mb-10 border-b border-[var(--portfolio-border)]">

        <div class="flex flex-wrap items-center justify-between gap-4">

            <div class="flex flex-wrap gap-6"
                 aria-label="{{ __('Filter projects') }}">

                {{-- All Projects --}}
                <button type="button"
                        data-project-filter="all"
                        aria-pressed="true"
                        class="cursor-pointer border-b-2 border-transparent pb-3.5
                               font-mono text-xs font-semibold uppercase tracking-wider
                               text-[var(--portfolio-muted)] transition
                               hover:text-[var(--portfolio-text)]
                               aria-pressed:border-[var(--accent)]
                               aria-pressed:text-[var(--accent)]">

                    {{ __('All Projects') }}

                </button>

                {{-- Dynamic Categories --}}
                @foreach ($categories as $category)

                    <button type="button"
                            data-project-filter="{{ $category->id }}"
                            aria-pressed="false"
                            class="cursor-pointer border-b-2 border-transparent pb-3.5
                                   font-mono text-xs font-semibold uppercase tracking-wider
                                   text-[var(--portfolio-muted)] transition
                                   hover:text-[var(--portfolio-text)]
                                   aria-pressed:border-[var(--accent)]
                                   aria-pressed:text-[var(--accent)]">

                        {{ $category->name }}

                    </button>

                @endforeach

            </div>

            <p id="project-filter-status"
               data-status-template="{{ __('Showing :count of :total projects') }}"
               aria-live="polite"
               class="pb-3.5 font-mono text-[11px] text-[var(--portfolio-muted)]">
            </p>

        </div>

    </div>

@endif
