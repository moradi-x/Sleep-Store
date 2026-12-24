<section class="home-bestsellers" id="discounts" aria-labelledby="discounts-title">

    <div class="home-bestsellers__container">

        <div class="home-bestsellers__box">

            {{-- Header --}}
            <div class="home-bestsellers__header">

                <div class="home-bestsellers__title">
                 
<span class="home-bestsellers__symbol discounts-symbol">
    <i class="bi bi-tag-fill"></i>
    <span class="discounts-symbol__percent">٪</span>
</span>


                    <div>
                        <h2 id="discounts-title">
                            بیشترین تخفیف‌ها
                        </h2>
                    </div>
                </div>

                <a href="{{ url('/discounts') }}" class="home-bestsellers__view-all">
                    مشاهده همه
                </a>

            </div>

            {{-- Products Slider --}}
            <div class="home-bestsellers__slider" data-products-slider>

                <div class="home-bestsellers__track" data-products-track>

                    @php
                        $discountProducts = [
                            [
                                'image' => 'product-1.jpg',
                                'category' => 'روتختی',
                                'name' => 'سرویس روتختی دونفره مدل هتلی',
                                'old_price' => '۳,۵۰۰,۰۰۰',
                                'price' => '۲,۴۵۰,۰۰۰',
                                'discount' => '۳۰٪',
                            ],
                            [
                                'image' => 'product-2.jpg',
                                'category' => 'حوله',
                                'name' => 'ست حوله نرم و لطیف',
                                'old_price' => '۱,۲۰۰,۰۰۰',
                                'price' => '۹۰۰,۰۰۰',
                                'discount' => '۲۵٪',
                            ],
                            [
                                'image' => 'product-3.jpg',
                                'category' => 'بالش',
                                'name' => 'بالش طبی و راحتی',
                                'old_price' => '۱,۸۰۰,۰۰۰',
                                'price' => '۱,۲۶۰,۰۰۰',
                                'discount' => '۳۰٪',
                            ],
                            [
                                'image' => 'product-4.jpg',
                                'category' => 'ملحفه',
                                'name' => 'ملحفه کش‌دار دونفره',
                                'old_price' => '۸۰۰,۰۰۰',
                                'price' => '۶۰۰,۰۰۰',
                                'discount' => '۲۵٪',
                            ],
                        ];
                    @endphp

                    @foreach ($discountProducts as $product)

                        <article class="home-product-card">

                            <a href="#" class="home-product-card__image">

                                <span class="home-product-card__badge">
                                    {{ $product['discount'] }} تخفیف
                                </span>

                                <img
                                    src="{{ asset('assets/images/home/discounts/' . $product['image']) }}"
                                    alt="{{ $product['name'] }}"
                                    loading="lazy">

                            </a>

                            <div class="home-product-card__info">

                                <span class="home-product-card__category">
                                    {{ $product['category'] }}
                                </span>

                                <h3>
                                    <a href="#">
                                        {{ $product['name'] }}
                                    </a>
                                </h3>

                                <div class="home-product-card__pricing">

                                    <div class="home-product-card__discount-row">

                                        <span class="home-product-card__discount">
                                            {{ $product['discount'] }}
                                        </span>

                                        <del>
                                            {{ $product['old_price'] }}
                                        </del>

                                    </div>

                                    <div class="home-product-card__price">

                                        <strong>
                                            {{ $product['price'] }}
                                        </strong>

                                        <span>تومان</span>

                                    </div>

                                </div>

                            </div>

                        </article>

                    @endforeach

                    {{-- مشاهده همه محصولات تخفیف‌دار --}}
                    <a href="{{ url('/discounts') }}" class="home-product-card home-product-card--view-all">

                        <div class="home-product-card--view-all__content">

                            <span class="home-product-card--view-all__icon">
                                ←
                            </span>

                            <strong>
                                مشاهده همه تخفیف‌ها
                            </strong>

                            <small>
                                تمام محصولات تخفیف‌دار هرمس
                            </small>

                        </div>

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>
