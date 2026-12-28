export function initModal() {

    document.addEventListener('click', (event) => {

        if (
            event.defaultPrevented ||
            !(event.target instanceof Element)
        ) {
            return;
        }

        const trigger = event.target.closest(
            '[data-dialog-open]'
        );

        if (!trigger) {
            return;
        }

        const dialog = document.getElementById(
            trigger.dataset.dialogOpen
        );

        if (!(dialog instanceof HTMLDialogElement)) {
            return;
        }

        event.preventDefault();

        if (!dialog.open) {

            dialog.showModal();

        }

    });

}
