@php
    $disk = \Illuminate\Support\Facades\Storage::disk('public');

    $images = $project->images->filter(
        fn ($image) => $image->image_path
            && $disk->exists($image->image_path)
    );
@endphp

<div class="space-y-8">

    @if ($project->thumbnail && $disk->exists($project->thumbnail))

        <div class="bento-cell overflow-hidden p-2 sm:p-3">
            <img src="{{ asset('storage/' . $project->thumbnail) }}"
                 alt="{{ $project->title }}"
                 class="max-h-[680px] w-full object-contain bg-[var(--portfolio-surface)]"
                 fetchpriority="high">
        </div>

    @endif

    @if ($images->isNotEmpty())

        <section>

            <h2 class="editorial-index mb-6 border-b border-[var(--portfolio-border)] pb-3">
                {{ __('Project Gallery') }}
            </h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                @foreach ($images as $image)

                    <figure class="bento-cell bento-interactive overflow-hidden">

                        <a href="{{ asset('storage/' . $image->image_path) }}"
                           data-gallery-image
                           target="_blank"
                           rel="noopener noreferrer"
                           class="group relative block aspect-[16/10] overflow-hidden bg-[var(--portfolio-surface)]">

                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                 alt="{{ $image->caption ?: $project->title }}"
                                 loading="lazy"
                                 class="h-full w-full object-cover transition duration-500
                                        motion-safe:group-hover:scale-105">

                            <span class="overlay-dark absolute end-3 bottom-3 bg-[#0c0b0a]/80 p-2 text-[#f5f2eb]
                                         transition group-hover:bg-[#d9411e]">
                                <i data-lucide="eye" class="h-4 w-4" aria-hidden="true"></i>
                            </span>

                        </a>

                        @if ($image->caption)
                            <figcaption class="border-t border-[var(--portfolio-border)] p-4
                                               font-mono text-xs text-[var(--portfolio-muted)]">
                                {{ $image->caption }}
                            </figcaption>
                        @endif

                    </figure>

                @endforeach

            </div>

        </section>

        <dialog id="project-gallery-dialog"
                aria-label="{{ __('Project image preview') }}"
                class="fixed inset-0 m-auto max-h-[90dvh] w-[90vw] max-w-6xl
                       overflow-auto border border-[#3d3730] bg-[#0c0b0a]
                       p-4 text-[#f5f2eb] shadow-2xl backdrop:bg-black/85">

            <div class="flex justify-end pb-3">
                <button type="button"
                        data-gallery-close
                        aria-label="{{ __('Close image preview') }}"
                        class="cursor-pointer border border-[#3d3730] p-2 text-[#f5f2eb]
                               transition hover:border-[#f05a36] hover:bg-[#f05a36]">
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>
            </div>

            <img id="gallery-preview-image"
                 alt=""
                 class="mx-auto max-h-[75dvh] w-full object-contain">

        </dialog>

    @endif

</div>
