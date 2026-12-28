<form action="{{ $action }}"
      method="POST"
      enctype="multipart/form-data"
      class="space-y-5">

    @csrf

    @if ($method === 'PUT')

        @method('PUT')

    @endif

    @if ($errors->any())

        <x-ui.alert type="danger"
                    :title="__('Please review the form')">

            {{ __('Correct the highlighted fields before saving.') }}

        </x-ui.alert>

    @endif

    <div class="grid items-start
                grid-cols-1 gap-5
                xl:grid-cols-3">

        {{-- Details --}}
        <div class="min-w-0 xl:col-span-2">

            @include('dashboard.projects.sections.details')

        </div>

        {{-- Organization and Media --}}
        <div class="min-w-0">

            @include('dashboard.projects.sections.media')

        </div>

    </div>

    {{-- Form Actions --}}
    <div class="flex flex-wrap items-center
                justify-end gap-3
                rounded-sm border
                border-[var(--dash-border)]
                bg-[var(--dash-panel)] p-4">

        <a href="{{ route('dashboard.projects.index') }}"
           class="rounded-sm border
                  border-[var(--dash-border)]
                  px-5 py-2.5 text-sm
                  font-medium text-[var(--dash-muted)]
                  hover:bg-[var(--dash-hover)]">

            {{ __('Cancel') }}

        </a>

        <x-ui.button
            type="submit"
            icon="save">

            {{ __('Save Project') }}

        </x-ui.button>

    </div>

</form>
