
document.addEventListener('DOMContentLoaded', () => {
    const menu = document.querySelector('.home-navigation');
    const toggle = document.querySelector('[data-home-menu-toggle]');
    const closeButton = document.querySelector('[data-home-menu-close]');
    const overlay = document.querySelector('[data-home-menu-overlay]');

    if (!menu || !toggle || !overlay) return;

    const openMenu = () => {
        menu.classList.add('is-open');
        overlay.classList.add('is-visible');
        document.body.classList.add('home-menu-open');
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'بستن منو');
    };

    const closeMenu = () => {
        menu.classList.remove('is-open');
        overlay.classList.remove('is-visible');
        document.body.classList.remove('home-menu-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'باز کردن منو');
    };

    toggle.addEventListener('click', () => {
        menu.classList.contains('is-open') ? closeMenu() : openMenu();
    });

    closeButton?.addEventListener('click', closeMenu);
    overlay.addEventListener('click', closeMenu);

    menu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeMenu();
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 991) closeMenu();
    });
});
