<x-ui.table :headers="[
    __('Category'),
    __('Slug'),
    __('Projects'),
    __('Actions'),
]">

    @forelse ($categories as $category)

        <tr>

            {{-- Category Name --}}
            <td class="px-5 py-4">

                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 shrink-0
                                items-center justify-center rounded-sm
                                bg-[var(--dash-accent-soft)] text-[var(--dash-accent)]">

                        <i data-lucide="layers"
                           class="h-5 w-5"
                           aria-hidden="true"></i>

                    </div>

                    <span class="font-semibold text-[var(--dash-text)]">
                        {{ $category->name }}
                    </span>

                </div>

            </td>

            {{-- Slug --}}
            <td class="px-5 py-4">

                <x-ui.badge>
                    {{ $category->slug }}
                </x-ui.badge>

            </td>

            {{-- Projects Count --}}
            <td class="px-5 py-4">

                <x-ui.badge variant="primary">
                    {{ __('Projects: :count', ['count' => $category->projects_count]) }}
                </x-ui.badge>

            </td>

            {{-- Actions --}}
            <td class="px-5 py-4">

                <div class="flex items-center gap-2">

                    <a href="{{ route(
                        'dashboard.categories.edit', $category
                    ) }}"
                       title="{{ __('Edit Category') }}"
                       aria-label="{{ __('Edit :title', ['title' => $category->name]) }}"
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
                              'dashboard.categories.destroy', $category
                          ) }}"
                          data-confirm="{{ __('Delete this category?') }}" onsubmit="return confirm(this.dataset.confirm)">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                title="{{ __('Delete Category') }}"
                                aria-label="{{ __('Delete :name', ['name' => $category->name]) }}"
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
            <td colspan="4" class="px-6 py-16 text-center">

                <div class="mx-auto mb-4 flex h-14 w-14
                            items-center justify-center rounded-sm
                            bg-[var(--dash-accent-soft)] text-[var(--dash-accent)]">

                    <i data-lucide="layers" class="h-7 w-7"
                       aria-hidden="true"></i>

                </div>

                <h3 class="font-semibold text-[var(--dash-text)]">
                    {{ __('No categories found') }}
                </h3>

                <a href="{{ route('dashboard.categories.create') }}"
                   class="mt-3 inline-block text-sm
                          text-[var(--dash-accent)]">

                    {{ __('Create a category') }}

                </a>

            </td>
        </tr>

    @endforelse

</x-ui.table>
