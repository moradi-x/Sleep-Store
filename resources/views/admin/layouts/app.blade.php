
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'پنل مدیریت فروشگاه')</title>

    @vite([
        'resources/css/admin/app.css',
        'resources/js/admin/app.js'
    ])

    @stack('styles')
    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
      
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

    @include('admin.sections.scripts')

    @stack('scripts')

</body>
</html>
