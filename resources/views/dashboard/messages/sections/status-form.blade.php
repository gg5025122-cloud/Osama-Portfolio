<x-ui.card
    :title="__('Message Status')"
    :description="__('Update the current message status.')"
>

    <form method="POST"
          action="{{ route('dashboard.messages.update', $message) }}"
          class="space-y-4">

        @csrf
        @method('PATCH')

        <x-forms.select
            name="status"
            id="message_status"
            :label="__('Status')"
            :options="array_map(fn ($label) => __($label), $statuses)"
            :value="$message->status"
            required
        />

        <x-ui.button
            type="submit"
            icon="save"
            class="w-full"
        >

            {{ __('Update Status') }}

        </x-ui.button>

    </form>

</x-ui.card>
