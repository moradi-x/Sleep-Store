
document.addEventListener('DOMContentLoaded', () => {
    const announcement = document.querySelector('#homeAnnouncement');

    if (!announcement) return;

    const closeButton = announcement.querySelector(
        '[data-announcement-close]'
    );

    if (!closeButton) return;

    closeButton.addEventListener('click', () => {
        announcement.classList.add('is-hidden');
    });
});
