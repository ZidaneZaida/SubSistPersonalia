/*
 * Perilaku UI minimal yang tidak butuh kerangka JS:
 * 1. Dialog konfirmasi <dialog> native (Esc & focus trap dari browser).
 * 2. Penampakan PII sementara selama N detik (UU PDP) sebelum tersamar kembali.
 * 3. Simulator matriks kompensasi (Pendidikan x Masa Kerja & Tingkatan Jabatan).
 * 4. Pemicu cetak dokumen A4 browser.
 */
const formatRupiah = (amount) => new Intl.NumberFormat('id-ID').format(Math.max(0, Number(amount) || 0));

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

document.querySelectorAll('[data-compensation-simulator]').forEach((simulator) => {
    let golonganMatrix = [];
    let jabatanMatrix = [];

    try {
        golonganMatrix = JSON.parse(simulator.dataset.golonganMatrix || '[]');
        jabatanMatrix = JSON.parse(simulator.dataset.jabatanMatrix || '[]');
    } catch {
        return;
    }

    const pendidikanInput = simulator.querySelector('[data-sim-pendidikan]');
    const masaKerjaInput = simulator.querySelector('[data-sim-masa-kerja]');
    const jabatanInput = simulator.querySelector('[data-sim-jabatan]');

    const outGolongan = simulator.querySelector('[data-sim-out="golongan"]');
    const outGajiBln = simulator.querySelector('[data-sim-out="gaji_pokok_bln"]');
    const outGaji3Bln = simulator.querySelector('[data-sim-out="gaji_pokok_3bln"]');
    const outTingkatan = simulator.querySelector('[data-sim-out="tingkatan"]');
    const outNoSk = simulator.querySelector('[data-sim-out="no_sk"]');
    const outTunjanganBln = simulator.querySelector('[data-sim-out="tunjangan_bln"]');
    const outTunjangan3Bln = simulator.querySelector('[data-sim-out="tunjangan_3bln"]');
    const outTotal3Bln = simulator.querySelector('[data-sim-out="total_3bln"]');

    const recalculate = () => {
        const pendidikan = pendidikanInput?.value || 'SMA/SMK';
        const tahun = Math.max(0, Number.parseInt(masaKerjaInput?.value || '0', 10) || 0);
        const jabatanNama = jabatanInput?.value || '';

        const tier = golonganMatrix.find((item) => {
            if (item.pendidikan !== pendidikan) {
                return false;
            }
            const aboveMin = tahun >= Number(item.min_tahun);
            const belowMax = item.max_tahun === null || tahun <= Number(item.max_tahun);
            return aboveMin && belowMax;
        }) || golonganMatrix[0];

        const refJabatan = jabatanMatrix.find((item) => item.jabatan === jabatanNama) || jabatanMatrix[0];

        if (!tier || !refJabatan) {
            return;
        }

        const gaji3Bln = Number(tier.gaji_pokok_3bln || tier.gaji_pokok * 3);
        const tunjangan3Bln = Number(refJabatan.tunjangan_3bln || refJabatan.tunjangan_bln * 3);
        const total3Bln = gaji3Bln + tunjangan3Bln;

        if (outGolongan) outGolongan.textContent = `${tier.kode} (${tier.rentang_masa_kerja})`;
        if (outGajiBln) outGajiBln.textContent = `Rp${formatRupiah(tier.gaji_pokok)}`;
        if (outGaji3Bln) outGaji3Bln.textContent = `Rp${formatRupiah(gaji3Bln)}`;
        if (outTingkatan) outTingkatan.textContent = refJabatan.tingkatan;
        if (outNoSk) outNoSk.textContent = refJabatan.no_sk;
        if (outTunjanganBln) outTunjanganBln.textContent = `Rp${formatRupiah(refJabatan.tunjangan_bln)}`;
        if (outTunjangan3Bln) outTunjangan3Bln.textContent = `Rp${formatRupiah(tunjangan3Bln)}`;
        if (outTotal3Bln) outTotal3Bln.textContent = `Rp${formatRupiah(total3Bln)}`;
    };

    [pendidikanInput, masaKerjaInput, jabatanInput].forEach((input) => {
        input?.addEventListener('input', recalculate);
        input?.addEventListener('change', recalculate);
    });

    recalculate();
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
