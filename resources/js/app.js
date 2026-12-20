import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    if (!('closedBy' in HTMLDialogElement.prototype)) {
        const isOutsideDialog = (event, dialog) => {
            const rect = dialog.getBoundingClientRect();

            return (
                event.clientX < rect.left ||
                event.clientX > rect.right ||
                event.clientY < rect.top ||
                event.clientY > rect.bottom
            );
        };

        for (const dialog of document.querySelectorAll('dialog[closedby="any"]')) {
            let pressedOutside = false;

            dialog.addEventListener('pointerdown', (event) => {
                pressedOutside = isOutsideDialog(event, dialog);
            });

            dialog.addEventListener('pointerup', (event) => {
                if (pressedOutside && isOutsideDialog(event, dialog)) {
                    dialog.close();
                }
            });
        }
    }
});
