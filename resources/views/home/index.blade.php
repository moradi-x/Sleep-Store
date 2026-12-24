@extends('home.layouts.app')

@section('title', 'هرمس | فروشگاه کالای خواب')

@section('meta_description', 'خرید انواع روتختی، سرویس خواب، ملحفه، روبالشی، لحاف، پتو و کالای خواب از فروشگاه هرمس.')

@section('content')

    @include('home.sections.success-message')
    @include('home.sections.error-message')

    @include('home.components.home.announcement')

    @include('home.components.home.header')



    @include('home.components.home.navigation')
    @include('home.components.home.hero')
    @include('home.components.home.categories')

    @include('home.components.home.product-section')
    @include('home.components.home.promo-banners')
    @include('home.components.home.discounted-products')
    @include('home.components.home.brands')
    @include('home.components.home.latest-products')
    @include('home.components.home.benefits')
    @include('home.components.home.footer')
    <main id="main-content">
        {{-- بخش‌های اصلی صفحه در مراحل بعدی اینجا قرار می‌گیرند --}}
    </main>

@endsection
