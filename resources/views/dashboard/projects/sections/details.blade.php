<x-ui.card
    :title="__('Project Details')"
    :description="__('Basic information about your project.')">

    <div class="space-y-6">

        {{-- Basic Information --}}
        <div class="grid gap-5 md:grid-cols-2">

            <x-forms.input
                name="title"
                :label="__('Project Title')"
                :value="$project->title"
                :placeholder="__('Enter project title')"
                :required="true"
            />

            <x-forms.input
                name="slug"
                :label="__('Slug')"
                :value="$project->slug"
                placeholder="project-slug"
            />

        </div>

        {{-- External Links --}}
        <div class="grid gap-5 md:grid-cols-2">

            <x-forms.input
                name="demo_url"
                :label="__('Demo URL')"
                type="url"
                icon="globe"
                :value="$project->demo_url"
                placeholder="https://example.com"
            />

            <x-forms.input
                name="repo_url"
                :label="__('Repository URL')"
                type="url"
                icon="code-xml"
                :value="$project->repo_url"
                placeholder="https://github.com/..."
            />

        </div>

        <div class="border-t
                    border-[var(--dash-border)]"></div>

        {{-- Description --}}
        <x-forms.textarea
            name="summary"
            :label="__('Project Summary')"
            :value="$project->summary"
            :rows="3"
            :placeholder="__('Write a short project summary...')"
            :required="true"
        />

        <x-forms.textarea
            name="description"
            :label="__('Project Description')"
            :value="$project->description"
            :rows="6"
            :placeholder="__('Describe the project in detail...')"
            :required="true"
        />

        {{-- Completion Date --}}
        <div class="md:max-w-sm">

            <x-forms.input
                name="completed_at"
                :label="__('Completion Date')"
                type="date"
                :value="$project->completed_at?->format('Y-m-d') ?? ''"
            />

        </div>

    </div>

</x-ui.card>
