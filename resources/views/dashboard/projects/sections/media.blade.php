<div class="space-y-5">

    {{-- Organization --}}
    <x-ui.card :title="__('Organization')">

        <div class="space-y-5">

            <x-forms.select
                name="category_id"
                :label="__('Category')"
                :placeholder="__('Select category')"
                :options="$categories->pluck('name', 'id')->all()"
                :value="$project->category_id"
                :required="true"
            />

            <div>

                <h3 class="mb-3 text-sm font-semibold
                           text-[var(--dash-text)]">

                    {{ __('Technologies') }}

                </h3>

                <div class="grid grid-cols-1
                            gap-2 sm:grid-cols-2
                            xl:grid-cols-1">

                    @forelse ($technologies as $technology)

                        <label class="flex cursor-pointer
                                      items-center gap-3
                                      rounded-sm border
                                      border-[var(--dash-border)]
                                      bg-[var(--dash-subtle)]
                                      px-3 py-2.5
                                      hover:bg-[var(--dash-hover)]">

                            <input type="checkbox"
                                   name="technology_ids[]"
                                   value="{{ $technology->id }}"

                                   @checked(in_array(
                                       $technology->id,
                                       (array) old(
                                           'technology_ids',
                                           $errors->any()
                                               ? []
                                               : $selectedTechnologies
                                       )
                                   ))

                                   class="h-4 w-4
                                          accent-emerald-600">

                            <span class="text-sm
                                         text-[var(--dash-text)]">

                                {{ $technology->name }}

                            </span>

                        </label>

                    @empty

                        <p class="text-xs
                                  text-[var(--dash-muted)]">

                            {{ __('No technologies added yet.') }}

                        </p>

                    @endforelse

                </div>

                <x-forms.error name="technology_ids" />

                @error('technology_ids.*')

                    <p class="mt-2 text-xs
                              text-[var(--dash-danger)]">

                        {{ $message }}

                    </p>

                @enderror

            </div>

        </div>

    </x-ui.card>

    {{-- Project Thumbnail --}}
    <x-ui.card :title="__('Project Media')">

        <div class="space-y-4">

            @if (
                $project->thumbnail &&
                \Illuminate\Support\Facades\Storage::disk('public')
                    ->exists($project->thumbnail)
            )

                <img src="{{ asset(
                    'storage/' . $project->thumbnail
                ) }}"
                     alt="{{ __('Project Thumbnail') }}"
                     class="aspect-video w-full
                            rounded-sm object-cover">

            @else

                <div class="flex aspect-video
                            flex-col items-center
                            justify-center rounded-sm
                            border border-dashed
                            border-[var(--dash-border)]
                            bg-[var(--dash-subtle)]">

                    <i data-lucide="image"
                       class="h-10 w-10
                              text-[var(--dash-muted)]"
                       aria-hidden="true"></i>

                    <p class="mt-3 text-xs
                              text-[var(--dash-muted)]">

                        {{ __('No thumbnail uploaded') }}

                    </p>

                </div>

            @endif

            <x-forms.input
                name="thumbnail"
                :label="__('Project Thumbnail')"
                type="file"
                accept="image/jpeg,image/png,image/webp"
            />

            <p class="text-xs text-[var(--dash-muted)]">

                {{ __('JPG, PNG or WEBP. Maximum 2 MB.') }}

            </p>

        </div>

    </x-ui.card>

    {{-- Visibility --}}
    <x-ui.card :title="__('Featured Status')">

        <x-forms.checkbox
            name="is_featured"
            :label="__('Featured Project')"
            :checked="(bool) $project->is_featured"
        />

        <p class="mt-3 text-xs
                  text-[var(--dash-muted)]">

            {{ __('Highlight this project in your portfolio.') }}

        </p>

    </x-ui.card>

</div>
