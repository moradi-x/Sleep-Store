
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const closeButton = document.getElementById('sidebarClose');
    const openButton = document.getElementById('sidebarToggle');

    if (!sidebar) return;

    const submenuButtons = sidebar.querySelectorAll('[data-submenu-toggle]');

    // All submenus start closed
    submenuButtons.forEach((button) => {
        const group = button.closest('.sidebar-group');

        group?.classList.remove('open');
        button.setAttribute('aria-expanded', 'false');
    });

    // Open mobile sidebar
    function openSidebar() {
        sidebar.classList.add('mobile-open');
        overlay?.classList.add('show');
        document.body.classList.add('sidebar-open');
        openButton?.setAttribute('aria-expanded', 'true');
    }

    // Close mobile sidebar
    function closeSidebar() {
        sidebar.classList.remove('mobile-open');
        overlay?.classList.remove('show');
        document.body.classList.remove('sidebar-open');
        openButton?.setAttribute('aria-expanded', 'false');
    }

    openButton?.addEventListener('click', (event) => {
        if (window.innerWidth <= 991) {
            event.preventDefault();
            event.stopPropagation();
            event.stopImmediatePropagation();
            openSidebar();
        }
    }, true);

    closeButton?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);

    // Submenu toggle
    submenuButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const group = button.closest('.sidebar-group');

            if (!group) return;

            const isOpen = group.classList.toggle('open');

            button.setAttribute('aria-expanded', String(isOpen));
        });
    });

    // Escape key
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });

    // Close after navigating on mobile
    sidebar.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 991) {
                closeSidebar();
            }
        });
    });

    // Reset mobile state on desktop
    window.addEventListener('resize', () => {
        if (window.innerWidth > 991) {
            closeSidebar();
        }
    });
});
