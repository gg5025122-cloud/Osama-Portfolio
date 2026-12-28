
@props([
    'id',
    'title',
])

<dialog data-ui="modal"
    id="{{ $id }}"
    aria-labelledby="{{ $id }}-title"
    {{ $attributes->class([
        'm-auto w-[calc(100%-2rem)] max-w-lg',
        'rounded-2xl border border-slate-200 bg-white',
        'p-0 text-slate-900 shadow-xl backdrop:bg-slate-950/60',
    ]) }}
>

    <header class="border-b border-slate-100 px-6 py-5">

        <h2 id="{{ $id }}-title"
            class="text-lg font-semibold">

            {{ $title }}

        </h2>

    </header>

    <div class="p-6 text-sm text-slate-600">

        {{ $slot }}

    </div>

    <footer class="flex justify-end gap-3
                   border-t border-slate-100 px-6 py-4">

        <form method="dialog">

            <x-ui.button type="submit" variant="outline">
                {{ __('Close') }}
            </x-ui.button>

        </form>

        @isset($actions)
            {{ $actions }}
        @endisset

    </footer>

</dialog>
