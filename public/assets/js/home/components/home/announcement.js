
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

document.addEventListener('DOMContentLoaded', () => {
    const slider = document.querySelector('#homeAnnouncement.home-banner-slider');

    if (!slider) return;

    const slides = Array.from(
        slider.querySelectorAll('.home-banner-slider__slide')
    );

    if (slides.length <= 1) return;

    let currentIndex = 0;

    setInterval(() => {
        slides[currentIndex].classList.remove('active');

        currentIndex = (currentIndex + 1) % slides.length;

        slides[currentIndex].classList.add('active');
    }, 3000);
});