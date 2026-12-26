
document.addEventListener('DOMContentLoaded', function () {
    const menus = document.querySelectorAll('.home-account-menu');

    function closeMenu(menu) {
        menu.classList.remove('is-open');

        const toggle = menu.querySelector('.home-account-menu__toggle');

        if (toggle) {
            toggle.setAttribute('aria-expanded', 'false');
        }
    }

    menus.forEach(function (menu) {
        const toggle = menu.querySelector('.home-account-menu__toggle');
        const dropdown = menu.querySelector('.home-account-menu__dropdown');

        if (!toggle || !dropdown) return;

        toggle.addEventListener('click', function (event) {
            event.stopPropagation();

            const isOpen = menu.classList.contains('is-open');

            menus.forEach(closeMenu);

            if (!isOpen) {
                menu.classList.add('is-open');
                toggle.setAttribute('aria-expanded', 'true');
            }
        });

        dropdown.addEventListener('click', function (event) {
            event.stopPropagation();
        });
    });

    document.addEventListener('click', function () {
        menus.forEach(closeMenu);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            menus.forEach(closeMenu);
        }
    });
});
