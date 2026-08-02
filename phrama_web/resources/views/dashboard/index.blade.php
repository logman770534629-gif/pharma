@extends('layouts.app')

@php
    $licensedRate = $totalPharmacies > 0 ? round(($activePharmacies / $totalPharmacies) * 100) : 0;
    $attentionCases = $highSeverity + $mediumSeverity;
    $attentionRate = $totalViolations > 0 ? round(($attentionCases / $totalViolations) * 100) : 0;
    $statusCards = [
        [
            'label' => 'إجمالي الصيدليات',
            'value' => $totalPharmacies,
            'hint' => 'كل المنشآت المسجلة في النظام',
            'icon' => 'ri-store-2-line',
            'tone' => 'primary',
            'route' => route('pharmacies.index'),
        ],
        [
            'label' => 'مرخصة ونشطة',
            'value' => $activePharmacies,
            'hint' => $licensedRate . '% من إجمالي الصيدليات',
            'icon' => 'ri-shield-check-line',
            'tone' => 'success',
            'route' => route('pharmacies.index', ['status' => 'active']),
        ],
        [
            'label' => 'قيد المعاملة',
            'value' => $pendingPharmacies,
            'hint' => 'ملفات تحتاج استكمالاً أو متابعة',
            'icon' => 'ri-loader-4-line',
            'tone' => 'warning',
            'route' => route('pharmacies.index', ['status' => 'pending']),
        ],
        [
            'label' => 'تراخيص منتهية',
            'value' => $expiredPharmacies,
            'hint' => 'منشآت تحتاج إجراءً عاجلاً',
            'icon' => 'ri-error-warning-line',
            'tone' => 'danger',
            'route' => route('pharmacies.index', ['status' => 'expired']),
        ],
    ];
@endphp

