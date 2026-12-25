const initHeroSlider = () => {

    const slider = document.querySelector('[data-hero-slider]');

    if (!slider) return;

    const slides = Array.from(
        slider.querySelectorAll('[data-hero-slide]')
    );

    const dots = Array.from(
        slider.querySelectorAll('[data-hero-dot]')
    );

    const prevButton = slider.querySelector('[data-hero-prev]');
    const nextButton = slider.querySelector('[data-hero-next]');

    if (slides.length <= 1) return;

    let currentIndex = 0;
    let sliderInterval = null;
    let touchStartX = 0;
    let touchEndX = 0;

    const intervalTime = 3000;
    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    // نمایش اسلاید انتخاب شده
    const showSlide = (index) => {

        currentIndex = (index + slides.length) % slides.length;

        slides.forEach((slide, i) => {

            const isActive = i === currentIndex;

            slide.classList.toggle('is-active', isActive);
            slide.setAttribute('aria-hidden', String(!isActive));

            if (isActive) {
                slide.removeAttribute('inert');
            } else {
                slide.setAttribute('inert', '');
            }

        });

        dots.forEach((dot, i) => {

            const isActive = i === currentIndex;

            dot.classList.toggle('is-active', isActive);

            if (isActive) {
                dot.setAttribute('aria-current', 'true');
            } else {
                dot.removeAttribute('aria-current');
            }

        });

    };

    // اسلاید بعدی
    const nextSlide = () => {
        showSlide(currentIndex + 1);
    };

    // اسلاید قبلی
    const prevSlide = () => {
        showSlide(currentIndex - 1);
    };

    // توقف حرکت خودکار
    const stopAutoplay = () => {

        if (sliderInterval) {
            clearInterval(sliderInterval);
            sliderInterval = null;
        }

    };

 // شروع حرکت خودکار
const startAutoplay = () => {

    stopAutoplay();

    if (document.hidden || slides.length <= 1) {
        return;
    }

    sliderInterval = setInterval(
        nextSlide,
        intervalTime
    );

};

    // دکمه قبلی
    prevButton?.addEventListener('click', () => {

        prevSlide();
        startAutoplay();

    });

    // دکمه بعدی
    nextButton?.addEventListener('click', () => {

        nextSlide();
        startAutoplay();

    });

    // کلیک روی نشانگرها
    dots.forEach((dot, index) => {

        dot.addEventListener('click', () => {

            showSlide(index);
            startAutoplay();

        });

    });

    // توقف هنگام رفتن موس روی اسلایدر
    slider.addEventListener('mouseenter', stopAutoplay);

    slider.addEventListener('mouseleave', startAutoplay);

    // توقف هنگام فوکوس کیبورد
    slider.addEventListener('focusin', stopAutoplay);

    slider.addEventListener('focusout', (event) => {

        if (!slider.contains(event.relatedTarget)) {
            startAutoplay();
        }

    });

    // پشتیبانی از لمس موبایل
    slider.addEventListener('touchstart', (event) => {

        touchStartX = event.changedTouches[0].screenX;

        stopAutoplay();

    }, { passive: true });

    slider.addEventListener('touchend', (event) => {

        touchEndX = event.changedTouches[0].screenX;

        const difference = touchStartX - touchEndX;
        const minimumSwipe = 50;

        if (Math.abs(difference) > minimumSwipe) {

            if (difference > 0) {
                nextSlide();
            } else {
                prevSlide();
            }

        }

        startAutoplay();

    }, { passive: true });

    // توقف هنگام مخفی شدن تب مرورگر
    document.addEventListener('visibilitychange', () => {

        if (document.hidden) {
            stopAutoplay();
        } else {
            startAutoplay();
        }

    });

    // رعایت تنظیمات کاهش حرکت
    reducedMotion.addEventListener?.('change', startAutoplay);

    // مقداردهی اولیه
    showSlide(0);
    startAutoplay();

};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initHeroSlider, { once: true });
} else {
    initHeroSlider();
}
