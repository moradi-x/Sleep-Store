@extends('admin.layouts.app')

@section('title', 'مدیریت حراج‌ها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/discount-campaigns/index.css') }}">
@endpush

@section('content')
    <div class="container-fluid py-4 discount-campaigns-index" dir="rtl">
        {{-- Success Message --}}
        @if (session('success'))
            <div class="campaign-success-alert" role="alert">
                <div class="campaign-success-icon">
                    <i class="fas fa-check"></i>
                </div>

                <div class="campaign-success-content">
                    <strong>عملیات موفق</strong>
                    <span>{{ session('success') }}</span>
                </div>

                <button type="button" class="campaign-success-close" data-bs-dismiss="alert" aria-label="بستن">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        {{-- Delete Message --}}
        @if (session('deleted'))
            <div class="campaign-delete-alert" role="alert">
                <div class="campaign-delete-icon">
                    <i class="fas fa-trash-alt"></i>
                </div>

                <div class="campaign-delete-content">
                    <strong>حذف حراج</strong>
                    <span>{{ session('deleted') }}</span>
                </div>

                <button type="button" class="campaign-delete-close" data-bs-dismiss="alert" aria-label="بستن">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        {{-- Header --}}
        <div class="page-header">
            <div>
                <h4>مدیریت حراج‌ها</h4>
                <p>مدیریت و بررسی کمپین‌های تخفیف فروشگاه</p>
            </div>

            <a href="{{ route('admin.discount-campaigns.create') }}" class="btn-create-campaign">
                <i class="bi bi-plus-lg ms-1"></i>
                ایجاد حراج جدید
            </a>
        </div>

        {{-- Statistics --}}
        @php
            $totalCampaigns = $campaigns->total();
            $activeCampaigns = $campaigns->getCollection()->where('is_active', true)->count();
            $inactiveCampaigns = $campaigns->getCollection()->where('is_active', false)->count();
        @endphp

        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="stats-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-tags"></i>
                        </div>
                        <div>
                            <div class="stats-label">کل حراج‌ها</div>
                            <h4 class="stats-number">{{ $totalCampaigns }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stats-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stats-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <div class="stats-label">حراج‌های فعال در این صفحه</div>
                            <h4 class="stats-number">{{ $activeCampaigns }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stats-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stats-icon bg-secondary bg-opacity-10 text-secondary">
                            <i class="bi bi-pause-circle"></i>
                        </div>
                        <div>
                            <div class="stats-label">حراج‌های غیرفعال در این صفحه</div>
                            <h4 class="stats-number">{{ $inactiveCampaigns }}</h4>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Campaign Table --}}
        <div class="campaign-table-card">

            <div class="table-card-header">
                <div>
                    <h5>فهرست حراج‌ها</h5>
                    <span class="campaign-count">
                        {{ $totalCampaigns }} حراج ثبت شده
                    </span>
                </div>
            </div>

            <div class="card-body p-0">

                @if ($campaigns->count())

                    <div class="table-responsive">
                        <table class="table campaign-table">

                            <thead>
                                <tr>
                                    <th class="px-4">عنوان حراج</th>
                                    <th>دسته‌بندی‌ها</th>
                                    <th>تعداد محصولات</th>
                                    <th>مقدار تخفیف</th>
                                    <th>تاریخ شروع</th>
                                    <th>تاریخ پایان</th>
                                    <th>وضعیت</th>
                                    <th class="text-center">عملیات</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($campaigns as $campaign)
                                    @php

                                        $categories = $campaign->categories
                                            ->map(fn($item) => $item->category?->name)
                                            ->filter()
                                            ->unique()
                                            ->values();

                                        $jalaliDate = function ($date) {
                                            if (!$date) {
                                                return '—';
                                            }

                                            return \Morilog\Jalali\Jalalian::fromCarbon(
                                                \Carbon\Carbon::parse($date),
                                            )->format('d F Y');
                                        };
                                    @endphp

                                    <tr>
                                        {{-- Title --}}
                                        <td class="px-4">
                                            <div class="campaign-title">
                                                {{ $campaign->title }}
                                            </div>

                                            @if ($campaign->description)
                                                <small class="campaign-description">
                                                    {{ \Illuminate\Support\Str::limit($campaign->description, 55) }}
                                                </small>
                                            @endif
                                        </td>

                                        {{-- Categories --}}
                                        <td>
                                            <div class="campaign-category-list">
                                                @forelse($categories as $category)
                                                    <span class="campaign-category-badge">
                                                        {{ $category }}
                                                    </span>
                                                @empty
                                                    <span class="campaign-description">بدون دسته‌بندی</span>
                                                @endforelse
                                            </div>
                                        </td>

                                        {{-- Products Count --}}
                                        <td>
                                            <span class="campaign-products-count">
                                                {{ number_format($campaign->products_count) }}
                                                <small>محصول</small>
                                            </span>
                                        </td>

                                        {{-- Global Campaign Discount --}}
                                        <td>
                                            @php
                                                $globalDiscount =
                                                    $campaign->categories->first() ?? $campaign->products->first();
                                            @endphp

                                            @if ($globalDiscount)
                                                <div class="campaign-discount-list">
                                                    <div class="campaign-discount-item">
                                                        <strong>
                                                            @if ($globalDiscount->discount_type === 'percent')
                                                                {{ number_format($globalDiscount->discount_value) }}٪
                                                            @elseif ($globalDiscount->discount_type === 'fixed')
                                                                {{ number_format($globalDiscount->discount_value) }} تومان
                                                            @else
                                                                —
                                                            @endif
                                                        </strong>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="campaign-description">—</span>
                                            @endif
                                        </td>

                                        {{-- Start Date --}}
                                        <td>
                                            <span class="campaign-description">
                                                {{ $jalaliDate($campaign->starts_at) }}
                                            </span>
                                        </td>

                                        {{-- End Date --}}
                                        <td>
                                            <span class="campaign-description">
                                                {{ $jalaliDate($campaign->ends_at) }}
                                            </span>
                                        </td>

                                        {{-- Status Toggle --}}
                                        <td>
                                            <form action="{{ route('admin.discount-campaigns.toggle-status', $campaign) }}"
                                                method="POST" class="campaign-status-form js-campaign-status-form"
                                                data-title="{{ $campaign->title }}"
                                                data-status="{{ $campaign->is_active ? 'فعال' : 'غیرفعال' }}">
                                                @csrf
                                                @method('PATCH')

                                                <button type="button"
                                                    class="campaign-status-switch {{ $campaign->is_active ? 'is-active' : 'is-inactive' }}"
                                                    title="تغییر وضعیت">
                                                    <span class="campaign-status-switch-knob"></span>
                                                </button>
                                            </form>
                                        </td>


                                        {{-- Actions --}}
                                        <td class="campaign-actions-cell">
                                            <div class="campaign-actions">

                                                <button type="button" class="campaign-actions-trigger"
                                                    aria-expanded="false" aria-haspopup="true"
                                                    aria-label="عملیات حراج {{ $campaign->title }}" title="عملیات">
                                                    <i class="bi bi-three-dots-vertical"></i>
                                                </button>

                                                <div class="campaign-actions-menu" role="menu">

                                                    {{-- مشاهده --}}
                                                    <a href="{{ route('admin.discount-campaigns.show', $campaign) }}"
                                                        class="campaign-menu-item" role="menuitem">
                                                        <i class="bi bi-eye"></i>
                                                        <span>مشاهده جزئیات</span>
                                                    </a>

                                                    {{-- ویرایش --}}
                                                    <a href="{{ route('admin.discount-campaigns.edit', $campaign) }}"
                                                        class="campaign-menu-item" role="menuitem">
                                                        <i class="bi bi-pencil-square"></i>
                                                        <span>ویرایش حراج</span>
                                                    </a>

                                                    <div class="campaign-menu-divider"></div>

                                                    {{-- حذف --}}

                                                    <form
                                                        action="{{ route('admin.discount-campaigns.destroy', $campaign) }}"
                                                        method="POST"
                                                        class="campaign-delete-form js-campaign-delete-form"
                                                        data-title="{{ $campaign->title }}">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="campaign-menu-item delete-item"
                                                            role="menuitem">
                                                            <i class="bi bi-trash3"></i>
                                                            <span>حذف حراج</span>
                                                        </button>
                                                    </form>

                                                </div>

                                            </div>
                                        </td>


                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="bi bi-tags"></i>
                        </div>

                        <h6>هنوز حراجی ثبت نشده است</h6>

                        <p>
                            برای شروع، اولین کمپین تخفیف خود را ایجاد کنید.
                        </p>

                        <a href="{{ route('admin.discount-campaigns.create') }}" class="btn-create-campaign">
                            ایجاد اولین حراج
                        </a>
                    </div>

                @endif

            </div>

            @if (method_exists($campaigns, 'links'))
                <div class="card-footer bg-white border-0">
                    {{ $campaigns->links() }}
                </div>
            @endif

        </div>

    </div>



@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/pages/discount-campaigns/index.js') }}"></script>
@endpush
