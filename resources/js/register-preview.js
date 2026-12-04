// Build the review from current controls, never from previously saved values.
export const initializeRegisterPreview = (form, validate) => {
    const dialog = document.querySelector('[data-final-preview]');
    let pendingSubmitter = null;
    let previewDraft = false;
    const content = dialog?.querySelector('[data-final-preview-content]');
    const confirm = dialog?.querySelector('[data-final-preview-confirm]');
    let approved = false;
    let submitting = false;
    let photoUrl = null;

    const element = (tag, text, className) => {
        const node = document.createElement(tag);
        if (text !== undefined) node.textContent = text;
        if (className) node.className = className;
        return node;
    };
    const addValue = (list, label, value) => {
        const item = element('div');
        item.append(element('dt', label, 'text-xs font-semibold text-slate-500'));
        item.append(element('dd', value || (previewDraft ? 'Belum diisi' : 'Belum diisi'), 'mt-1 whitespace-pre-wrap break-words text-sm text-slate-800'));
        list.append(item);
    };
    const releasePhoto = () => {
        if (photoUrl) URL.revokeObjectURL(photoUrl);
        photoUrl = null;
    };
    const render = () => {
        releasePhoto();
        content.replaceChildren();
        form.querySelectorAll('[data-wizard-panel] section').forEach((section, index) => {
            const card = element('section', undefined, 'rounded-xl border border-slate-200 p-4');
            card.append(element('h3', section.querySelector('h2').textContent, 'mb-4 font-semibold text-slate-900'));
            const list = element('dl', undefined, 'grid grid-cols-1 gap-4 sm:grid-cols-2');
            if (index === 0) {
                if (!form.elements.bnnk_id) addValue(list, 'BNNK Pemilik Data', form.dataset.ownerName);
                addValue(list, 'NO/BLN', `${form.querySelector('[data-preview-number]').textContent.trim()} (ditetapkan saat penyimpanan)`);
            }
            section.querySelectorAll('input[name],select[name],textarea[name]').forEach(field => {
                if (field.disabled || field.type === 'hidden') return;
                if (field.closest('.narcotic-row') && ![...field.closest('.narcotic-row').querySelectorAll('input,select')].some(input => input.value.trim())) return;
                const label = (field.closest('[data-custom-select]')?.querySelector('label') ?? field.parentElement.querySelector('label'))?.textContent.replace('*', '').trim() ?? field.name;
                let value = field.value.trim();
                if (field.tagName === 'SELECT') value = value ? field.selectedOptions[0]?.textContent.trim() : '';
                if (field.type === 'date' && value) {
                    const [year, month, day] = value.split('-').map(Number);
                    value = new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }).format(new Date(year, month - 1, day));
                }
                if (field.type === 'file') {
                    const file = field.files[0];
                    const existing = form.querySelector('[data-existing-photo]');
                    addValue(list, label, file?.name ?? (existing ? 'Foto tersimpan saat ini' : 'Tidak ada foto'));
                    if (file || existing) {
                        if (file) photoUrl = URL.createObjectURL(file);
                        const image = element('img', undefined, 'max-h-56 max-w-full rounded-lg object-contain');
                        image.src = file ? photoUrl : existing.src;
                        image.alt = 'Preview foto klien';
                        list.lastElementChild.append(image);
                    }
                    return;
                }
                addValue(list, label, value);
            });
            if (section.querySelector('.narcotic-row') && !list.children.length) addValue(list, 'Barang bukti', 'Tidak ada entri narkotika.');
            card.append(list);
            content.append(card);
        });
    };

    form.addEventListener('submit', event => {
        if (submitting) { event.preventDefault(); return; }
        const draft = event.submitter?.value === 'draft';
        if (!validate(draft)) { event.preventDefault(); approved = false; return; }
        if (approved && event.submitter === pendingSubmitter) {
            approved = false;
            submitting = true;
            confirm.disabled = true;
            confirm.textContent = 'Menyimpan…';
            return;
        }
        event.preventDefault();
        if (!dialog || typeof dialog.showModal !== 'function') return;
        pendingSubmitter = event.submitter;
        previewDraft = draft;
        dialog.querySelector('#final-preview-title').textContent = draft ? 'Preview Draft Register TAT' : 'Preview Register TAT';
        dialog.querySelector('#final-preview-description').textContent = draft
            ? 'Periksa seluruh data sebelum disimpan sebagai Draft. Isian boleh belum lengkap. Data belum disimpan sampai Anda mengonfirmasi penyimpanan.'
            : 'Periksa seluruh data sebelum disimpan dengan status Final. Data belum disimpan sampai Anda mengonfirmasi finalisasi.';
        confirm.textContent = draft ? 'Ya, Simpan Draft' : 'Ya, Simpan & Finalisasi';
        render();
        dialog.showModal();
        dialog.scrollTop = 0;
        dialog.querySelector('#final-preview-title').focus();
    });
    dialog?.querySelector('[data-final-preview-edit]').addEventListener('click', () => dialog.close());
    dialog?.addEventListener('close', () => { approved = false; pendingSubmitter = null; releasePhoto(); });
    confirm?.addEventListener('click', () => {
        if (!dialog.open || !pendingSubmitter || submitting) return;
        approved = true;
        form.requestSubmit(pendingSubmitter);
        if (!submitting) dialog.close();
    });
};
