<section class="home-bestsellers" id="latest-products" aria-labelledby="latest-products-title">

    <div class="home-bestsellers__container">

        <div class="home-bestsellers__box">

            {{-- Header --}}
            <div class="home-bestsellers__header">

                <div class="home-bestsellers__title">
<span class="home-bestsellers__symbol latest-products-symbol">
    <i class="bi bi-stars"></i>
</span>

                    <div>
                        <h2 id="latest-products-title">
                            جدیدترین محصولات
                        </h2>
                    </div>
                </div>

                <a href="{{ url('/latest-products') }}" class="home-bestsellers__view-all">
                    مشاهده همه
                </a>

            </div>

            {{-- Products Slider --}}
            <div class="home-bestsellers__slider" data-products-slider>

                <div class="home-bestsellers__track" data-products-track>

                    @php
                        $latestProducts = [
                            [
                                'image' => 'product-1.jpg',
                                'category' => 'روتختی',
                                'name' => 'سرویس روتختی دونفره مدل جدید',
                                'price' => '۳,۲۰۰,۰۰۰',
                            ],
                            [
                                'image' => 'product-2.jpg',
                                'category' => 'حوله',
                                'name' => 'ست حوله لوکس و لطیف',
                                'price' => '۱,۴۰۰,۰۰۰',
                            ],
                            [
                                'image' => 'product-3.jpg',
                                'category' => 'بالش',
                                'name' => 'بالش طبی جدید هرمس',
                                'price' => '۱,۸۰۰,۰۰۰',
                            ],
                            [
                                'image' => 'product-4.jpg',
                                'category' => 'ملحفه',
                                'name' => 'ملحفه کش‌دار طرح جدید',
                                'price' => '۹۵۰,۰۰۰',
                            ],
                        ];
                    @endphp

                    @foreach ($latestProducts as $product)

                        <article class="home-product-card">

                            <a href="#" class="home-product-card__image">

                                <span class="home-product-card__badge">
                                    جدید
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

                                    <div class="home-product-card__discount-row"></div>

                                    <div class="home-product-card__price">
                                        <strong>{{ $product['price'] }}</strong>
                                        <span>تومان</span>
                                    </div>

                                </div>

                            </div>

                        </article>

                    @endforeach

                    {{-- مشاهده همه محصولات --}}
                    <a href="{{ url('/latest-products') }}" class="home-product-card home-product-card--view-all">

                        <div class="home-product-card--view-all__content">

                            <span class="home-product-card--view-all__icon">
                                ←
                            </span>

                            <strong>
                                مشاهده همه محصولات
                            </strong>

                            <small>
                                جدیدترین محصولات هرمس
                            </small>

                        </div>

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>
