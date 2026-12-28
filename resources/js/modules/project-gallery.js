export function initProjectGallery() {
    const dialog = document.getElementById(
        'project-gallery-dialog'
    );

    const preview = document.getElementById(
        'gallery-preview-image'
    );

    if (!dialog || !preview) {
        return;
    }

    const links = document.querySelectorAll(
        '[data-gallery-image]'
    );

    const closeButton = dialog.querySelector(
        '[data-gallery-close]'
    );

    links.forEach((link) => {
        link.addEventListener('click', (event) => {
            if (
                event.ctrlKey ||
                event.metaKey ||
                event.shiftKey ||
                event.altKey
            ) {
                return;
            }

            event.preventDefault();

            const image = link.querySelector('img');

            preview.src = link.href;
            preview.alt = image?.alt ?? '';

            if (!dialog.open) {
                dialog.showModal();
            }
        });
    });

    closeButton?.addEventListener('click', () => {
        dialog.close();
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    dialog.addEventListener('close', () => {
        preview.removeAttribute('src');
        preview.alt = '';
    });
}
