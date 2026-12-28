
@extends('layouts.dashboard')

@section('title', 'Button Components')

@section('page-title', 'Button Components')

@section('content')

    <div class="space-y-8">

        <section class="rounded-xl bg-white p-6 shadow-sm">

            <h2 class="mb-4 text-lg font-semibold">
                Button Variants
            </h2>

            <div class="flex flex-wrap gap-3">

                <x-ui.button>Primary</x-ui.button>

                <x-ui.button variant="secondary">
                    Secondary
                </x-ui.button>

                <x-ui.button variant="success">
                    Success
                </x-ui.button>

                <x-ui.button variant="danger">
                    Danger
                </x-ui.button>

                <x-ui.button variant="outline">
                    Outline
                </x-ui.button>

            </div>

        </section>

        <section class="rounded-xl bg-white p-6 shadow-sm">

            <h2 class="mb-4 text-lg font-semibold">
                Button Sizes
            </h2>

            <div class="flex flex-wrap items-center gap-3">

                <x-ui.button size="sm">Small</x-ui.button>

                <x-ui.button size="md">Medium</x-ui.button>

                <x-ui.button size="lg">Large</x-ui.button>

            </div>

        </section>

        <section class="rounded-xl bg-white p-6 shadow-sm">

            <h2 class="mb-4 text-lg font-semibold">
                Button States
            </h2>

            <div class="flex flex-wrap gap-3">

                <x-ui.button icon="plus">
                    Add Project
                </x-ui.button>

                <x-ui.button variant="danger" icon="trash-2">
                    Delete
                </x-ui.button>

                <x-ui.button :disabled="true">
                   Disabled
                </x-ui.button>

                <x-ui.button class="w-full">
                    Full Width
                </x-ui.button>

            </div>

        </section>

    </div>

@endsection
