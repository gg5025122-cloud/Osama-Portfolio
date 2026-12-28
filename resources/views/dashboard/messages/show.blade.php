@extends('layouts.dashboard')

@section('title', __('Message Details'))
@section('page-title', __('Message Details'))
@section('page-subtitle', __('Read and manage incoming messages'))

@section('content')

    @php
        $variant = match ($message->status) {
            'new' => 'primary',
            'read' => 'info',
            'in_progress' => 'warning',
            'replied' => 'success',
            default => 'default',
        };
    @endphp

    <div class="space-y-5">

        <a href="{{ route('dashboard.messages.index') }}"
           class="inline-flex items-center gap-2 text-sm
                  font-medium text-[var(--dash-accent)]">

            <i data-lucide="arrow-left"
               class="h-4 w-4 rtl:rotate-180"
               aria-hidden="true"></i>

            {{ __('Back to Messages') }}

        </a>

        @if (session('success'))
            <x-ui.alert type="success">
                {{ __(session('success')) }}
            </x-ui.alert>
        @endif

        <div class="grid items-start gap-5 lg:grid-cols-3">

            {{-- Message Content --}}
            <article class="dashboard-panel min-w-0 p-6 lg:col-span-2">

                {{-- Message Heading --}}
                <div class="flex flex-wrap items-start
                            justify-between gap-4">

                    <h1 class="break-words text-xl font-bold
                               text-[var(--dash-text)]">

                        {{ $message->subject }}

                    </h1>

                    <x-ui.badge :variant="$variant">

                        {{ __($statuses[$message->status] ?? $message->status) }}

                    </x-ui.badge>

                </div>

                {{-- Sender --}}
                <div class="mt-6 flex items-center gap-4">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-sm
                                border border-[var(--dash-accent-border)]
                                bg-[var(--dash-accent-soft)]
                                font-bold text-[var(--dash-accent)]">

                        {{ Str::upper(Str::substr($message->name, 0, 1)) }}

                    </div>

                    <div class="min-w-0">

                        <p class="font-semibold text-[var(--dash-text)]">

                            {{ $message->name }}

                        </p>

                        <p class="break-all text-sm text-[var(--dash-muted)]">

                            {{ $message->email }}

                        </p>

                    </div>

                </div>

                {{-- Contact Details --}}
                <div class="mt-5 space-y-2 text-sm
                            text-[var(--dash-muted)]">

                    @if ($message->phone)

                        <p>{{ __('Phone') }}: <bdi>{{ $message->phone }}</bdi></p>

                    @endif

                    <p>

                        {{ __('Received') }}:
                        {{ $message->created_at->translatedFormat('M d, Y - h:i A') }}

                    </p>

                </div>

                <div class="my-6 border-t border-[var(--dash-border)]"></div>

                {{-- Message Body --}}
                <div class="whitespace-pre-wrap break-words
                            text-sm leading-relaxed
                            text-[var(--dash-text)]">{{ $message->message }}</div>

                {{-- Reply --}}
                @if (filter_var($message->email, FILTER_VALIDATE_EMAIL))

                    <a href="mailto:{{ str_replace(
                        '%40', '@', rawurlencode($message->email)
                    ) }}"
                       class="mt-8 inline-flex items-center gap-2
                              rounded-sm bg-[#d9411e]
                              px-5 py-3 text-sm font-semibold
                              text-white hover:bg-[#b83315]">

                        <i data-lucide="mail"
                           class="h-4 w-4"
                           aria-hidden="true"></i>

                        {{ __('Reply via Email') }}

                    </a>

                @endif

            </article>

            {{-- Status Management --}}
            <aside class="space-y-5">

                @include('dashboard.messages.sections.status-form')

                <x-ui.card :title="__('Delete Message')">

                    <p class="mb-4 text-sm text-[var(--dash-muted)]">

                        {{ __('Permanently remove this message.') }}

                    </p>

                    <form method="POST"
                          action="{{ route(
                              'dashboard.messages.destroy', $message
                          ) }}"
                          data-confirm="{{ __('Delete this message permanently?') }}" onsubmit="return confirm(this.dataset.confirm)">

                        @csrf
                        @method('DELETE')

                        <x-ui.button
                            type="submit"
                            variant="danger"
                            icon="trash-2"
                            class="w-full"
                        >

                            {{ __('Delete Message') }}

                        </x-ui.button>

                    </form>

                </x-ui.card>

            </aside>

        </div>

    </div>

@endsection
