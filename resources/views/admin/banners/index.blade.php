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
        {{-- بنرهای بالای صفحه --}}
        <div class="banner-section">
            <div class="banner-section-heading">
                <div>
                    <h2><i class="bi bi-layout-text-window"></i> بنرهای بالای صفحه</h2>
                    <p>حداکثر ۳ بنر در قسمت بالایی صفحه اصلی نمایش داده می‌شوند.</p>
                </div>

                @if ($banners->where('position', 'top')->count() < 3)
                    <a href="{{ route('admin.banners.create') }}?position=top" class="banner-btn banner-btn-primary">
                        <i class="bi bi-plus-lg"></i>
                        افزودن بنر
                    </a>
                @else
                    <span class="banner-position-badge">ظرفیت تکمیل است</span>
                @endif
            </div>

            @php
                $topBanners = $banners->where('position', 'top')->values();
            @endphp

            @if ($topBanners->isEmpty())
                <a href="{{ route('admin.banners.create') }}?position=top" class="banner-empty-slot banner-empty-top">
                    <i class="bi bi-plus-circle"></i>
                    <strong>هنوز بنری ثبت نشده است</strong>
                    <span>برای افزودن اولین بنر کلیک کنید</span>
                </a>
            @else
                <div class="banner-top-list">
                    @foreach ($topBanners as $banner)
                        <div class="banner-top-item">
                            <div class="banner-top-image"> <img src="{{ asset('storage/' . $banner->image) }}"
                                    alt="بنر بالای صفحه">

                                <span class="banner-status {{ $banner->is_active ? 'status-active' : 'status-inactive' }}">
                                    {{ $banner->is_active ? 'فعال' : 'غیرفعال' }}
                                </span>
                            </div>

                            <div class="banner-hero-footer">
                                <span>بنر #{{ $loop->iteration }}</span>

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
                    @endforeach
                </div>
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

        
        {{-- چهار بنر پایین صفحه --}}
        <div class="banner-section">
            <div class="banner-section-heading">
                <div>
                    <h2><i class="bi bi-columns-gap"></i> بنرهای پایین صفحه</h2>
                    <p>چهار بنر در قسمت پایینی صفحه اصلی نمایش داده می‌شوند.</p>
                </div>

                @if ($banners->where('position', 'bottom')->count() < 4)
                    <a href="{{ route('admin.banners.create') }}?position=bottom" class="banner-btn banner-btn-primary">
                        <i class="bi bi-plus-lg"></i>
                        افزودن بنر
                    </a>
                @else
                    <span class="banner-position-badge">ظرفیت تکمیل است</span>
                @endif
            </div>

            @php
                $bottomBanners = $banners->where('position', 'bottom')->values();
            @endphp

            <div class="banner-bottom-grid">
                @for ($i = 0; $i < 4; $i++)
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
