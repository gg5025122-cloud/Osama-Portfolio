<x-ui.table :headers="[
    __('Sender'),
    __('Subject'),
    __('Status'),
    __('Received'),
    __('Actions'),
]">

    @forelse ($messages as $message)

        @php
            $variant = match ($message->status) {
                'new' => 'primary',
                'read' => 'info',
                'in_progress' => 'warning',
                'replied' => 'success',
                'archived' => 'default',
                default => 'default',
            };
        @endphp

        <tr>

            {{-- Sender --}}
            <td class="min-w-56 px-5 py-4">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-sm
                                border border-[var(--dash-accent-border)]
                                bg-[var(--dash-accent-soft)]
                                font-bold text-[var(--dash-accent)]">

                        {{ Str::upper(Str::substr($message->name, 0, 1)) }}

                    </div>

                    <div>

                        <p class="font-semibold text-[var(--dash-text)]">

                            {{ $message->name }}

                        </p>

                        <p class="mt-1 break-all text-xs
                                  text-[var(--dash-muted)]">

                            {{ $message->email }}

                        </p>

                    </div>

                </div>

            </td>

            {{-- Subject and Preview --}}
            <td class="min-w-56 px-5 py-4">

                <a href="{{ route('dashboard.messages.show', $message) }}"
                   class="font-semibold text-[var(--dash-text)]
                          hover:text-[var(--dash-accent)]">

                    {{ Str::limit($message->subject, 60) }}

                </a>

                <p class="mt-1 max-w-xs truncate text-xs
                          text-[var(--dash-muted)]">

                    {{ Str::limit($message->message, 80) }}

                </p>

            </td>

            {{-- Status --}}
            <td class="whitespace-nowrap px-5 py-4">

                <x-ui.badge :variant="$variant">

                    {{ __($statuses[$message->status] ?? $message->status) }}

                </x-ui.badge>

            </td>

            {{-- Received Date --}}
            <td class="whitespace-nowrap px-5 py-4">

                <p class="text-sm text-[var(--dash-text)]">

                    {{ $message->created_at->diffForHumans() }}

                </p>

                <p class="mt-1 text-xs text-[var(--dash-muted)]">

                    {{ $message->created_at->translatedFormat('M d, Y') }}

                </p>

            </td>

            {{-- Actions --}}
            <td class="px-5 py-4">

                <div class="flex items-center gap-2">

                    <a href="{{ route(
                        'dashboard.messages.show', $message
                    ) }}"
                       title="{{ __('View Message') }}"
                       aria-label="{{ __('View message from :name', ['name' => $message->name]) }}"
                       class="rounded-sm border
                              border-[var(--dash-border)] p-2
                              text-[var(--dash-info)]
                              hover:bg-blue-500/10">

                        <i data-lucide="eye"
                           class="h-4 w-4"
                           aria-hidden="true"></i>

                    </a>

                    <form method="POST"
                          action="{{ route(
                              'dashboard.messages.destroy', $message
                          ) }}"
                          data-confirm="{{ __('Delete this message?') }}" onsubmit="return confirm(this.dataset.confirm)">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                title="{{ __('Delete Message') }}"
                                aria-label="{{ __('Delete message from :name', ['name' => $message->name]) }}"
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

            <td colspan="5" class="px-6 py-16 text-center">

                <div class="mx-auto mb-4 flex h-16 w-16
                            items-center justify-center rounded-sm
                            border border-[var(--dash-accent-border)] bg-[var(--dash-accent-soft)] text-[var(--dash-accent)]">

                    <i data-lucide="mail"
                       class="h-8 w-8"
                       aria-hidden="true"></i>

                </div>

                <h3 class="font-semibold text-[var(--dash-text)]">
                    {{ __('No messages found') }}
                </h3>

                @if ($status)

                    <a href="{{ route('dashboard.messages.index') }}"
                       class="mt-3 inline-block text-sm
                              text-[var(--dash-accent)]">

                        {{ __('View all messages') }}

                    </a>

                @else

                    <p class="mt-2 text-sm text-[var(--dash-muted)]">

                        {{ __('New portfolio messages will appear here.') }}

                    </p>

                @endif

            </td>

        </tr>

    @endforelse

</x-ui.table>
