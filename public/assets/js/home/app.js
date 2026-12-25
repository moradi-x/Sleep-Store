
import './components/home/announcement.js';
import './components/home/header.js';
import './components/home/navigation.js';
import './components/home/hero.js';
import './components/home/product-section.js';
import './components/home/special-offer.js';



document.addEventListener('DOMContentLoaded', () => {
    console.log('Sleep Store Home Initialized');
});

const initScrollHeader = () => {
    let lastScrollY = window.scrollY;
    let showTimer = null;

    const topBars = [
        document.querySelector('.home-announcement'),
        document.querySelector('.home-header'),
        document.querySelector('.home-navigation')
    ].filter(Boolean);

    window.addEventListener('scroll', () => {
        const currentScrollY = window.scrollY;

        clearTimeout(showTimer);

        if (currentScrollY > lastScrollY && currentScrollY > 150) {
            topBars.forEach(bar => bar.classList.add('is-scroll-hidden'));
            console.log('اسکرول پایین:', topBars.map(bar => ({
    element: bar.className,
    hidden: bar.classList.contains('is-scroll-hidden')
})));
        } else if (currentScrollY < lastScrollY) {
            showTimer = setTimeout(() => {
                topBars.forEach(bar => bar.classList.remove('is-scroll-hidden'));
            }, 1000);
        }

        lastScrollY = currentScrollY;
    }, { passive: true });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initScrollHeader, { once: true });
} else {
    initScrollHeader();
}

