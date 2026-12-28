export function initDashboard() {
    initSidebar();
    initUserMenu();
}

function initSidebar() {
    const toggle = document.getElementById('sidebar-toggle');
    const dialog = document.getElementById(
        'dashboard-sidebar-dialog'
    );

    if (!toggle || !dialog) {
        return;
    }

    const closeButton = dialog.querySelector(
        '[data-sidebar-close]'
    );

    const desktop = window.matchMedia('(min-width: 64rem)');

    function openSidebar() {
        if (desktop.matches || dialog.open) {
            return;
        }

        dialog.showModal();

        toggle.setAttribute('aria-expanded', 'true');
    }

    function closeSidebar() {
        if (dialog.open) {
            dialog.close();
        }
    }

    toggle.addEventListener('click', openSidebar);

    closeButton?.addEventListener('click', closeSidebar);

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            closeSidebar();
        }
    });

    dialog.addEventListener('close', () => {
        toggle.setAttribute('aria-expanded', 'false');

        if (!desktop.matches) {
            toggle.focus();
        }
    });

    desktop.addEventListener('change', (event) => {
        if (event.matches) {
            closeSidebar();
        }
    });
}

function initUserMenu() {
    const toggle = document.getElementById(
        'user-menu-toggle'
    );

    const menu = document.getElementById(
        'user-dropdown'
    );

    if (!toggle || !menu) {
        return;
    }

    function closeMenu() {
        menu.classList.add('hidden');
        toggle.setAttribute('aria-expanded', 'false');
    }

    toggle.addEventListener('click', () => {
        const isHidden = menu.classList.toggle('hidden');

        toggle.setAttribute(
            'aria-expanded',
            String(!isHidden)
        );
    });

    document.addEventListener('click', (event) => {
        if (
            !toggle.contains(event.target) &&
            !menu.contains(event.target)
        ) {
            closeMenu();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (
            event.key === 'Escape' &&
            !menu.classList.contains('hidden')
        ) {
            closeMenu();
            toggle.focus();
        }
    });
}
