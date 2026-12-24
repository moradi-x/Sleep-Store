<section class="home-hero" data-hero-slider aria-label="پیشنهادهای ویژه هرمس">

    <div class="home-hero__slides">

        {{-- اسلاید اول --}}
        <article class="home-hero__slide is-active"
                 data-hero-slide
                 aria-hidden="false">

            <img
                class="home-hero__image"
                src="{{ asset('assets/images/home/banners/hero-main.jpg') }}"
                alt="پیشنهاد ویژه کالای خواب هرمس"
                fetchpriority="high"
            >

        </article>

        {{-- اسلاید دوم --}}
        <article class="home-hero__slide"
                 data-hero-slide
                 aria-hidden="true"
                 inert>

            <img
                class="home-hero__image"
                src="{{ asset('assets/images/home/banners/promo-1.jpg') }}"
                alt="پیشنهاد ویژه محصولات هرمس"
                loading="lazy"
            >

        </article>

        {{-- اسلاید سوم --}}
        <article class="home-hero__slide"
                 data-hero-slide
                 aria-hidden="true"
                 inert>

            <img
                class="home-hero__image"
                src="{{ asset('assets/images/home/banners/promo-2.jpg') }}"
                alt="مجموعه کالای خواب هرمس"
                loading="lazy"
            >

        </article>

    </div>

    {{-- کنترل‌های اسلایدر --}}
    <div class="home-hero__controls">

        <button type="button"
                class="home-hero__arrow home-hero__arrow--prev"
                data-hero-prev
                aria-label="اسلاید قبلی">
            →
        </button>

        <div class="home-hero__dots" data-hero-dots aria-label="انتخاب اسلاید">

            <button type="button"
                    class="home-hero__dot is-active"
                    data-hero-dot="0"
                    aria-label="اسلاید اول"
                    aria-current="true"></button>

            <button type="button"
                    class="home-hero__dot"
                    data-hero-dot="1"
                    aria-label="اسلاید دوم"></button>

            <button type="button"
                    class="home-hero__dot"
                    data-hero-dot="2"
                    aria-label="اسلاید سوم"></button>

        </div>

        <button type="button"
                class="home-hero__arrow home-hero__arrow--next"
                data-hero-next
                aria-label="اسلاید بعدی">
            ←
        </button>

    </div>

</section>