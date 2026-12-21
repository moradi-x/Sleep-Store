
@extends('admin.layouts.app')

@section('title', 'مدیریت حراج‌ها')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/pages/discount-campaigns/index.css') }}">
@endpush

@section('content')
    <div class="container-fluid py-4 discount-campaigns-index" dir="rtl">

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
            $totalCampaigns = $campaigns->count();
            $activeCampaigns = $campaigns->where('is_active', true)->count();
            $inactiveCampaigns = $campaigns->where('is_active', false)->count();
        @endphp

        <div class="row g-3 mb-4">

            {{-- Total --}}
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

            {{-- Active --}}
            <div class="col-md-4">
                <div class="stats-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stats-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <div class="stats-label">حراج‌های فعال</div>
                            <h4 class="stats-number">{{ $activeCampaigns }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Inactive --}}
            <div class="col-md-4">
                <div class="stats-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stats-icon bg-secondary bg-opacity-10 text-secondary">
                            <i class="bi bi-pause-circle"></i>
                        </div>
                        <div>
                            <div class="stats-label">غیرفعال / پیش‌نویس</div>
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
                                    <th>تاریخ شروع</th>
                                    <th>تاریخ پایان</th>
                                    <th>وضعیت</th>
                                    <th class="text-center">عملیات</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($campaigns as $campaign)
                                    <tr>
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

                                        <td>
                                            <span class="campaign-description">
                                                {{ $campaign->starts_at ? \Carbon\Carbon::parse($campaign->starts_at)->format('Y/m/d H:i') : '—' }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="campaign-description">
                                                {{ $campaign->ends_at ? \Carbon\Carbon::parse($campaign->ends_at)->format('Y/m/d H:i') : '—' }}
                                            </span>
                                        </td>

                                        <td>
                                            @if ($campaign->is_active)
                                                <span class="status-badge status-active">
                                                    فعال
                                                </span>
                                            @else
                                                <span class="status-badge status-inactive">
                                                    غیرفعال
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="action-buttons">

                                                <a href="{{ route('admin.discount-campaigns.edit', $campaign) }}"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="ویرایش">
                                                    <i class="bi bi-pencil"></i>
                                                </a>

                                                <form action="{{ route('admin.discount-campaigns.toggle-status', $campaign) }}"
                                                      method="POST">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-warning"
                                                            title="تغییر وضعیت">
                                                        <i class="bi bi-arrow-repeat"></i>
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.discount-campaigns.destroy', $campaign) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('از حذف این حراج مطمئن هستید؟')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger"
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

                @else

                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="bi bi-tags"></i>
                        </div>

                        <h6>هنوز حراجی ثبت نشده است</h6>

                        <p>
                            برای شروع، اولین کمپین تخفیف خود را ایجاد کنید.
                        </p>

                        <a href="{{ route('admin.discount-campaigns.create') }}"
                           class="btn-create-campaign">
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
