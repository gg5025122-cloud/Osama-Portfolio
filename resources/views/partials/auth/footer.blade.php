
<footer class="px-6 py-6 text-center">

    <div class="mx-auto max-w-md">

        <a href="{{ url('/') }}"
           class="inline-flex items-center gap-2
                  text-sm font-medium text-slate-500
                  transition-colors hover:text-indigo-600">

            <i data-lucide="arrow-left"
               class="h-4 w-4 rtl:rotate-180"
               aria-hidden="true"></i>

            <span>{{ __('Back to portfolio') }}</span>

        </a>

        <p class="mt-4 text-xs text-slate-400">

            &copy; {{ date('Y') }} {{ __('Osama Mohammed Naji Sharyan') }}.
            {{ __('All rights reserved.') }}

        </p>

    </div>

</footer>
