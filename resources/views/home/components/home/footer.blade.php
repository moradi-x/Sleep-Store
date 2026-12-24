<footer class="site-footer" dir="rtl">
    <div class="site-footer__container">

        <div class="site-footer__main">

            {{-- معرفی برند --}}
            <div class="site-footer__brand">
                <a href="{{ url('/') }}" class="site-footer__logo">
                    <span class="site-footer__logo-text">رویال خواب</span>

                    <svg class="site-footer__logo-icon" viewBox="0 0 48 48" aria-hidden="true">
                        <path d="M24 39C9 31 8 15 24 5C40 15 39 31 24 39Z"
                              fill="none" stroke="currentColor" stroke-width="2.5"/>
                        <path d="M24 39C17 27 18 16 24 5"
                              fill="none" stroke="currentColor" stroke-width="2"/>
                        <path d="M24 39C31 27 30 16 24 5"
                              fill="none" stroke="currentColor" stroke-width="2"/>
                        <path d="M24 39V13"
                              fill="none" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </a>

                <p class="site-footer__description">
                    رویال خواب، همراه همیشگی شما برای خوابی آرام و زندگی بهتر.
                </p>

                <div class="site-footer__socials">
                    <a href="#" aria-label="تلگرام">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M21.5 3.5 18.3 20c-.2 1.2-.9 1.5-1.8.9l-5-3.7-2.4 2.3c-.3.3-.5.5-1 .5l.4-5.1 9.3-8.4c.4-.4-.1-.6-.6-.2L5.7 13.5.8 12c-1.1-.3-1.1-1 .2-1.5L20 3.1c.9-.3 1.7.2 1.5.4Z"
                                  fill="currentColor"/>
                        </svg>
                    </a>

                    <a href="#" aria-label="اینستاگرام">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5"
                                  fill="none" stroke="currentColor" stroke-width="2"/>
                            <circle cx="12" cy="12" r="4"
                                    fill="none" stroke="currentColor" stroke-width="2"/>
                            <circle cx="17.5" cy="6.8" r="1.2" fill="currentColor"/>
                        </svg>
                    </a>

                    <a href="#" aria-label="لینکدین">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5 8.5H2V21h3V8.5ZM3.5 2a1.8 1.8 0 1 0 0 3.6 1.8 1.8 0 0 0 0-3.6ZM22 13.8c0-3.7-2-5.5-4.7-5.5-2.2 0-3.2 1.2-3.8 2V8.5h-3V21h3v-6.2c0-1.6.3-3.2 2.3-3.2s2.2 1.8 2.2 3.3V21h3v-7.2Z"
                                  fill="currentColor"/>
                        </svg>
                    </a>

                    <a href="#" aria-label="شبکه اجتماعی">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" fill="none"
                                    stroke="currentColor" stroke-width="2"/>
                            <path d="M8 16V8h4.5a2 2 0 0 1 0 4H8m4.5 0 3.5 4"
                                  fill="none" stroke="currentColor"
                                  stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- دسته‌بندی محصولات --}}
            <div class="site-footer__column">
                <h3 class="site-footer__heading">دسته‌بندی محصولات</h3>

                <ul class="site-footer__links">
                    <li><a href="#">روتختی و سرویس خواب</a></li>
                    <li><a href="#">ملحفه و روبالشی</a></li>
                    <li><a href="#">لحاف و پتو</a></li>
                    <li><a href="#">بالش و تشک</a></li>
                    <li><a href="#">کالای خواب نوزاد و کودک</a></li>
                    <li><a href="#">حوله و محصولات حمام</a></li>
                </ul>
            </div>

            {{-- خدمات مشتریان --}}
            <div class="site-footer__column">
                <h3 class="site-footer__heading">خدمات مشتریان</h3>

                <ul class="site-footer__links">
                    <li><a href="#">پیگیری سفارش</a></li>
                    <li><a href="#">قوانین و مقررات</a></li>
                    <li><a href="#">سوالات متداول</a></li>
                    <li><a href="#">پشتیبانی</a></li>
                </ul>
            </div>

            {{-- درباره ما --}}
            <div class="site-footer__column">
                <h3 class="site-footer__heading">درباره ما</h3>

                <ul class="site-footer__links">
                    <li><a href="#">درباره رویال خواب</a></li>
                    <li><a href="#">تماس با ما</a></li>
                    <li><a href="#">همکاری با ما</a></li>
                </ul>
            </div>

            {{-- اطلاعات تماس --}}
            <div class="site-footer__contact">

                <a href="tel:02112345678" class="site-footer__contact-item">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 5.5 7.5 4l2 4-2 1.5a15 15 0 0 0 7 7L16 15l4 2-1.5 3.5C10 21 3 14 4 5.5Z"
                              fill="none" stroke="currentColor"
                              stroke-width="1.8" stroke-linejoin="round"/>
                    </svg>
                    <span>۰۲۱-۱۲۳۴۵۶۷۸</span>
                </a>

                <a href="mailto:info@royal-khab.ir" class="site-footer__contact-item">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2"
                              fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <path d="m4 7 8 6 8-6"
                              fill="none" stroke="currentColor" stroke-width="1.8"/>
                    </svg>
                    <span>info@royal-khab.ir</span>
                </a>

                <div class="site-footer__contact-item">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"
                              fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <circle cx="12" cy="10" r="2.5"
                                fill="none" stroke="currentColor" stroke-width="1.8"/>
                    </svg>
                    <span>تهران، خیابان مثال، پلاک ۱۲۳</span>
                </div>

            </div>

        </div>

        {{-- خط جداکننده --}}
        <div class="site-footer__divider"></div>

        {{-- کپی‌رایت و لینک‌های پایین --}}
        <div class="site-footer__bottom">
            <p class="site-footer__copyright">
                تمامی حقوق مادی و معنوی متعلق به رویال خواب است.
            </p>

            <div class="site-footer__bottom-links">
                <a href="#">حریم خصوصی</a>
                <span></span>
                <a href="#">شرایط و ضوابط</a>
            </div>
        </div>

    </div>
</footer>