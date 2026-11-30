/*
 * Perilaku UI minimal yang tidak butuh kerangka JS.
 * Dialog konfirmasi memakai <dialog> native: Esc & focus trap gratis dari browser.
 */
document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-dialog-open]');

    if (opener) {
        document.getElementById(opener.dataset.dialogOpen)?.showModal();
        return;
    }

    const closer = event.target.closest('[data-dialog-close]');

    if (closer) {
        closer.closest('dialog')?.close();
    }
});

