(() => {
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
