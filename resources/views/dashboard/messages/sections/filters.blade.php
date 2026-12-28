<section class="dashboard-panel p-5">

    <form method="GET"
          action="{{ route('dashboard.messages.index') }}"
          class="flex flex-wrap items-end gap-4">

        <div class="min-w-52 flex-1 sm:max-w-sm">

            <x-forms.select
                name="status"
                :label="__('Message Status')"
                :placeholder="__('All Messages')"
                :options="array_map(fn ($label) => __($label), $statuses)"
                :value="$status ?? ''"
            />

        </div>

        <x-ui.button type="submit">

            {{ __('Apply Filter') }}

        </x-ui.button>

        <a href="{{ route('dashboard.messages.index') }}"
           class="rounded-sm border border-[var(--dash-border)]
                  px-4 py-2.5 text-sm font-medium
                  text-[var(--dash-muted)]
                  hover:bg-[var(--dash-hover)]">

            {{ __('Reset') }}

        </a>

    </form>

</section>
