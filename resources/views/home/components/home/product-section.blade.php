<section class="home-bestsellers" id="bestsellers" aria-labelledby="bestsellers-title">

    <div class="home-bestsellers__container">

        <div class="home-bestsellers__box">

            {{-- Header --}}
            <div class="home-bestsellers__header">

                <div class="home-bestsellers__title">
                    <span class="home-bestsellers__symbol">✦</span>

                    <div>


                        <h2 id="bestsellers-title">
                            پرفروش‌ترین محصولات
                        </h2>
                    </div>
                </div>

                <a href="{{ url('/bestsellers') }}" class="home-bestsellers__view-all">
                    مشاهده همه 
                </a>

            </div>

            {{-- Products Slider --}}
            <div class="home-bestsellers__slider" data-products-slider>

                <div class="home-bestsellers__track" data-bestsellers-track>

                    {{-- Product 1 --}}
                    <article class="home-product-card">
                        <a href="#" class="home-product-card__image">
                            <span class="home-product-card__badge">
                                پرفروش
                            </span>

                            <img src="{{ asset('assets/images/home/bestsellers/product-1.jpg') }}"
                                alt="سرویس روتختی مدل آرامش" loading="lazy">
                        </a>

                        <div class="home-product-card__info">
                            <span class="home-product-card__category">
                                روتختی
                            </span>

                            <h3>
                                <a href="#">سرویس روتختی مدل آرامش</a>
                            </h3>

                            <div class="home-product-card__pricing">
                                @if ($hasDiscount ?? true)
                                    <div class="home-product-card__discount-row">
                                        <span class="home-product-card__discount">۲۰٪</span>
                                        <del>۳,۰۶۰,۰۰۰</del>
                                    </div>
                                @else
                                    <div class="home-product-card__discount-row home-product-card__discount-row--empty">
                                        <span> </span>
                                    </div>
                                @endif

                                <div class="home-product-card__price">
                                    <strong>۱,۳۵۰,۰۰۰</strong>
                                    <span>تومان</span>
                                </div>
                            </div>
                        </div>
                    </article>

                    {{-- Product 2 --}}
                    <article class="home-product-card">
                        <a href="#" class="home-product-card__image">
                            <span class="home-product-card__badge">
                                پرفروش
                            </span>

                            <img src="{{ asset('assets/images/home/bestsellers/product-2.jpg') }}"
                                alt="سرویس ملحفه مدل کلاسیک" loading="lazy">
                        </a>

                        <div class="home-product-card__info">
                            <span class="home-product-card__category">
                                ملحفه
                            </span>

                            <h3>
                                <a href="#">سرویس ملحفه مدل کلاسیک</a>
                            </h3>

                            <div class="home-product-card__pricing">

                                <div class="home-product-card__discount-row home-product-card__discount-row--empty">
                                    <span>۰٪</span>
                                    <del>۰</del>
                                </div>

                                <div class="home-product-card__price">
                                    <strong>۱,۳۵۰,۰۰۰</strong>
                                    <span>تومان</span>
                                </div>

                            </div>
                        </div>
                    </article>

                    {{-- Product 3 --}}
                    <article class="home-product-card">
                        <a href="#" class="home-product-card__image">
                            <span class="home-product-card__badge">
                                پرفروش
                            </span>

                            <img src="{{ asset('assets/images/home/bestsellers/product-3.jpg') }}"
                                alt="بالش طبی مدل خواب راحت" loading="lazy">
                        </a>

                        <div class="home-product-card__info">
                            <span class="home-product-card__category">
                                بالش
                            </span>

                            <h3>
                                <a href="#">بالش طبی مدل خواب راحت</a>
                            </h3>

                            <div class="home-product-card__pricing">

                                <div class="home-product-card__discount-row home-product-card__discount-row--empty">
                                    <span>۰٪</span>
                                    <del>۰</del>
                                </div>

                                <div class="home-product-card__price">
                                    <strong>۱,۳۵۰,۰۰۰</strong>
                                    <span>تومان</span>
                                </div>

                            </div>
                        </div>
                    </article>

                    {{-- Product 4 --}}
                    <article class="home-product-card">
                        <a href="#" class="home-product-card__image">
                            <span class="home-product-card__badge">
                                پرفروش
                            </span>

                            <img src="{{ asset('assets/images/home/bestsellers/product-4.jpg') }}" alt="پتو مدل لطافت"
                                loading="lazy">
                        </a>

                        <div class="home-product-card__info">
                            <span class="home-product-card__category">
                                پتو
                            </span>

                            <h3>
                                <a href="#">پتو مدل لطافت</a>
                            </h3>

                            <div class="home-product-card__pricing">

                                <div class="home-product-card__discount-row home-product-card__discount-row--empty">
                                    <span>۰٪</span>
                                    <del>۰</del>
                                </div>

                                <div class="home-product-card__price">
                                    <strong>۱,۳۵۰,۰۰۰</strong>
                                    <span>تومان</span>
                                </div>

                            </div>
                        </div>
                    </article>

                    {{-- مشاهده همه محصولات --}}
<a href="{{ url('/bestsellers') }}" class="home-product-card home-product-card--view-all">

    <div class="home-product-card--view-all__content">
        <span class="home-product-card--view-all__icon">←</span>

        <strong>مشاهده همه محصولات</strong>

        <small>دیدن تمام محصولات هرمس</small>
    </div>

</a>

                </div>



            </div>
        </div>
    </div>
</section>
