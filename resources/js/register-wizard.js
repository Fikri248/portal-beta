// Keep every input mounted so navigation preserves values and selected files.
const initializeRegisterWizard = () => {
    const form = document.querySelector('[data-register-wizard]');
    if (!form) return;

    const panels = [...form.querySelectorAll('[data-wizard-panel]')];
    const steps = [...form.querySelectorAll('[data-wizard-step]')];
    const previous = form.querySelector('[data-wizard-prev]');
    const next = form.querySelector('[data-wizard-next]');
    const final = form.querySelector('[data-wizard-final]');
    const progress = form.querySelector('[data-wizard-progress]');
    const errors = JSON.parse(form.querySelector('[data-wizard-errors]').textContent);
    let current = 0;

    const show = (index, focus = false) => {
        current = Math.max(0, Math.min(index, panels.length - 1));
        panels.forEach((panel, position) => { panel.hidden = position !== current; });
        steps.forEach((step, position) => {
            if (position === current) step.setAttribute('aria-current', 'step');
            else step.removeAttribute('aria-current');
            step.classList.toggle('bg-bnn-50', position === current);
            step.classList.toggle('text-bnn-700', position === current);
        });
        previous.hidden = current === 0;
        next.hidden = current === panels.length - 1;
        final.hidden = current !== panels.length - 1;
        progress.textContent = `Tahap ${current + 1} dari ${panels.length} — ${steps[current].textContent.trim().replace(/^\d+\.\s*/, '')}`;
        if (focus) {
            const heading = panels[current].querySelector('h2');
            heading.tabIndex = -1;
            heading.focus({ preventScroll: true });
            form.querySelector('[data-wizard-nav]').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    };

    // Laravel validates drafts/final records differently. Reveal the stage that
    // contains the first server-side error, including nested narcotic fields.
    const errorPanel = panels.findIndex(panel => [...panel.querySelectorAll('[name]')].some(field => {
        const key = field.name.replace(/\[([^\]]+)\]/g, '.$1');
        return errors.some(error => error === key || key.startsWith(`${error}.`));
    }));
    form.querySelector('[data-wizard-nav]').hidden = false;
    show(errorPanel < 0 ? 0 : errorPanel);
    const notice = form.querySelector('[data-wizard-validation]');
    const fields = panel => [...panel.querySelectorAll('input[name], select[name], textarea[name]')].filter(field => !field.disabled && field.type !== 'hidden');
    const target = field => field.closest('[data-custom-select]')?.querySelector('[data-select-trigger]') ?? field;
    const message = (field, draft) => {
        const value = field.value.trim();
        const label = field.closest('[data-custom-select]')?.querySelector('label')?.textContent.replace('*', '').trim()
            ?? field.parentElement.querySelector('label')?.textContent.replace('*', '').trim() ?? 'Isian ini';
        const row = field.closest('.narcotic-row');
        const needsType = field.name.endsWith('[narcotic_type_id]') && [...row.querySelectorAll('input,select')].some(input => input.value.trim());
        if (field.validity.badInput) return `${label} harus berupa angka atau tanggal yang valid.`;
        if (!value) return ((!draft && field.required) || needsType || field.name === 'bnnk_id') ? `${label} wajib diisi.` : '';
        if (field.name === 'nik' && !/^[0-9]{16}$/.test(value)) return 'NIK harus terdiri dari tepat 16 digit angka.';
        if (field.name === 'no_handphone' && !/^\+?[0-9](?:[ -]?[0-9]){7,14}$/.test(value)) return 'No Handphone harus berisi 8–15 digit angka, boleh diawali + dan menggunakan spasi atau tanda hubung antarangka.';
        if (field.type === 'file') {
            const file = field.files[0];
            if (file && (!/\.(jpe?g|png)$/i.test(file.name) || !['image/jpeg', 'image/png'].includes(file.type))) return 'Foto klien harus berupa JPG, JPEG, atau PNG.';
            if (file?.size > 5120 * 1024) return 'Ukuran foto klien maksimal 5 MB.';
        }
        if (field.type === 'date' && field.max && value > field.max) return `${label} tidak boleh di masa depan.`;
        if (field.validity.rangeUnderflow) return `${label} minimal ${field.min}.`;
        if (field.validity.rangeOverflow) return `${label} maksimal ${field.max}.`;
        if (field.type === 'number' && field.step !== '0.001' && !Number.isInteger(Number(value))) return `${label} harus berupa bilangan bulat.`;
        if (field.validity.stepMismatch) return `${label} memiliki ketelitian angka yang tidak sesuai.`;
        const limit = field.maxLength > 0 ? field.maxLength : (field.type === 'text' && field.name !== 'nik' ? 255 : null);
        if (limit && value.length > limit) return `${label} maksimal ${limit} karakter.`;
        return '';
    };
    const displayError = (field, text) => {
        const id = `validation-${field.name.replace(/[^\w-]/g, '-')}`;
        let error = document.getElementById(id);
        if (!error) {
            error = document.createElement('p');
            error.id = id;
            error.dataset.clientError = '';
            error.className = 'mt-1.5 text-xs font-medium text-red-600';
            (field.closest('[data-custom-select]') ?? field.parentElement).append(error);
        }
        error.textContent = text;
        error.hidden = !text;
        field.dataset.validationTouched = 'true';
        target(field).setAttribute('aria-invalid', String(Boolean(text)));
        const described = new Set((target(field).getAttribute('aria-describedby') ?? '').split(/\s+/).filter(Boolean));
        described.add(id);
        target(field).setAttribute('aria-describedby', [...described].join(' '));
    };
    let draftValidation = false;
    const validate = (indexes, draft = false) => {
        draftValidation = draft;
        let first = null;
        let firstIndex = 0;
        let count = 0;
        indexes.forEach(index => fields(panels[index]).forEach(field => {
            const text = message(field, draft);
            displayError(field, text);
            if (text) { count++; if (!first) { first = field; firstIndex = index; } }
        }));
        notice.hidden = !first;
        notice.textContent = first ? `Periksa kembali ${count} isian yang ditandai sebelum melanjutkan.` : '';
        if (first) {
            show(firstIndex);
            target(first).focus();
            target(first).scrollIntoView({ block: 'center', behavior: 'smooth' });
        }
        return !first;
    };
    const advance = index => {
        if (index <= current || validate(Array.from({ length: index }, (_, i) => i))) show(index, true);
    };
    previous.addEventListener('click', () => show(current - 1, true));
    next.addEventListener('click', () => advance(current + 1));
    steps.forEach((step, index) => step.addEventListener('click', () => advance(index)));
    form.addEventListener('submit', event => {
        const draft = event.submitter?.value === 'draft';
        if (!validate(panels.map((_, index) => index), draft)) event.preventDefault();
    });
    const revalidate = event => {
        if (event.target.dataset.validationTouched) displayError(event.target, message(event.target, draftValidation));
        const row = event.target.closest('.narcotic-row');
        row?.querySelectorAll('[data-validation-touched]').forEach(field => displayError(field, message(field, draftValidation)));
    };
    form.addEventListener('input', revalidate);
    form.addEventListener('change', revalidate);

    // Enter in a text field must not accidentally submit a draft or finalize.
    form.addEventListener('keydown', event => {
        if (event.key === 'Enter' && event.target.matches('input:not([type="file"]):not([type="submit"]):not([type="button"])')) {
            event.preventDefault();
            if (current < panels.length - 1) advance(current + 1);
        }
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeRegisterWizard);
} else {
    initializeRegisterWizard();
}
