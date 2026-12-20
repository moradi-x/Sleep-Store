<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'پنل مدیریت فروشگاه')</title>

    <link rel="stylesheet" href="{{ asset('assets/css/admin/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/components/pagination.css') }}">
    <script src="{{ asset('assets/js/admin/app.js') }}" defer></script>

    @stack('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/vendor/jalalidatepicker.min.css') }}">
</head>

<body class="admin-body">

    <div class="admin-layout">

        @include('admin.sections.sidebar')

        <div class="admin-main">

            @include('admin.sections.header')

            <main class="admin-content">
                @yield('content')
            </main>

            @include('admin.sections.footer')

        </div>

    </div>

    <script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/admin/components/sidebar.js') }}"></script>
    <script src="{{ asset('assets/js/admin/components/header.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/sweetalert2.all.min.js') }}"></script>

    <script src="{{ asset('assets/js/vendor/jalalidatepicker.min.js') }}"></script>
    @include('admin.sections.scripts')
    @stack('scripts')

</body>

</html>
