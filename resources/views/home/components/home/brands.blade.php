<section class="home-brands" aria-labelledby="home-brands-title">

    <div class="home-container">

        <h2 id="home-brands-title" class="home-brands__heading">
            برندهای منتخب هرمس
        </h2>

        <div class="home-brands__container">

            @php
                $brands = [
                    ['name' => 'آرامیس', 'image' => 'brand-1.webp'],
                    ['name' => 'دریم‌لند', 'image' => 'brand-2.webp'],
                    ['name' => 'هامون', 'image' => 'brand-3.webp'],
                    ['name' => 'لایف‌استایل', 'image' => 'brand-4.webp'],
                    ['name' => 'هوم‌تکس', 'image' => 'brand-5.webp'],
                    ['name' => 'رویال', 'image' => 'brand-6.webp'],
                ];
            @endphp

            @foreach ($brands as $brand)
                <a href="#" class="home-brand">

                    <div class="home-brand__image">
                        <img
                            src="{{ asset('assets/images/home/brands/' . $brand['image']) }}"
                            alt="{{ $brand['name'] }}"
                            loading="lazy">
                    </div>

                    <h3 class="home-brand__title">
                        {{ $brand['name'] }}
                    </h3>

                </a>
            @endforeach

        </div>

    </div>

</section>
