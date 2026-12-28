<section class="dashboard-panel p-6">

    <div class="mb-6">

        <h2 class="text-lg font-semibold text-[var(--dash-text)]">

            {{ __('Footer Settings') }}

        </h2>

        <p class="mt-1 text-sm text-[var(--dash-muted)]">

            {{ __('Customize your website footer content.') }}

        </p>

    </div>

    <x-dashboard.career-field
        name="footer_text"
        :label="__('Footer Text')"
        :value="$settings->get('footer_text', 'All rights reserved.')"
    />

</section>
