
<div class="space-y-6">

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <x-dashboard.stat-card
            label="Projects"
            :value="12"
            icon="folder-kanban"
            color="indigo"
        />

        <x-dashboard.stat-card
            label="Skills"
            :value="16"
            icon="code-xml"
            color="green"
        />

        <x-dashboard.stat-card
            label="Categories"
            :value="5"
            icon="layers"
            color="amber"
        />

        <x-dashboard.stat-card
            label="Technologies"
            :value="8"
            icon="cpu"
            color="violet"
        />

    </div>

    <x-ui.card title="Alerts">

        <div class="space-y-3">

            <x-ui.alert type="success">
                Project saved successfully.
            </x-ui.alert>

            <x-ui.alert type="danger">
                Unable to save project.
            </x-ui.alert>

            <x-ui.alert type="warning">
                Please complete the required fields.
            </x-ui.alert>

            <x-ui.alert type="info">
                Your portfolio has been updated.
            </x-ui.alert>

        </div>

    </x-ui.card>

    <x-ui.card title="Badges">

        <div class="flex flex-wrap gap-3">

            <x-ui.badge variant="success">
                Published
            </x-ui.badge>

            <x-ui.badge variant="warning">
                Draft
            </x-ui.badge>

            <x-ui.badge variant="info">
                In Progress
            </x-ui.badge>

            <x-ui.badge variant="danger">
                Inactive
            </x-ui.badge>

        </div>

    </x-ui.card>

    <x-ui.card title="Project Table">

        <x-ui.table
            caption="Sample projects"
            :headers="['Project', 'Category', 'Status']"
        >

            <tr class="hover:bg-slate-50">

                <td class="px-5 py-4">
                    Portfolio Platform
                </td>

                <td class="px-5 py-4">
                    Web Development
                </td>

                <td class="px-5 py-4">

                    <x-ui.badge variant="success">
                        Published
                    </x-ui.badge>

                </td>

            </tr>

            <tr class="hover:bg-slate-50">

                <td class="px-5 py-4">
                    Security Dashboard
                </td>

                <td class="px-5 py-4">
                    Cybersecurity
                </td>

                <td class="px-5 py-4">

                    <x-ui.badge variant="warning">
                        Draft
                    </x-ui.badge>

                </td>

            </tr>

        </x-ui.table>

    </x-ui.card>

    <x-ui.card title="Modal Component">

        <x-ui.button data-dialog-open="preview-modal">
            Open Modal
        </x-ui.button>

        <x-ui.modal
            id="preview-modal"
            title="Project Information"
        >

            This is a preview of the reusable modal component.

        </x-ui.modal>

    </x-ui.card>

</div>
