<section class="dashboard-panel p-6">

    <div class="mb-6">

        <h2 class="text-lg font-semibold text-[var(--dash-text)]">

            {{ __('General Settings') }}

        </h2>

        <p class="mt-1 text-sm text-[var(--dash-muted)]">

            {{ __('Manage the basic information of your website.') }}

        </p>

    </div>

    <div class="space-y-5">

        <x-dashboard.career-field
            name="site_title"
            :label="__('Site Title')"
            :value="$settings->get('site_title', 'Osama Mohammed Naji Sharyan | Portfolio')"
            :required="true"
        />

        <x-dashboard.career-field
            name="site_description"
            :label="__('Site Description')"
            type="textarea"
            :value="$settings->get('site_description')"
        />

    </div>

</section>
