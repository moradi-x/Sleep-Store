
document.addEventListener('DOMContentLoaded', function () {

    // Profile Dropdown
    const profileToggle = document.getElementById('profileToggle');
    const profileMenu = document.getElementById('profileMenu');

    if (profileToggle && profileMenu) {
        profileToggle.addEventListener('click', function (event) {
            event.stopPropagation();

            const isOpen =
                profileToggle.getAttribute('aria-expanded') === 'true';

            profileToggle.setAttribute('aria-expanded', String(!isOpen));
            profileMenu.hidden = isOpen;
        });

        document.addEventListener('click', function (event) {
            if (
                !profileToggle.contains(event.target) &&
                !profileMenu.contains(event.target)
            ) {
                profileToggle.setAttribute('aria-expanded', 'false');
                profileMenu.hidden = true;
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                profileToggle.setAttribute('aria-expanded', 'false');
                profileMenu.hidden = true;
            }
        });
    }

});
