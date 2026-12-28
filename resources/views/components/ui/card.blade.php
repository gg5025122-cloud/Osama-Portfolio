@props([
    'title' => null,
    'description' => null,
])

<section data-ui="card" {{ $attributes->class([
    'overflow-hidden border border-slate-200 bg-white',
]) }}>

    @if ($title || $description)
        <header class="border-b border-slate-100 px-6 py-4">
            @if ($title)
                <h2 class="font-display text-sm font-bold uppercase tracking-wider text-slate-900">
                    {{ $title }}
                </h2>
            @endif
            @if ($description)
                <p class="mt-1 text-xs text-slate-500">
                    {{ $description }}
                </p>
            @endif
        </header>
    @endif

    <div class="p-6">
        {{ $slot }}
    </div>

    @isset($footer)
        <footer class="border-t border-slate-100 px-6 py-4">
            {{ $footer }}
        </footer>
    @endisset

</section>
