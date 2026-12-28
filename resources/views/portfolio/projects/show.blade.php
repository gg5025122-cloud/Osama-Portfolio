@extends('layouts.portfolio')

@section(
    'title',
    $project->title . ' | ' .
    (($owner?->name === 'Osama Mohammed Naji Sharyan' && app()->getLocale() === 'ar')
        ? 'أسامة محمد ناجي شريان'
        : ($owner?->name ?? __('Osama Mohammed Naji Sharyan')))
)

@section(
    'meta-description',
    \Illuminate\Support\Str::limit(
        strip_tags(
            $project->summary
                ?: ($project->description ?: $project->title)
        ),
        160
    )
)

@section('content')

    <section class="min-h-screen bg-[var(--portfolio-bg)]">

        <div class="mx-auto max-w-[1440px] px-5 py-10 sm:px-8 lg:px-12 lg:py-16">

            {{-- Back Bar --}}
            <div class="mb-10 flex items-center justify-between border-b border-[var(--portfolio-border)] pb-5">

                <a href="{{ route('portfolio.index') }}#projects"
                   class="inline-flex items-center gap-2 font-mono text-xs font-semibold
                          uppercase tracking-wider text-[var(--portfolio-muted)]
                          transition hover:text-[var(--accent)]">

                    <i data-lucide="arrow-left" class="h-4 w-4 rtl:rotate-180" aria-hidden="true"></i>

                    {{ __('Back to Projects') }}

                </a>

                <span class="editorial-index">CASE STUDY</span>

            </div>

            {{-- Project Heading --}}
            @include('portfolio.projects.sections.heading')

            {{-- Image Gallery --}}
            @include('portfolio.projects.sections.gallery')

            {{-- Project Information --}}
            <div class="mt-12 grid items-start gap-6 lg:grid-cols-12">

                <div class="min-w-0 lg:col-span-8">
                    @include('portfolio.projects.sections.description')
                </div>

                <aside class="min-w-0 lg:sticky lg:top-24 lg:col-span-4">
                    @include('portfolio.projects.sections.details')
                </aside>

            </div>

        </div>

    </section>

@endsection
