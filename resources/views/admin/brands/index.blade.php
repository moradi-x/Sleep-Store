@extends('admin.layouts.app')

@section('title', 'مدیریت برندها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/brands.css') }}">
@endpush

@section('content')
    <div class="brand-page" dir="rtl">

        <div class="brand-heading">
            <div>
                <h1>مدیریت برندها</h1>
                <p>برندهای محصولات فروشگاه را مدیریت کنید.</p>
            </div>

            <a href="{{ route('admin.brands.create') }}" class="brand-btn brand-btn-primary">
                <i class="bi bi-plus-lg"></i>
                افزودن برند
            </a>
        </div>

        @if (session('success'))
            <div class="brand-alert brand-alert-success">
                <i class="bi bi-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('deleted'))
            <div class="brand-alert brand-alert-error">
                <i class="bi bi-trash"></i>
                {{ session('deleted') }}
            </div>
        @endif

        @if (session('error'))
            <div class="brand-alert brand-alert-error">
                <i class="bi bi-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="brand-summary">
            <div class="brand-summary-icon">
                <i class="bi bi-award"></i>
            </div>
            <div>
                <span>تعداد کل برندها</span>
                <strong>{{ $brands->total() }}</strong>
            </div>
        </div>

        <div class="brand-card">
            <div class="brand-card-heading">
                <div>
                    <h2>فهرست برندها</h2>
                    <span>اطلاعات و وضعیت برندهای ثبت‌شده</span>
                </div>
            </div>

            @if ($brands->isEmpty())
                <div class="brand-empty">
                    <i class="bi bi-award"></i>
                    <h3>هنوز برندی ثبت نشده است</h3>
                    <p>برای شروع، اولین برند فروشگاه را اضافه کنید.</p>

                    <a href="{{ route('admin.brands.create') }}" class="brand-btn brand-btn-primary">
                        افزودن اولین برند
                    </a>
                </div>
            @else
                <div class="brand-table-wrapper">
                    <table class="brand-table">
                        <thead>
                            <tr>
                                <th>لوگو</th>
                                <th>نام برند</th>
                                <th>تعداد محصولات</th>
                                <th>ترتیب</th>
                                <th>وضعیت</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($brands as $brand)
                                <tr>
                                    <td>
                                        <div class="brand-table-logo">
                                            @if ($brand->logo)
                                                <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}">
                                            @else
                                                <i class="bi bi-image"></i>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        <strong class="brand-name">{{ $brand->name }}</strong>
                                    </td>

                                    <td>
                                        0
                                        {{-- {{ $brand->products_count }}</td> --}}

                                    <td>{{ $brand->sort_order }}</td>

                                    <td>
                                        @if ($brand->is_active)
                                            <span class="brand-status status-active">فعال</span>
                                        @else
                                            <span class="brand-status status-inactive">غیرفعال</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="brand-actions">
                                            <a href="{{ route('admin.brands.edit', $brand) }}" class="brand-icon-btn"
                                                title="ویرایش">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST"
                                                class="brand-delete-form">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="brand-icon-btn brand-delete-btn"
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

                <div class="admin-pagination">
                    {{ $brands->links() }}
                </div>
            @endif
        </div>

    </div>

    @push('scripts')
        <script src="{{ asset('assets/js/admin/pages/brands.js') }}"></script>
    @endpush
@endsection
