<form method="POST"
      action="{{ route('language.update') }}"
      class="flex shrink-0 items-center gap-2">

    @csrf

    <input type="hidden"
           name="return_to"
           value="{{ request()->getRequestUri() }}">

    <select name="locale"
            aria-label="{{ __('Language') }}"
            title="{{ __('Language') }}"
            onchange="this.form.requestSubmit()"
            class="app-language-select">

        <option value="en"
                lang="en"
                @selected(app()->getLocale() === 'en')>

            English

        </option>

        <option value="ar"
                lang="ar"
                @selected(app()->getLocale() === 'ar')>

            العربية

        </option>

    </select>

    <noscript>

        <button type="submit"
                class="app-language-select">

            {{ __('Apply') }}

        </button>

    </noscript>

</form>
