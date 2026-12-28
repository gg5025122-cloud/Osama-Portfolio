<div id="projects-grid"
     class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-12">

    @foreach ($projects as $project)

        <div data-project-card
             data-category="{{ $project->category_id ?? '' }}"
             @class([
                 'h-full',
                 'lg:col-span-6' => $loop->index < 2,
                 'lg:col-span-4' => $loop->index >= 2,
             ])>

            <x-portfolio.project-card
                :project="$project"
                :index="$loop->iteration"
            />

        </div>

    @endforeach

</div>

<div id="projects-empty-state"
     hidden
     class="bento-cell mt-6 p-14 text-center">

    <i data-lucide="folder-kanban"
       class="mx-auto h-10 w-10 text-[var(--portfolio-muted)]"
       aria-hidden="true"></i>

    <h3 class="font-display mt-4 text-base font-bold text-[var(--portfolio-text)]">
        {{ __('No projects found.') }}
    </h3>

</div>
