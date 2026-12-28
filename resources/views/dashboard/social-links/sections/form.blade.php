<x-ui.card
    :title="__('Social Profile')"
    :description="__('Enter your social or professional profile information.')"
>

    <form action="{{ $action }}" method="POST" class="space-y-6">

        @csrf

        @if ($method === 'PUT')
            @method('PUT')
        @endif

        <x-forms.input
            name="platform"
            :label="__('Platform Name')"
            placeholder="LinkedIn, GitHub..."
            :value="$socialLink->platform"
            required
        />

        <x-forms.input
            name="url"
            :label="__('Profile URL')"
            type="url"
            placeholder="https://"
            :value="$socialLink->url"
            required
        />

        <div class="grid gap-5 sm:grid-cols-2">

            <x-forms.input
                name="icon"
                :label="__('Icon Name')"
                placeholder="link"
                :value="$socialLink->icon"
            />

            <x-forms.input
                name="sort_order"
                :label="__('Sort Order')"
                type="number"
                :value="$socialLink->sort_order ?? 0"
                required
            />

        </div>

        <p class="text-xs text-[var(--dash-muted)]">
            {{ __('Lower numbers appear first.') }}
        </p>

        <div class="flex items-center justify-end gap-3
                    border-t border-[var(--dash-border)] pt-5">

            <a href="{{ route('dashboard.social-links.index') }}"
               class="rounded-sm border border-[var(--dash-border)]
                      px-4 py-2.5 text-sm
                      text-[var(--dash-muted)]
                      hover:bg-[var(--dash-hover)]">

                {{ __('Cancel') }}

            </a>

            <x-ui.button type="submit" icon="save">

                {{ __('Save Social Link') }}

            </x-ui.button>

        </div>

    </form>

</x-ui.card>
