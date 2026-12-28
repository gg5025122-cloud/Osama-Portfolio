<section class="space-y-5">

    <h2 class="text-lg font-bold tracking-tight text-[var(--dash-text)]">
        {{ __('Gallery Images') }}
    </h2>

    @if ($errors->any())

        <x-ui.alert type="danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </x-ui.alert>

    @endif

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">

        @forelse ($images as $image)

            <article class="dashboard-panel overflow-hidden">

                <div class="relative aspect-video overflow-hidden bg-[var(--dash-subtle)]">
                    <img src="{{ asset('storage/' . $image->image_path) }}"
                         alt="{{ $image->caption ?? $project->title }}"
                         loading="lazy"
                         class="h-full w-full object-cover">
                </div>

                <div class="space-y-4 p-5">

                    <form method="POST"
                          action="{{ route('dashboard.projects.images.update', [$project, $image]) }}"
                          class="space-y-4">

                        @csrf
                        @method('PUT')

                        <div class="space-y-1.5">

                            <label for="caption-{{ $image->id }}"
                                   class="block text-xs font-semibold text-[var(--dash-text)]">
                                {{ __('Caption') }}
                            </label>

                            <input data-ui="field"
                                   type="text"
                                   id="caption-{{ $image->id }}"
                                   name="caption"
                                   value="{{ $image->caption }}"
                                   maxlength="255"
                                   class="w-full rounded-sm border border-[var(--dash-border)] px-3.5 py-2.5 text-sm">

                        </div>

                        <div class="space-y-1.5">

                            <label for="order-{{ $image->id }}"
                                   class="block text-xs font-semibold text-[var(--dash-text)]">
                                {{ __('Sort Order') }}
                            </label>

                            <input data-ui="field"
                                   type="number"
                                   id="order-{{ $image->id }}"
                                   name="sort_order"
                                   min="0"
                                   max="99999"
                                   value="{{ $image->sort_order }}"
                                   required
                                   class="w-full rounded-sm border border-[var(--dash-border)] px-3.5 py-2.5 text-sm">

                        </div>

                        <x-ui.button type="submit" icon="save" class="w-full">
                            {{ __('Save Changes') }}
                        </x-ui.button>

                    </form>

                    <form method="POST"
                          action="{{ route('dashboard.projects.images.destroy', [$project, $image]) }}"
                          data-confirm="{{ __('Delete this image?') }}"
                          onsubmit="return confirm(this.dataset.confirm)">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="flex w-full cursor-pointer items-center justify-center gap-2
                                       rounded-sm border border-rose-500/25 bg-rose-500/10
                                       px-4 py-2.5 text-sm font-semibold text-rose-500
                                       transition hover:bg-rose-500/20">

                            <i data-lucide="trash-2" class="h-4 w-4" aria-hidden="true"></i>

                            {{ __('Delete Image') }}

                        </button>

                    </form>

                </div>

            </article>

        @empty

            <div class="dashboard-panel col-span-full flex flex-col items-center
                        border-dashed p-14 text-center">

                <div class="flex h-14 w-14 items-center justify-center rounded-sm
                            bg-[var(--dash-accent-soft)] text-[var(--dash-accent)]">
                    <i data-lucide="image" class="h-7 w-7" aria-hidden="true"></i>
                </div>

                <p class="mt-4 text-sm font-medium text-[var(--dash-muted)]">
                    {{ __('No images uploaded yet.') }}
                </p>

            </div>

        @endforelse

    </div>

</section>
