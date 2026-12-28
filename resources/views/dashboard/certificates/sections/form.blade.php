<form action="{{ $action }}"
      method="POST"
      class="space-y-6 rounded-sm
             border border-[var(--dash-border)] bg-[var(--dash-panel)] p-6">

    @csrf

    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <x-dashboard.career-field
        name="title"
        :label="__('Certificate Title')"
        :value="$certificate->title"
        :required="true"
    />

    <x-dashboard.career-field
        name="issuer"
        :label="__('Issuing Organization')"
        :value="$certificate->issuer"
        :required="true"
    />

    <x-dashboard.career-field
        name="issue_date"
        :label="__('Issue Date')"
        type="date"
        :value="$certificate->issue_date?->format('Y-m-d')"
        :required="true"
    />

    <x-dashboard.career-field
        name="credential_id"
        :label="__('Credential ID')"
        :value="$certificate->credential_id"
    />

    <x-dashboard.career-field
        name="credential_url"
        :label="__('Credential URL')"
        type="url"
        :value="$certificate->credential_url"
    />

    <div class="flex items-center justify-end gap-4">

        <a href="{{ route('dashboard.certificates.index') }}"
           class="text-sm font-medium text-slate-600">

            {{ __('Cancel') }}

        </a>

        <button type="submit"
                class="rounded-sm bg-[#d9411e]
                       px-6 py-3 text-sm font-semibold
                       text-white hover:bg-[#b83315]">

            {{ __('Save Certificate') }}

        </button>

    </div>

</form>
