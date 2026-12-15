@extends('admin.layouts.app')

@section('title', 'مدیریت ویژگی‌ها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/features.css') }}">
@endpush

@section('content')
    <div class="feature-page">

        <div class="feature-heading">
            <div>
                <h1>مدیریت ویژگی‌ها</h1>
                <p>مدیریت ویژگی‌های محصولات فروشگاه</p>
            </div>

            <a href="{{ route('admin.features.create') }}" class="feature-btn feature-btn-primary">
                <span>+</span>
                افزودن ویژگی
            </a>
        </div>

        @if (session('success'))
            <div class="feature-alert feature-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('deleted'))
            <div class="feature-alert feature-alert-deleted">
                {{ session('deleted') }}
            </div>
        @endif

        @if (session('error'))
            <div class="feature-alert feature-alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="feature-alert feature-alert-error">
                لطفاً خطاهای فرم را بررسی کنید.
            </div>
        @endif

        <div class="feature-summary">
            <div>
                <span>تعداد کل ویژگی‌ها</span>
                <strong>{{ $features->total() }}</strong>
            </div>
            <div class="feature-summary-icon">✦</div>
        </div>

        <div class="feature-card">

            <div class="feature-card-heading">
                <h2>فهرست ویژگی‌ها</h2>
                <span>{{ $features->total() }} ویژگی</span>
            </div>

            <div class="feature-table-wrapper">
                <table class="feature-table">
                    <thead>
                        <tr>
                            <th>ردیف</th>
                            <th>نام ویژگی</th>
                            <th>تعداد مقادیر</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($features as $index => $feature)
                            <tr>
                                <td>{{ $features->firstItem() + $index }}</td>

                                <td class="feature-name">
                                    {{ $feature->name }}
                                </td>

                                <td>
                                    <span class="feature-count">
                                        {{ $feature->values_count }}
                                    </span>
                                </td>

                                <td>
                                    <div class="feature-actions">
                                        <a href="{{ route('admin.features.edit', $feature) }}" class="feature-icon-btn"
                                            title="ویرایش">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.features.destroy', $feature) }}" method="POST"
                                            class="feature-delete-form">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="feature-icon-btn feature-delete-btn"
                                                title="حذف">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="feature-empty">
                                    هنوز هیچ ویژگی ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($features->hasPages())
                <div class="admin-pagination">
                    {{ $features->links() }}
                </div>
            @endif

        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/features.js') }}"></script>
@endpush
