
<x-ui.card title="Portfolio Project Cards">

    <div class="grid gap-6 md:grid-cols-2">

        <x-portfolio.project-card
            title="Portfolio Platform"
            category="Web Development"
            description="Personal portfolio and project management platform."
            :technologies="['Laravel', 'Tailwind CSS', 'MySQL']"
        />

        <x-portfolio.project-card
            title="Security Dashboard"
            category="Cybersecurity"
            description="Security monitoring and incident management system."
            :technologies="['PHP', 'Laravel', 'JavaScript']"
        />

    </div>

</x-ui.card>
