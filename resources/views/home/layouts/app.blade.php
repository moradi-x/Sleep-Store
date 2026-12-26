<!DOCTYPE html>
<html lang="fa" dir="rtl">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'هرمس | فروشگاه کالای خواب')</title>

    <meta name="description" content="@yield('meta_description', 'خرید انواع کالای خواب از فروشگاه هرمس')">

    <meta name="theme-color" content="#f8f6f2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link rel="stylesheet" href="{{ asset('assets/css/home/app.css') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    @stack('styles')
</head>


<body class="home-page">

    @yield('content')

    @include('home.components.home.mobile-bottom-nav')
    {{-- Bootstrap --}}
   <script src="{{ asset('assets/js/vendor/sweetalert2.all.min.js') }}" defer></script>

    {{-- فایل اصلی جاوااسکریپت صفحه اصلی --}}
    <script type="module" src="{{ asset('assets/js/home/app.js') }}"></script>

    {{-- منوی سایت --}}
    <script src="{{ asset('assets/js/home/components/home/navigation.js') }}?v={{ time() }}"></script>

    <script src="{{ asset('assets/js/home/components/home/hero.js') }}?v={{ time() }}"></script>

    <script src="{{ asset('assets/js/home/components/home/navigation.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('assets/js/home/components/home/header.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')


    </script>

    @stack('scripts')

</body>

</html>