@push('styles')
<style>
    .dashboard-page {
        --dash-surface: var(--vz-secondary-bg);
        --dash-surface-elevated: rgba(var(--vz-body-bg-rgb), 0.9);
        --dash-surface-soft: rgba(var(--vz-primary-rgb), 0.08);
        --dash-border: rgba(var(--vz-primary-rgb), 0.12);
        --dash-border-strong: rgba(var(--vz-primary-rgb), 0.2);
        --dash-heading: var(--vz-heading-color);
        --dash-text: var(--vz-body-color);
        --dash-muted: var(--vz-secondary-color);
        --dash-primary: var(--vz-primary);
        --dash-primary-rgb: var(--vz-primary-rgb);
        position: relative;
        padding: 1rem;
        border-radius: 32px;
        background:
            radial-gradient(circle at top right, rgba(var(--dash-primary-rgb), 0.12), transparent 20rem),
            linear-gradient(180deg, rgba(var(--vz-secondary-bg-rgb), 0.96), rgba(var(--vz-body-bg-rgb), 0.98));
        border: 1px solid rgba(var(--vz-border-color-rgb), 0.85);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.65);
    }

    [data-bs-theme="dark"] .dashboard-page,
    [data-layout-mode="dark"] .dashboard-page {
        --dash-surface-elevated: rgba(35, 39, 45, 0.9);
        --dash-surface-soft: rgba(var(--vz-primary-rgb), 0.16);
        --dash-border: rgba(var(--vz-primary-rgb), 0.18);
        --dash-border-strong: rgba(var(--vz-primary-rgb), 0.28);
        background:
            radial-gradient(circle at top right, rgba(var(--vz-primary-rgb), 0.16), transparent 20rem),
            linear-gradient(180deg, rgba(35, 39, 45, 0.94), rgba(26, 30, 36, 0.98));
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.03);
    }

    .dashboard-hero {
        position: relative;
        overflow: hidden;
        border: 0;
        border-radius: 30px;
        padding: 2rem;
        background:
            radial-gradient(circle at 10% 20%, rgba(255, 255, 255, 0.08), transparent 18rem),
            radial-gradient(circle at 90% 10%, rgba(var(--vz-info-rgb), 0.14), transparent 16rem),
            linear-gradient(140deg, rgba(var(--vz-primary-rgb), 0.96) 0%, rgba(var(--vz-primary-rgb), 0.82) 100%);
        color: #fff;
        box-shadow: 0 24px 56px rgba(var(--vz-primary-rgb), 0.24);
    }

    .dashboard-hero::before,
    .dashboard-hero::after {
        content: "";
        position: absolute;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        pointer-events: none;
    }

    .dashboard-hero::before {
        width: 22rem;
        height: 22rem;
        bottom: -13rem;
        inset-inline-start: -8rem;
    }

    .dashboard-hero::after {
        width: 11rem;
        height: 11rem;
        top: -3rem;
        inset-inline-end: -2rem;
    }

    .dashboard-hero > * {
        position: relative;
        z-index: 1;
    }

    .dashboard-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.48rem 0.85rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        font-size: 0.82rem;
        font-weight: 700;
    }

    .dashboard-hero h1 {
        margin: 1rem 0 0.75rem;
        font-size: clamp(1.8rem, 4vw, 3.1rem);
        font-weight: 800;
        line-height: 1.15;
        color: #fff;
    }

    .dashboard-hero p {
        max-width: 44rem;
        margin-bottom: 1.5rem;
        color: rgba(255, 255, 255, 0.82);
        font-size: 1rem;
    }

    .dashboard-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.85rem;
    }

    .dashboard-hero-actions .btn {
        border-radius: 999px;
        padding-inline: 1.1rem;
        font-weight: 700;
    }

    .dashboard-hero-panel {
        height: 100%;
        border-radius: 24px;
        padding: 1.35rem;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.14);
    }

    .dashboard-hero-panel .mini-label {
        color: rgba(255, 255, 255, 0.72);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-size: 0.76rem;
    }

    .dashboard-hero-panel .mini-value {
        font-size: 2.5rem;
        font-weight: 800;
        margin-top: 0.4rem;
        line-height: 1;
    }

    .dashboard-hero-panel .mini-note {
        color: rgba(255, 255, 255, 0.8);
        margin-top: 0.6rem;
    }

    .metric-card {
        height: 100%;
        border: 0;
        border-radius: 24px;
        background: linear-gradient(180deg, rgba(var(--vz-body-bg-rgb), 0.98), var(--dash-surface-elevated));
        padding: 1.35rem;
        box-shadow: 0 18px 38px rgba(15, 23, 42, 0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid rgba(var(--vz-border-color-rgb), 0.75);
    }

    .metric-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 24px 44px rgba(15, 23, 42, 0.12);
    }

    .metric-icon {
        width: 3.25rem;
        height: 3.25rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        font-size: 1.35rem;
    }

    .metric-card .value {
        margin: 1rem 0 0.35rem;
        font-size: 2rem;
        line-height: 1;
        font-weight: 800;
        color: var(--dash-heading);
    }

    .metric-card .label {
        font-size: 1rem;
        font-weight: 800;
        color: var(--dash-heading);
    }

    .metric-card .hint {
        margin: 0.45rem 0 1rem;
        color: var(--dash-muted);
    }

    .metric-card .metric-link {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        color: var(--dash-primary);
        font-weight: 700;
    }

    .metric-primary .metric-icon {
        color: #405189;
        background: rgba(64, 81, 137, 0.12);
    }

    .metric-success .metric-icon {
        color: #0ab39c;
        background: rgba(10, 179, 156, 0.12);
    }

    .metric-warning .metric-icon {
        color: #d78b10;
        background: rgba(247, 184, 75, 0.16);
    }

    .metric-danger .metric-icon {
        color: #f06548;
        background: rgba(240, 101, 72, 0.14);
    }

    .insight-card {
        border: 0;
        border-radius: 26px;
        background: var(--dash-surface-elevated);
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        height: 100%;
        border: 1px solid rgba(var(--vz-border-color-rgb), 0.75);
    }

    .insight-card .card-header {
        padding: 1.35rem 1.35rem 1rem;
        background: transparent;
        border-bottom: 1px solid rgba(var(--vz-border-color-rgb), 0.8);
    }

    .insight-card .card-body {
        padding: 1.2rem 1.35rem 1.35rem;
    }

    .insight-card .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.38rem 0.7rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
        background: rgba(var(--vz-primary-rgb), 0.1);
        color: var(--dash-primary);
    }

    .insight-card canvas {
        width: 100% !important;
    }

    .summary-panel {
        border-radius: 24px;
        padding: 1.3rem;
        background: linear-gradient(180deg, rgba(var(--vz-secondary-bg-rgb), 0.98) 0%, var(--dash-surface-elevated) 100%);
        border: 1px solid rgba(var(--vz-border-color-rgb), 0.8);
    }

    .summary-list {
        display: grid;
        gap: 0.9rem;
    }

    .summary-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding-bottom: 0.9rem;
        border-bottom: 1px dashed rgba(22, 50, 79, 0.1);
    }

    .summary-item:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .summary-item .title {
        color: var(--dash-muted);
        font-weight: 700;
    }

    .summary-item .amount {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--dash-heading);
    }

    @media (max-width: 991.98px) {
        .dashboard-hero {
            padding: 1.4rem;
        }

        .dashboard-page {
            padding: 0.75rem;
            border-radius: 24px;
        }

        .dashboard-hero-panel {
            margin-top: 1rem;
        }
    }
