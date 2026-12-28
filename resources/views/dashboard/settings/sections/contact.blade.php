<section class="dashboard-panel p-6">

    <div class="mb-6">

        <h2 class="text-lg font-semibold text-[var(--dash-text)]">

            {{ __('Contact Settings') }}

        </h2>

        <p class="mt-1 text-sm text-[var(--dash-muted)]">

            {{ __('Manage your public contact information.') }}

        </p>

    </div>

    <x-dashboard.career-field
        name="contact_email"
        :label="__('Contact Email')"
        type="email"
        :value="$settings->get('contact_email')"
    />

</section>
