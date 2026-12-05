(() => {
    document.querySelector('[data-form-errors]')?.focus();
    // The marketer shell reuses the platform's shared Bootstrap confirmation
    // modal. Keep its note field and action label bound to the selected form.
    document.addEventListener('click', (event) => {
        const trigger = event.target instanceof Element
            ? event.target.closest('.new-dynamic-submit-model')
            : null;
        if (!trigger) return;

        const confirm = document.querySelector('#new-dynamic-ok-button');
        if (!confirm) return;
        confirm.textContent = trigger.dataset.confirmLabel || 'Yes';
        const form = document.getElementById(`${trigger.dataset.id}_form`);
        const note = document.querySelector('#get-text-note');
        if (form && note) {
            note.value = '';
            note.name = trigger.dataset.noteField || '';
            note.setAttribute('form', form.id);
        }
    }, true);

    document.querySelectorAll('form[data-prevent-repeat]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.submitting === 'true') { event.preventDefault(); return; }
            form.dataset.submitting = 'true';
            form.setAttribute('aria-busy', 'true');
            const button = event.submitter;
            if (button) {
                button.dataset.readyLabel = button.textContent;
                button.disabled = true;
                button.textContent = 'Saving…';
            }
        });
    });
    window.addEventListener('pageshow', () => {
        document.querySelectorAll('form[data-prevent-repeat]').forEach((form) => {
            delete form.dataset.submitting;
            form.removeAttribute('aria-busy');
            form.querySelectorAll('[data-ready-label]').forEach((button) => {
                button.disabled = false;
                button.textContent = button.dataset.readyLabel;
            });
        });
    });
    document.querySelectorAll('[data-copy-referral]').forEach((button) => {
        button.addEventListener('click', async () => {
            const box = button.closest('[data-referral-link]');
            const input = box.querySelector('input');
            const status = box.querySelector('[data-copy-status]');
            try {
                await navigator.clipboard.writeText(input.value);
                status.textContent = 'Referral link copied.';
            } catch (_) {
                input.focus(); input.select();
                status.textContent = 'Select and copy the highlighted link.';
            }
        });
    });
    const menu = document.querySelector('#workspace-menu');
    const toggle = document.querySelector('[data-workspace-menu]');
    const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    if (!menu || !toggle) return;
    const setCollapsed = (collapsed) => {
        document.body.classList.toggle('adf-sidebar-collapsed', collapsed);
        sidebarToggle?.setAttribute('aria-expanded', String(!collapsed));
        sidebarToggle?.setAttribute('aria-label', collapsed ? 'Expand sidebar' : 'Collapse sidebar');
    };
    try { setCollapsed(localStorage.getItem('adf-marketer-sidebar') === 'collapsed'); } catch (_) {}
    sidebarToggle?.addEventListener('click', () => {
        const collapsed = !document.body.classList.contains('adf-sidebar-collapsed');
        setCollapsed(collapsed);
        try { localStorage.setItem('adf-marketer-sidebar', collapsed ? 'collapsed' : 'expanded'); } catch (_) {}
    });
    const close = () => menu.close();
    toggle.addEventListener('click', () => {
        menu.showModal();
        toggle.setAttribute('aria-expanded', 'true');
    });
    menu.querySelector('[data-workspace-close]').addEventListener('click', close);
    menu.addEventListener('click', (event) => {
        if (event.target !== menu) return;
        const box = menu.getBoundingClientRect();
        if (event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom) close();
    });
    menu.addEventListener('close', () => {
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
    });
    const desktop = window.matchMedia('(min-width:992px)');
    desktop.addEventListener('change', () => { if (desktop.matches && menu.open) close(); });
})();
