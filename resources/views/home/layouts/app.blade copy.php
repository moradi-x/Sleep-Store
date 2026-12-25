<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'هرمس | فروشگاه کالای خواب')</title>

    <meta name="description" content="@yield('meta_description', 'خرید انواع کالای خواب از فروشگاه هرمس')">

    <meta name="theme-color" content="#f8f6f2">

    {{-- بهینه‌سازی اتصال فونت --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    {{-- استایل اصلی فروشگاه؛ تمام CSS کامپوننت‌ها از این فایل بارگذاری می‌شوند --}}

    <link rel="stylesheet" href="{{ asset('assets/css/home/app.css') }}">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">


    @stack('styles')
</head>

<body class="home-page">

    @yield('content')

    {{-- Bootstrap فقط یک بار بارگذاری می‌شود --}}
    <script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}" defer></script>

    {{-- فایل اصلی JS و تمام ماژول‌های کامپوننت‌ها --}}
    <script type="module" src="{{ asset('assets/js/home/app.js') }}"></script>
    <script src="{{ asset('assets/js/home/components/home/navigation.js') }}?v={{ time() }}"></script>

    <script>
document.addEventListener('DOMContentLoaded', function () {
    let lastScrollY = window.scrollY;
    let showTimer = null;

    const topBars = [
        document.querySelector('.home-announcement'),
        document.querySelector('.home-header'),
        document.querySelector('.home-navigation')
    ].filter(Boolean);

    window.addEventListener('scroll', function () {
        const currentScrollY = window.scrollY;

        clearTimeout(showTimer);

        if (currentScrollY > lastScrollY && currentScrollY > 150) {
            topBars.forEach(bar => bar.classList.add('is-scroll-hidden'));
        } 
        else if (currentScrollY < lastScrollY) {
            showTimer = setTimeout(function () {
                topBars.forEach(bar => bar.classList.remove('is-scroll-hidden'));
            }, 1000);
        }

        lastScrollY = currentScrollY;
    }, { passive: true });
});
</script>

    @stack('scripts')

</body>

</html>
