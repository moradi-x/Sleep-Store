
/* =========================================
   HERMES - NAVIGATION & MEGA MENU
========================================= */

console.log('Navigation JS Loaded');

const initNavigation = () => {

    const menu = document.querySelector('.home-navigation');

    console.log('Navigation initialized');
    console.log('Menu element:', menu);

    if (!menu) return;

    // جلوگیری از اجرای دوباره
    if (menu.dataset.navigationInitialized === 'true') return;

    menu.dataset.navigationInitialized = 'true';

    // عناصر منو
    const toggle = document.querySelector('[data-home-menu-toggle]');
    const closeButton = document.querySelector('[data-home-menu-close]');
    const overlay = document.querySelector('[data-home-menu-overlay]');

    // مگامنو
    const megaItem = menu.querySelector('.home-navigation__item--mega');
    const megaButton = megaItem?.querySelector('button.home-navigation__link');

    // =========================================
    // باز کردن منوی موبایل
    // =========================================

    const openMenu = () => {

        menu.classList.add('is-open');

        overlay?.classList.add('is-visible');

        document.body.classList.add('home-menu-open');

        toggle?.setAttribute('aria-expanded', 'true');
        toggle?.setAttribute('aria-label', 'بستن منو');

    };

    // =========================================
    // بستن منوی موبایل
    // =========================================

    const closeMenu = () => {

        menu.classList.remove('is-open');

        overlay?.classList.remove('is-visible');

        document.body.classList.remove('home-menu-open');

        toggle?.setAttribute('aria-expanded', 'false');
        toggle?.setAttribute('aria-label', 'باز کردن منو');

        // بستن مگامنو
        megaItem?.classList.remove('is-open');

        megaButton?.setAttribute('aria-expanded', 'false');

    };

    // =========================================
    // دکمه همبرگری
    // =========================================

    toggle?.addEventListener('click', (event) => {

        event.stopPropagation();

        if (menu.classList.contains('is-open')) {
            closeMenu();
        } else {
            openMenu();
        }

    });

    // =========================================
    // دکمه ضربدر
    // =========================================

    closeButton?.addEventListener('click', (event) => {

        event.stopPropagation();

        closeMenu();

    });

    // =========================================
    // کلیک روی پس زمینه منو
    // =========================================

    overlay?.addEventListener('click', () => {

        closeMenu();

    });

    // =========================================
    // مگامنو دسته بندی
    // =========================================

    if (megaButton && megaItem) {

        megaButton.addEventListener('click', (event) => {

            event.preventDefault();
            event.stopPropagation();

            const isOpen = megaItem.classList.toggle('is-open');

            megaButton.setAttribute(
                'aria-expanded',
                String(isOpen)
            );

            console.log(
                'Mega menu:',
                isOpen ? 'OPEN' : 'CLOSED'
            );

        });

    }

    // =========================================
    // بستن با کلیک بیرون از منو
    // =========================================

    document.addEventListener('click', (event) => {

        // اگر روی مگامنو کلیک نشده باشد، آن را ببند
        if (
            megaItem &&
            !megaItem.contains(event.target)
        ) {

            megaItem.classList.remove('is-open');

            megaButton?.setAttribute('aria-expanded', 'false');

        }

        // اگر منوی موبایل باز است و بیرون آن لمس شد
        if (
            menu.classList.contains('is-open') &&
            !menu.contains(event.target) &&
            !toggle?.contains(event.target)
        ) {

            closeMenu();

        }

    });

    // =========================================
    // بستن با کلید Escape
    // =========================================

    document.addEventListener('keydown', (event) => {

        if (event.key === 'Escape') {

            closeMenu();

        }

    });

    // =========================================
    // بستن منو هنگام تغییر به دسکتاپ
    // =========================================

    window.addEventListener('resize', () => {

        if (window.innerWidth > 991) {

            closeMenu();

        }

    });

};


// =========================================
// اجرای اولیه
// =========================================

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initNavigation,
        { once: true }
    );

} else {

    initNavigation();

}
