
/* =========================================
   منوی اصلی سایت هرمس
========================================= */

const initNavigation = () => {

    const menu = document.querySelector('#homeNavigationMenu');
    const toggle = document.querySelector('[data-home-menu-toggle]');
    const closeButton = document.querySelector('[data-home-menu-close]');
    const overlay = document.querySelector('[data-home-menu-overlay]');

    if (!menu) return;

    const megaItem = menu.querySelector('.home-navigation__item--mega');
    const megaButton = megaItem?.querySelector('button.home-navigation__link');

    /* =====================================
       باز کردن منوی موبایل
    ===================================== */

    const openMenu = () => {

        menu.classList.add('is-open');

        overlay?.classList.add('is-visible');

        document.body.classList.add('home-menu-open');

        toggle?.setAttribute('aria-expanded', 'true');
        toggle?.setAttribute('aria-label', 'بستن منو');

    };


    /* =====================================
       بستن منوی موبایل
    ===================================== */

    const closeMenu = () => {

        menu.classList.remove('is-open');

        overlay?.classList.remove('is-visible');

        document.body.classList.remove('home-menu-open');

        toggle?.setAttribute('aria-expanded', 'false');
        toggle?.setAttribute('aria-label', 'باز کردن منو');

        /* بستن مگامنو */

        megaItem?.classList.remove('is-open');

        megaButton?.setAttribute('aria-expanded', 'false');

    };


    /* =====================================
       کلیک روی دکمه همبرگری
    ===================================== */

    toggle?.addEventListener('click', (event) => {

        event.preventDefault();

        if (menu.classList.contains('is-open')) {
            closeMenu();
        } else {
            openMenu();
        }

    });


    /* =====================================
       کلیک روی دکمه بستن
    ===================================== */

    closeButton?.addEventListener('click', (event) => {

        event.preventDefault();

        closeMenu();

    });


    /* =====================================
       کلیک روی فضای تاریک
    ===================================== */

    overlay?.addEventListener('click', () => {

        closeMenu();

    });


    /* =====================================
       باز و بسته کردن مگامنو
    ===================================== */

    if (megaButton && megaItem) {

        megaButton.addEventListener('click', (event) => {

            event.preventDefault();
            event.stopPropagation();

            const isOpen = megaItem.classList.toggle('is-open');

            megaButton.setAttribute(
                'aria-expanded',
                String(isOpen)
            );

        });

    }


    /* =====================================
       بستن منو با کلیک روی لینک‌ها
    ===================================== */

    const navigationLinks = menu.querySelectorAll(
        '.home-navigation__item > a.home-navigation__link'
    );

    navigationLinks.forEach((link) => {

        link.addEventListener('click', () => {

            if (window.innerWidth <= 991) {
                closeMenu();
            }

        });

    });


    /* =====================================
       بستن با کلید Escape
    ===================================== */

    document.addEventListener('keydown', (event) => {

        if (event.key === 'Escape') {
            closeMenu();
        }

    });


    /* =====================================
       بستن منو هنگام تغییر اندازه صفحه
    ===================================== */

    window.addEventListener('resize', () => {

        if (window.innerWidth > 991) {
            closeMenu();
        }

    });

};


/* =========================================
   اجرای اسکریپت بعد از بارگذاری صفحه
========================================= */

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initNavigation,
        { once: true }
    );

} else {

    initNavigation();

}
