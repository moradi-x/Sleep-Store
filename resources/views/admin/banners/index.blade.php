@extends('admin.layouts.app')

@section('title', 'مدیریت بنرها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/banners.css') }}">
@endpush

@section('content')
    <div class="banner-page" dir="rtl">



        @if (session('success'))
            <div class="banner-alert banner-alert-success">
                <i class="bi bi-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="banner-alert banner-alert-error">
                <i class="bi bi-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif



        {{-- جایگاه بنر بالای صفحه --}}
        <div class="banner-section">
            <div class="banner-section-heading">
                <div>
                    <h2><i class="bi bi-layout-text-window"></i> بنر بالای صفحه</h2>
                    <p>این بنر در قسمت بالایی صفحه اصلی نمایش داده می‌شود.</p>
                </div>
                <span class="banner-position-badge">TOP</span>
            </div>

            @php
                $topBanner = $banners->firstWhere('position', 'top');
            @endphp

            @if ($topBanner)
                <div class="banner-preview banner-preview-top">
                    <img src="{{ asset('storage/' . $topBanner->image) }}" alt="بنر بالای صفحه">

                    <div class="banner-preview-overlay">
                        <span class="banner-status {{ $topBanner->is_active ? 'status-active' : 'status-inactive' }}">
                            {{ $topBanner->is_active ? 'فعال' : 'غیرفعال' }}
                        </span>

                        <div class="banner-preview-actions">
                            <a href="{{ route('admin.banners.edit', $topBanner) }}" class="banner-btn banner-btn-light">
                                <i class="bi bi-pencil"></i>
                                ویرایش
                            </a>

                            <form action="{{ route('admin.banners.destroy', $topBanner) }}" method="POST"
                                class="delete-banner-form">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="banner-btn banner-btn-danger">
                                    <i class="bi bi-trash"></i>
                                    حذف
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ route('admin.banners.create') }}?position=top" class="banner-empty-slot banner-empty-top">
                    <i class="bi bi-plus-circle"></i>
                    <strong>افزودن بنر بالای صفحه</strong>
                    <span>برای بارگذاری تصویر کلیک کنید</span>
                </a>
            @endif
        </div>

        {{-- اسلایدر اصلی --}}
        <div class="banner-section">
            <div class="banner-section-heading">
                <div>
                    <h2><i class="bi bi-images"></i> اسلایدر اصلی</h2>
                    <p>بنرهای این بخش به‌صورت اسلاید در صفحه اصلی نمایش داده می‌شوند.</p>
                </div>

                <a href="{{ route('admin.banners.create') }}?position=hero" class="banner-btn banner-btn-primary">
                    <i class="bi bi-plus-lg"></i>
                    افزودن اسلاید
                </a>
            </div>

            @php
                $heroBanners = $banners->where('position', 'hero');
            @endphp

            @if ($heroBanners->isEmpty())
                <a href="{{ route('admin.banners.create') }}?position=hero" class="banner-empty-slot banner-empty-hero">
                    <i class="bi bi-images"></i>
                    <strong>هنوز اسلایدی ثبت نشده است</strong>
                    <span>برای افزودن اولین اسلاید کلیک کنید</span>
                </a>
            @else
                <div class="banner-hero-grid">
                    @foreach ($heroBanners as $banner)
                        <div class="banner-hero-item">
                            <div class="banner-hero-image">
                                <img src="{{ asset('storage/' . $banner->image) }}" alt="اسلاید اصلی">

                                <span class="banner-status {{ $banner->is_active ? 'status-active' : 'status-inactive' }}">
                                    {{ $banner->is_active ? 'فعال' : 'غیرفعال' }}
                                </span>
                            </div>

                            <div class="banner-hero-footer">
                                <span>اسلاید #{{ $loop->iteration }}</span>

                                <div class="banner-item-actions">
                                    <a href="{{ route('admin.banners.edit', $banner) }}" class="banner-icon-btn"
                                        title="ویرایش">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="banner-icon-btn banner-delete-btn" title="حذف">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- دو بنر پایین صفحه --}}
        <div class="banner-section">
            <div class="banner-section-heading">
                <div>
                    <h2><i class="bi bi-columns-gap"></i> بنرهای پایین صفحه</h2>
                    <p>دو بنر کنار هم در قسمت پایینی صفحه اصلی نمایش داده می‌شوند.</p>
                </div>

                <span class="banner-position-badge">BOTTOM</span>
            </div>

            @php
                $bottomBanners = $banners->where('position', 'bottom')->values();
            @endphp

            <div class="banner-bottom-grid">
                @for ($i = 0; $i < 2; $i++)
                    @php
                        $banner = $bottomBanners->get($i);
                    @endphp

                    @if ($banner)
                        <div class="banner-bottom-item">
                            <div class="banner-bottom-image">
                                <img src="{{ asset('storage/' . $banner->image) }}" alt="بنر پایین صفحه">

                                <span class="banner-status {{ $banner->is_active ? 'status-active' : 'status-inactive' }}">
                                    {{ $banner->is_active ? 'فعال' : 'غیرفعال' }}
                                </span>
                            </div>

                            <div class="banner-bottom-footer">
                                <span>بنر {{ $i + 1 }}</span>

                                <div class="banner-item-actions">
                                    <a href="{{ route('admin.banners.edit', $banner) }}" class="banner-icon-btn"
                                        title="ویرایش">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST"
                                        class="delete-banner-form">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="banner-icon-btn banner-delete-btn" title="حذف">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('admin.banners.create') }}?position=bottom"
                            class="banner-empty-slot banner-empty-bottom">
                            <i class="bi bi-plus-circle"></i>
                            <strong>افزودن بنر {{ $i + 1 }}</strong>
                            <span>برای بارگذاری تصویر کلیک کنید</span>
                        </a>
                    @endif
                @endfor
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.delete-banner-form').forEach(form => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                Swal.fire({
                    title: 'حذف بنر',
                    text: 'از حذف این بنر مطمئن هستید؟',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'بله، حذف شود',
                    cancelButtonText: 'انصراف',
                    reverseButtons: true,
                    focusCancel: true,
                    confirmButtonColor: '#C45D51',
                    cancelButtonColor: '#788276'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
