
<x-ui.card
    title="Form Components"
    description="Preview and test reusable form components."
>

    @if (session('preview_success'))

        <x-ui.alert type="success" class="mb-6">
            Form validation passed successfully.
        </x-ui.alert>

    @endif

    <form method="POST"
          action="{{ route('components.preview.validate') }}"
          novalidate
          class="space-y-6">

        @csrf

        <div class="grid gap-6 md:grid-cols-2">

            <x-forms.input
                name="preview_title"
                label="Project Title"
                placeholder="Enter project title"
                :required="true"
            />

            <x-forms.input
                name="email"
                label="Email Address"
                type="email"
                icon="mail"
                placeholder="example@email.com"
            />

            <x-forms.select
                name="category"
                label="Category"
                :options="[
                    'web' => 'Web Development',
                    'security' => 'Cybersecurity',
                    'mobile' => 'Mobile Applications',
                ]"
            />

            <x-forms.input
                name="completion_date"
                label="Completion Date"
                type="date"
            />

            <div class="md:col-span-2">

                <x-forms.textarea
                    name="description"
                    label="Project Description"
                    :rows="4"
                    placeholder="Describe your project..."
                />

            </div>

        </div>

        <x-forms.checkbox
            name="featured"
            label="Featured Project"
        />

        <x-ui.button type="submit">
            Test Validation
        </x-ui.button>

    </form>

</x-ui.card>
