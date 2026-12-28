<div>

    <h3 class="font-display mb-8 text-2xl font-bold tracking-tight text-[var(--portfolio-text)]">
        {{ __('Send a message') }}
    </h3>

    {{-- Success Message --}}
    @if (session('contact_success'))

        <div role="status"
             class="mb-8 flex items-center gap-3 border border-[var(--accent-border)]
                    bg-[var(--accent-soft)] p-4 text-sm font-medium text-[var(--accent)]">

            <i data-lucide="circle-check" class="h-5 w-5 shrink-0" aria-hidden="true"></i>

            {{ __(session('contact_success')) }}

        </div>

    @endif

    <form method="POST"
          action="{{ route('portfolio.contact.store') }}"
          class="space-y-7">

        @csrf

        <div class="grid gap-7 sm:grid-cols-2">

            <x-portfolio.contact-field
                name="name"
                :label="__('Full Name')"
                :placeholder="__('Enter your full name')"
                :required="true"
            />

            <x-portfolio.contact-field
                name="email"
                :label="__('Email address')"
                type="email"
                :placeholder="__('Enter your email address')"
                :required="true"
            />

        </div>

        <div class="grid gap-7 sm:grid-cols-2">

            <x-portfolio.contact-field
                name="phone"
                :label="__('Phone number (optional)')"
                type="tel"
                :placeholder="__('Enter your phone number')"
                :maxlength="30"
            />

            <x-portfolio.contact-field
                name="subject"
                :label="__('Subject')"
                :placeholder="__('What is your message about?')"
                :required="true"
            />

        </div>

        <x-portfolio.contact-field
            name="message"
            :label="__('Message')"
            type="textarea"
            :placeholder="__('Write your message...')"
            :maxlength="5000"
            :required="true"
        />

        <div class="pt-2">
            <button type="submit"
                    class="btn-vermilion inline-flex w-full cursor-pointer items-center
                           justify-center gap-3 px-8 py-4 text-sm font-bold uppercase tracking-wider
                           sm:w-auto">

                <span>{{ __('Send Message') }}</span>

                <i data-lucide="arrow-right"
                   class="h-4 w-4 rtl:rotate-180"
                   aria-hidden="true"></i>

            </button>
        </div>

    </form>

</div>
