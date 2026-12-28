<section>

    {{-- Mobile Brand --}}
    <div class="mb-8 flex items-center gap-2.5 lg:hidden">
        <span class="h-3 w-3 bg-[#d9411e]" aria-hidden="true"></span>
        <span class="font-display text-lg font-bold tracking-wider">
            {{ app()->getLocale() === 'ar' ? 'أسامة شريان' : 'OSAMA SHARYAN' }}
        </span>
    </div>

    {{-- Form Heading --}}
    <div class="mb-8 border-b border-[var(--auth-border)] pb-6">

        <p class="editorial-index mb-2 text-[var(--auth-accent)]">
            01 // {{ __('Sign In') }}
        </p>

        <h1 class="font-display text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
            {{ __('Welcome back') }}
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            {{ __('Sign in to manage your portfolio.') }}
        </p>

    </div>

    {{-- Login Form --}}
    <form method="POST"
          action="{{ route('login.store') }}"
          class="space-y-5">

        @csrf

        <x-forms.input
            name="email"
            :label="__('Email Address')"
            type="email"
            icon="mail"
            :placeholder="__('Enter your email')"
            autocomplete="username"
            :required="true"
            autofocus
        />

        <x-forms.input
            name="password"
            :label="__('Password')"
            type="password"
            icon="lock-keyhole"
            :placeholder="__('Enter your password')"
            autocomplete="current-password"
            :required="true"
        />

        <x-forms.checkbox
            name="remember"
            :label="__('Remember me')"
        />

        <x-ui.button
            type="submit"
            icon="arrow-right"
            size="lg"
            class="w-full rtl:[&>svg]:rotate-180">

            {{ __('Sign In') }}

        </x-ui.button>

    </form>

</section>
