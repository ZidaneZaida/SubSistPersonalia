/*
 * Perilaku UI minimal yang tidak butuh kerangka JS:
 * 1. Dialog konfirmasi <dialog> native (Esc & focus trap dari browser).
 * 2. Penampakan PII sementara selama N detik (UU PDP) sebelum tersamar kembali.
 * 3. Pemicu cetak dokumen A4 browser & label status berkas yang dipilih.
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
        return;
    }

    const printTrigger = event.target.closest('[data-print-trigger]');
    if (printTrigger) {
        window.print();
        return;
    }

    const revealButton = event.target.closest('[data-sensitive-reveal]');
    if (revealButton) {
        const targetId = revealButton.getAttribute('aria-controls');
        const valueElement = targetId ? document.getElementById(targetId) : null;
        if (!valueElement) {
            return;
        }

        const fullValue = valueElement.dataset.sensitiveValue || '';
        const maskedValue = valueElement.dataset.sensitiveMasked || valueElement.textContent;
        const duration = Number(revealButton.dataset.duration || 30);

        if (revealButton._hideTimer) {
            clearInterval(revealButton._hideTimer);
        }

        valueElement.textContent = fullValue || maskedValue;
        let remaining = duration;
        revealButton.textContent = `Sembunyikan (${remaining} dtk)`;

        revealButton._hideTimer = setInterval(() => {
            remaining -= 1;
            if (remaining <= 0) {
                clearInterval(revealButton._hideTimer);
                revealButton._hideTimer = null;
                valueElement.textContent = maskedValue;
                revealButton.textContent = `Tampilkan (${duration} dtk)`;
                return;
            }
            revealButton.textContent = `Sembunyikan (${remaining} dtk)`;
        }, 1000);
    }
});

document.addEventListener('change', (event) => {
    const fileInput = event.target.closest('input[type="file"]');
    if (!fileInput) {
        return;
    }

    const status = fileInput.closest('[data-field], div')?.parentElement?.querySelector('[data-file-status]')
        || fileInput.parentElement?.parentElement?.querySelector('[data-file-status]');

    if (!status) {
        return;
    }

    const file = fileInput.files?.[0];
    if (!file) {
        status.textContent = 'Belum ada berkas dipilih';
        return;
    }

    const sizeKb = Math.max(1, Math.round(file.size / 1024));
    const sizeText = sizeKb >= 1024 ? `${(sizeKb / 1024).toFixed(2)} MB` : `${sizeKb} KB`;
    status.textContent = `Dipilih: ${file.name} (${sizeText})`;
});
