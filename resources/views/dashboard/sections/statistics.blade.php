<section aria-label="{{ __('Portfolio statistics') }}">

    {{-- Vercel / Stripe Style Continuous Hairline KPI Strip --}}
    <div class="grid grid-cols-2 divide-x divide-y divide-[var(--dash-border)]
                border border-[var(--dash-border)] bg-[var(--dash-panel)]
                lg:grid-cols-3 2xl:grid-cols-6 rtl:divide-x-reverse">

        <x-dashboard.stat-card
            :label="__('Total Projects')"
            :value="$stats['projects']"
            icon="folder-kanban"
            color="green"
            :description="__('Projects in your portfolio')"
            :href="route('dashboard.projects.index')"
            class="border-0"
        />

        <x-dashboard.stat-card
            :label="__('Skills')"
            :value="$stats['skills']"
            icon="code-xml"
            color="indigo"
            :description="__('Professional skills')"
            :href="route('dashboard.skills.index')"
            class="border-0"
        />

        <x-dashboard.stat-card
            :label="__('New Messages')"
            :value="$stats['messages']"
            icon="mail"
            color="rose"
            :description="__('Unread contact messages')"
            :href="route('dashboard.messages.index')"
            class="border-0"
        />

        <x-dashboard.stat-card
            :label="__('Experiences')"
            :value="$stats['experiences']"
            icon="briefcase-business"
            color="violet"
            :description="__('Professional experience')"
            :href="route('dashboard.experiences.index')"
            class="border-0"
        />

        <x-dashboard.stat-card
            :label="__('Education')"
            :value="$stats['educations']"
            icon="graduation-cap"
            color="blue"
            :description="__('Academic qualifications')"
            :href="route('dashboard.educations.index')"
            class="border-0"
        />

        <x-dashboard.stat-card
            :label="__('Certificates')"
            :value="$stats['certificates']"
            icon="award"
            color="amber"
            :description="__('Professional certificates')"
            :href="route('dashboard.certificates.index')"
            class="border-0"
        />

    </div>

</section>
