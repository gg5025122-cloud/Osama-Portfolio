<div class="grid grid-cols-2 gap-4 sm:gap-5">

    <x-portfolio.stat-card
        :label="__('Projects')"
        :value="$projects->count()"
        icon="folder-kanban"
    />

    <x-portfolio.stat-card
        :label="__('Skills')"
        :value="$skills->count()"
        icon="code-xml"
    />

    <x-portfolio.stat-card
        :label="__('Experiences')"
        :value="$experiences->count()"
        icon="briefcase-business"
    />

    <x-portfolio.stat-card
        :label="__('Certificates')"
        :value="$certificates->count()"
        icon="award"
    />

</div>
