
@extends('admin.layouts.app')

@section('title', 'مدیریت رنگ‌ها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/colors.css') }}">
@endpush

@section('content')
<div class="color-page" dir="rtl">

    <div class="color-heading">
        <div>
            <h1>مدیریت رنگ‌ها</h1>
            <p>رنگ‌های قابل استفاده در واریشن محصولات را مدیریت کنید.</p>
        </div>

        <a href="{{ route('admin.colors.create') }}" class="color-btn color-btn-primary">
            <i class="bi bi-plus-lg"></i>
            افزودن رنگ
        </a>
    </div>

    @if (session('success'))
        <div class="color-alert color-alert-success">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('deleted'))
        <div class="color-alert color-alert-error">
            <i class="bi bi-trash"></i>
            {{ session('deleted') }}
        </div>
    @endif

    @if (session('error'))
        <div class="color-alert color-alert-error">
            <i class="bi bi-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="color-summary">
        <div class="color-summary-icon">
            <i class="bi bi-palette"></i>
        </div>
        <div>
            <span>تعداد کل رنگ‌ها</span>
            <strong>{{ $colors->total() }}</strong>
        </div>
    </div>

    <div class="color-card">

        <div class="color-card-heading">
            <div>
                <h2>فهرست رنگ‌ها</h2>
                <span>رنگ‌های ثبت‌شده در فروشگاه</span>
            </div>
        </div>

        @if ($colors->isEmpty())
            <div class="color-empty">
                <i class="bi bi-palette"></i>
                <h3>هنوز رنگی ثبت نشده است</h3>
                <p>برای شروع، اولین رنگ فروشگاه را اضافه کنید.</p>

                <a href="{{ route('admin.colors.create') }}" class="color-btn color-btn-primary">
                    افزودن اولین رنگ
                </a>
            </div>
        @else
            <div class="color-table-wrapper">
                <table class="color-table">
                    <thead>
                        <tr>
                            <th>نمونه رنگ</th>
                            <th>نام رنگ</th>
                            <th>کد رنگ</th>
                            <th>تعداد واریشن‌ها</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($colors as $color)
                            <tr>
                                <td>
                                    <div class="color-swatch"
                                         style="background-color: {{ $color->hex_code }};">
                                    </div>
                                </td>

                                <td>
                                    <strong class="color-name">{{ $color->name }}</strong>
                                </td>

                                <td>
                                    <span class="color-hex">{{ $color->hex_code }}</span>
                                </td>

                                <td>{{ $color->variants_count }}</td>

                                <td>
                                    @if ($color->is_active)
                                        <span class="color-status status-active">فعال</span>
                                    @else
                                        <span class="color-status status-inactive">غیرفعال</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="color-actions">
                                        <a href="{{ route('admin.colors.edit', $color) }}"
                                           class="color-icon-btn"
                                           title="ویرایش">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.colors.destroy', $color) }}"
                                              method="POST"
                                              class="color-delete-form"
                                              data-color-name="{{ $color->name }}">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="color-icon-btn color-delete-btn"
                                                    title="حذف">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($colors->hasPages())
                <div class="admin-pagination">
                    {{ $colors->links() }}
                </div>
            @endif
        @endif

    </div>

</div>

@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/colors.js') }}"></script>
@endpush
@endsection