</style>
@endpush

@section('content')
<div class="dashboard-page">
    <div class="card dashboard-hero mb-4">
        <div class="row g-4 align-items-center">
            <div class="col-xl-8">
                <span class="dashboard-kicker">
                    <i class="ri-pulse-line"></i>
                    لوحة المتابعة التنفيذية
                </span>
                <h1>صورة تشغيلية واضحة للتراخيص والمخالفات</h1>
                <p>
                    الصفحة الرئيسية تعرض حالة السجل العام، نسب الترخيص، توزيع المخالفات، وحجم التغطية حسب المديريات
                    لتسهيل اتخاذ القرار اليومي بسرعة أعلى.
                </p>

                <div class="dashboard-hero-actions">
                    <a href="{{ route('pharmacies.index') }}" class="btn btn-light">
                        <i class="ri-store-2-line align-bottom me-1"></i>
                        فتح سجل الصيدليات
                    </a>
                    @can('view violations')
                        <a href="{{ route('violations.index') }}" class="btn btn-outline-light">
                            <i class="ri-shield-star-line align-bottom me-1"></i>
                            متابعة المخالفات
                        </a>
                    @endcan
                </div>
            </div>

            <div class="col-xl-4">
                <div class="dashboard-hero-panel">
                    <span class="mini-label">Today</span>
                    <div class="mini-value">{{ $licensedRate }}%</div>
                    <div class="mini-note">معدل الصيدليات المرخصة من إجمالي السجل.</div>

                    <hr class="border-white border-opacity-25 my-3">

                    <div class="d-flex justify-content-between align-items-center gap-3">
                        <div>
                            <span class="mini-label">مخالفات تحتاج انتباهاً</span>
                            <div class="fs-4 fw-bold mt-1">{{ number_format($attentionCases) }}</div>
                        </div>
                        <div class="text-end">
                            <span class="mini-label">تاريخ التحديث</span>
                            <div class="fs-6 fw-bold mt-1">{{ now()->translatedFormat('d F Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach ($statusCards as $card)
            <div class="col-xl-3 col-md-6">
                <div class="metric-card metric-{{ $card['tone'] }}">
                    <span class="metric-icon">
                        <i class="{{ $card['icon'] }}"></i>
                    </span>
                    <div class="value">{{ number_format($card['value']) }}</div>
                    <div class="label">{{ $card['label'] }}</div>
                    <p class="hint">{{ $card['hint'] }}</p>
                    <a href="{{ $card['route'] }}" class="metric-link text-decoration-none">
                        <span>فتح التفاصيل</span>
                        <i class="ri-arrow-left-line"></i>
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="insight-card card mb-4">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <span class="eyebrow">
                            <i class="ri-line-chart-line"></i>
                            اتجاه زمني
                        </span>
                        <h4 class="card-title mt-3 mb-1">تطور تسجيل المخالفات خلال آخر 6 أشهر</h4>
                        <p class="text-muted mb-0">يساعد المنحنى على ملاحظة ارتفاعات التسجيل والتقاط الفترات الحرجة.</p>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="violationsTrendChart" height="110"></canvas>
                </div>
            </div>

            <div class="insight-card card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <span class="eyebrow">
                            <i class="ri-community-line"></i>
                            تغطية ميدانية
                        </span>
                        <h4 class="card-title mt-3 mb-1">توزيع الصيدليات حسب المديريات</h4>
                        <p class="text-muted mb-0">مقارنة سريعة لأحجام التغطية وتحديد المديريات الأكثر ضغطاً.</p>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="districtsBarChart" height="92"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="insight-card card mb-4">
                <div class="card-header">
                    <span class="eyebrow">
                        <i class="ri-pie-chart-2-line"></i>
                        خطورة المخالفات
                    </span>
                    <h4 class="card-title mt-3 mb-1">هيكل الخطورة الحالي</h4>
                    <p class="text-muted mb-0">نسبة المخالفات التي تتطلب معالجة أسرع ضمن السجل الحالي.</p>
                </div>
                <div class="card-body">
                    <canvas id="severityDoughnutChart" height="260"></canvas>
                </div>
            </div>

            <div class="summary-panel">
                <h5 class="mb-3">ملخص سريع</h5>
                <div class="summary-list">
                    <div class="summary-item">
                        <div class="title">مخالفات عالية الخطورة</div>
                        <div class="amount">{{ number_format($highSeverity) }}</div>
                    </div>
                    <div class="summary-item">
                        <div class="title">مخالفات متوسطة الخطورة</div>
                        <div class="amount">{{ number_format($mediumSeverity) }}</div>
                    </div>
                    <div class="summary-item">
                        <div class="title">مخالفات بسيطة</div>
                        <div class="amount">{{ number_format($lowSeverity) }}</div>
                    </div>
                    <div class="summary-item">
                        <div class="title">مخالفات ملغاة</div>
                        <div class="amount">{{ number_format($cancelledViolations) }}</div>
                    </div>
                    <div class="summary-item">
                        <div class="title">الحالات التي تحتاج انتباهاً</div>
                        <div class="amount">{{ $attentionRate }}%</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/libs/chart.js/chart.umd.js') }}"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        var trendCanvas = document.getElementById('violationsTrendChart');
        var severityCanvas = document.getElementById('severityDoughnutChart');
        var districtsCanvas = document.getElementById('districtsBarChart');

        if (trendCanvas) {
            new Chart(trendCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json($chartMonths),
                    datasets: [{
                        label: 'عدد المخالفات',
                        data: @json($chartData),
                        borderColor: '#1f6f8b',
                        backgroundColor: 'rgba(31, 111, 139, 0.12)',
                        pointBackgroundColor: '#0ab39c',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            grid: { display: false }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 },
                            grid: {
                                color: 'rgba(22, 50, 79, 0.08)'
                            }
                        }
                    }
                }
            });
        }

        if (severityCanvas) {
            new Chart(severityCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['خطيرة', 'متوسطة', 'بسيطة'],
                    datasets: [{
                        data: [{{ $highSeverity }}, {{ $mediumSeverity }}, {{ $lowSeverity }}],
                        backgroundColor: ['#f06548', '#f7b84b', '#0ab39c'],
                        hoverBackgroundColor: ['#dd5a40', '#dea842', '#089b87'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 10,
                                padding: 16
                            }
                        }
                    }
                }
            });
        }

        if (districtsCanvas) {
            new Chart(districtsCanvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json($districtLabels),
                    datasets: [{
                        label: 'عدد الصيدليات',
                        data: @json($districtData),
                        backgroundColor: ['#133a5e', '#1f6f8b', '#299cdb', '#0ab39c', '#73d2de'],
                        borderRadius: 10,
                        maxBarThickness: 34
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            grid: { display: false }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 },
                            grid: {
                                color: 'rgba(22, 50, 79, 0.08)'
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
