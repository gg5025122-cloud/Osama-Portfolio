<dialog id="dashboard-sidebar-dialog"
        aria-label="{{ __('Dashboard navigation') }}"
        class="fixed inset-y-0 start-0 end-auto
               m-0 h-dvh max-h-none w-[min(20rem,85vw)]
               max-w-none bg-[var(--dash-sidebar)] p-0
               text-[var(--dash-text)] shadow-2xl
               backdrop:bg-slate-950/70 backdrop:backdrop-blur-xs lg:hidden">

    @include('partials.dashboard.sidebar', [
        'mobile' => true,
    ])

</dialog>
