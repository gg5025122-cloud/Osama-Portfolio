export function initProjectFilters() {

    const filters = document.getElementById(
        'project-filters'
    );

    const grid = document.getElementById(
        'projects-grid'
    );

    const emptyState = document.getElementById(
        'projects-empty-state'
    );

    const status = document.getElementById(
        'project-filter-status'
    );

    if (!filters || !grid) {
        return;
    }

    const buttons = filters.querySelectorAll(
        '[data-project-filter]'
    );

    const cards = grid.querySelectorAll(
        '[data-project-card]'
    );

    function filterProjects(category) {

        let visibleCount = 0;

        cards.forEach((card) => {

            const matches =
                category === 'all' ||
                card.dataset.category === category;

            card.hidden = !matches;

            if (matches) {
                visibleCount++;
            }

        });

        buttons.forEach((button) => {

            const active =
                button.dataset.projectFilter === category;

            button.setAttribute(
                'aria-pressed',
                String(active)
            );

        });

        if (emptyState) {

            emptyState.hidden =
                visibleCount !== 0;

        }

        if (status) {

            const template =
                status.dataset.statusTemplate ||
                'Showing :count of :total projects';

            status.textContent = template
                .replace(':count', String(visibleCount))
                .replace(':total', String(cards.length));

        }

    }

    buttons.forEach((button) => {

        button.addEventListener('click', () => {

            filterProjects(
                button.dataset.projectFilter
            );

        });

    });

    filters.hidden = false;

    filterProjects('all');

}
