@extends('admin.layouts.app')

@section('title', 'مدیریت دسته‌بندی‌ها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/categories.css') }}">
@endpush

@section('content')
    <div class="category-page" dir="rtl">

        <div class="category-heading">
            <div>
                <h1>مدیریت دسته‌بندی‌ها</h1>
                <p>دسته‌های اصلی و زیر‌دسته‌های محصولات فروشگاه را مدیریت کنید.</p>
            </div>

            <a href="{{ route('admin.categories.create') }}" class="category-btn category-btn-primary">
                <i class="bi bi-plus-lg"></i>
                افزودن دسته‌بندی
            </a>
        </div>

        @if (session('success'))
            <div class="category-alert category-alert-success">
                <i class="bi bi-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('deleted'))
            <div class="category-alert category-alert-error">
                <i class="bi bi-trash"></i>
                {{ session('deleted') }}
            </div>
        @endif

        @if (session('error'))
            <div class="category-alert category-alert-error">
                <i class="bi bi-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="category-alert category-alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="category-summary">
            <div class="category-summary-icon">
                <i class="bi bi-diagram-3"></i>
            </div>
            <div>
                <span>تعداد دسته‌های اصلی</span>
                <strong>{{ $categories->total() }}</strong>
            </div>
        </div>

        <div class="category-card">
            <div class="category-card-heading">
                <div>
                    <h2>فهرست دسته‌بندی‌ها</h2>
                    <span>دسته‌ها به همراه زیر‌دسته‌هایشان نمایش داده می‌شوند.</span>
                </div>
            </div>

            @if ($categories->isEmpty())
                <div class="category-empty">
                    <i class="bi bi-folder2-open"></i>
                    <h3>هنوز دسته‌بندی‌ای ثبت نشده است</h3>
                    <p>برای شروع، اولین دسته‌بندی فروشگاه را ایجاد کنید.</p>
                    <a href="{{ route('admin.categories.create') }}" class="category-btn category-btn-primary">
                        افزودن اولین دسته
                    </a>
                </div>
            @else
                <div class="category-table-wrapper">
                    <table class="category-table">
                        <thead>
                            <tr>
                                <th>نام دسته‌بندی</th>
                                <th>نوع</th>
                                <th>تعداد زیر‌دسته</th>
                                <th>ترتیب</th>
                                <th>وضعیت</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($categories as $category)
                                <tr class="category-parent-row">
                                    <td>
                                        <div class="category-name">
                                            <span class="category-folder-icon">
                                                <i class="bi bi-folder-fill"></i>
                                            </span>
                                            <div class="category-name-info">
                                                <strong>{{ $category->name }}</strong>

                                                @if ($category->features->isNotEmpty())
                                                    <div class="category-feature-tags">
                                                        @foreach ($category->features as $feature)
                                                            <span>{{ $feature->name }}</span>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="category-type">والد</span></td>
                                    <td>{{ $category->children->count() }}</td>
                                    <td>{{ $category->sort_order }}</td>
                                    <td>
                                        @if ($category->is_active)
                                            <span class="category-status status-active">فعال</span>
                                        @else
                                            <span class="category-status status-inactive">غیرفعال</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="category-actions">
                                            <a href="{{ route('admin.categories.edit', $category) }}"
                                                class="category-icon-btn" title="ویرایش">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('admin.categories.destroy', $category) }}"
                                                method="POST" class="category-delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="category-icon-btn category-delete-btn"
                                                    title="حذف">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                @foreach ($category->children as $child)
                                    <tr class="category-child-row">
                                        <td>
                                            <div class="category-name category-child-name">
                                                <span class="category-tree-line"></span>
                                                <i class="bi bi-folder2 category-child-icon"></i>
                                                <div class="category-name-info">
                                                    <span>{{ $child->name }}</span>

                                                    @if ($child->features->isNotEmpty())
                                                        <div class="category-feature-tags">
                                                            @foreach ($child->features as $feature)
                                                                <span>{{ $feature->name }}</span>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="category-type category-type-child">زیر‌دسته</span></td>
                                        <td>—</td>
                                        <td>{{ $child->sort_order }}</td>
                                        <td>
                                            @if ($child->is_active)
                                                <span class="category-status status-active">فعال</span>
                                            @else
                                                <span class="category-status status-inactive">غیرفعال</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="category-actions">
                                                <a href="{{ route('admin.categories.edit', $child) }}"
                                                    class="category-icon-btn" title="ویرایش">
                                                    <i class="bi bi-pencil"></i>
                                                </a>

                                                <form action="{{ route('admin.categories.destroy', $child) }}"
                                                    method="POST" class="category-delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="category-icon-btn category-delete-btn"
                                                        title="حذف">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if ($categories->hasPages())
                <div class="admin-pagination">
                    {{ $categories->links() }}
                </div>
            @endif

        </div>
    </div>
    @push('scripts')
        <script src="{{ asset('assets/js/admin/pages/categories.js') }}"></script>
    @endpush
@endsection
