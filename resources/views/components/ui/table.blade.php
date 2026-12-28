
@props([
    'headers' => [],
    'caption' => null,
])

<div data-ui="table" {{ $attributes->class([
    'overflow-x-auto rounded-xl',
    'border border-slate-200 bg-white',
]) }}>

    <table class="w-full text-start text-sm">

        @if ($caption)
            <caption class="sr-only">
                {{ $caption }}
            </caption>
        @endif

        <thead class="border-b border-slate-200 bg-slate-50">

            <tr>

                @foreach ($headers as $header)

                    <th scope="col"
                        class="whitespace-nowrap px-5 py-4
                               text-start font-semibold text-slate-600">

                        {{ $header }}

                    </th>

                @endforeach

            </tr>

        </thead>

        <tbody class="divide-y divide-slate-100 text-slate-700">

            {{ $slot }}

        </tbody>

    </table>

</div>
