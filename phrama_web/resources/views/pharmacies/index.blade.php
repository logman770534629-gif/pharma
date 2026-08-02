@extends('layouts.app')

@php
    $currentStatus = request('status');
    $statusCards = [
        [
            'key' => null,
            'label' => 'كل السجل',
            'description' => 'عرض جميع الصيدليات المسجلة في النظام.',
            'count' => $totalPharmacies,
            'route' => route('pharmacies.index'),
            'icon' => 'ri-layout-grid-line',
            'tone' => 'slate',
        ],
        [
            'key' => 'active',
            'label' => 'مرخصة',
            'description' => 'منشآت تعمل بترخيص صالح ونشط.',
            'count' => $statusCounts['active'] ?? 0,
            'route' => route('pharmacies.index', ['status' => 'active']),
            'icon' => 'ri-shield-check-line',
            'tone' => 'emerald',
        ],
        [
            'key' => 'pending',
            'label' => 'قيد المعاملة',
            'description' => 'ملفات الترخيص التي تحتاج متابعة حالية.',
            'count' => $statusCounts['pending'] ?? 0,
            'route' => route('pharmacies.index', ['status' => 'pending']),
            'icon' => 'ri-loader-4-line',
            'tone' => 'amber',
        ],
        [
            'key' => 'new',
            'label' => 'جديدة',
            'description' => 'منشآت أضيفت حديثاً أو بانتظار التصنيف.',
            'count' => $statusCounts['new'] ?? 0,
            'route' => route('pharmacies.index', ['status' => 'new']),
            'icon' => 'ri-sparkling-2-line',
            'tone' => 'cyan',
        ],
        [
            'key' => 'expired',
            'label' => 'منتهية',
            'description' => 'تراخيص تحتاج تجديداً أو معالجة عاجلة.',
            'count' => $statusCounts['expired'] ?? 0,
            'route' => route('pharmacies.index', ['status' => 'expired']),
            'icon' => 'ri-error-warning-line',
            'tone' => 'rose',
        ],
    ];

    $currentCard = collect($statusCards)->firstWhere('key', $currentStatus)
        ?? collect($statusCards)->firstWhere('key', null);

    $flaggedCount = $pharmacies->filter(fn ($pharmacy) => $pharmacy->violations_count > 0)->count();
@endphp

@push('styles')
<style>
    .pharmacy-page {
        --pharma-surface: var(--vz-secondary-bg);
        --pharma-surface-elevated: rgba(var(--vz-body-bg-rgb), 0.9);
        --pharma-surface-soft: rgba(var(--vz-primary-rgb), 0.08);
        --pharma-border: rgba(var(--vz-primary-rgb), 0.12);
        --pharma-border-strong: rgba(var(--vz-primary-rgb), 0.2);
        --pharma-text: var(--vz-body-color);
        --pharma-heading: var(--vz-heading-color);
        --pharma-muted: var(--vz-secondary-color);
        --pharma-primary: var(--vz-primary);
        --pharma-primary-rgb: var(--vz-primary-rgb);
        position: relative;
        padding: 1rem;
        border-radius: 32px;
        background:
            radial-gradient(circle at top right, rgba(var(--pharma-primary-rgb), 0.12), transparent 18rem),
            linear-gradient(180deg, rgba(var(--vz-secondary-bg-rgb), 0.96), rgba(var(--vz-body-bg-rgb), 0.98));
        border: 1px solid rgba(var(--vz-border-color-rgb), 0.85);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.65);
    }

    [data-bs-theme="dark"] .pharmacy-page,
    [data-layout-mode="dark"] .pharmacy-page {
        --pharma-surface-elevated: rgba(35, 39, 45, 0.9);
        --pharma-surface-soft: rgba(var(--vz-primary-rgb), 0.16);
        --pharma-border: rgba(var(--vz-primary-rgb), 0.18);
        --pharma-border-strong: rgba(var(--vz-primary-rgb), 0.28);
        background:
            radial-gradient(circle at top right, rgba(var(--vz-primary-rgb), 0.16), transparent 18rem),
            linear-gradient(180deg, rgba(35, 39, 45, 0.94), rgba(26, 30, 36, 0.98));
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.03);
    }

    .pharmacy-hero {
        position: relative;
        overflow: hidden;
        border: 0;
        border-radius: 28px;
        padding: 2rem;
        background:
            radial-gradient(circle at top left, rgba(255, 255, 255, 0.08), transparent 24rem),
            radial-gradient(circle at bottom right, rgba(var(--vz-info-rgb), 0.14), transparent 18rem),
            linear-gradient(135deg, rgba(var(--vz-primary-rgb), 0.94) 0%, rgba(var(--vz-primary-rgb), 0.82) 100%);
        color: #fff;
        box-shadow: 0 24px 52px rgba(var(--vz-primary-rgb), 0.24);
    }

    .pharmacy-hero::before,
    .pharmacy-hero::after {
        content: "";
        position: absolute;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        pointer-events: none;
    }

    .pharmacy-hero::before {
        width: 18rem;
        height: 18rem;
        inset-inline-start: -5rem;
        bottom: -10rem;
    }

    .pharmacy-hero::after {
        width: 12rem;
        height: 12rem;
        inset-inline-end: -2rem;
        top: -3rem;
    }

    .pharmacy-hero > * {
        position: relative;
        z-index: 1;
    }

    .pharmacy-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.45rem 0.85rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.03em;
    }

    .pharmacy-hero h1 {
        margin: 1rem 0 0.75rem;
        font-size: clamp(1.8rem, 4vw, 3rem);
        font-weight: 800;
        line-height: 1.15;
        color: #fff;
    }

    .pharmacy-hero p {
        max-width: 42rem;
        margin-bottom: 1.5rem;
        color: rgba(255, 255, 255, 0.82);
        font-size: 1rem;
    }

    .pharmacy-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.85rem;
    }

    .pharmacy-hero-actions .btn {
        border-radius: 999px;
        padding-inline: 1.1rem;
        font-weight: 700;
        box-shadow: none;
    }

    .pharmacy-hero-panel {
        height: 100%;
        border-radius: 24px;
        padding: 1.35rem;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.14);
    }

    .pharmacy-hero-panel .label {
        color: rgba(255, 255, 255, 0.74);
        font-size: 0.78rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .pharmacy-hero-panel .value {
        margin: 0.35rem 0 0;
        font-size: 2.4rem;
        font-weight: 800;
        line-height: 1;
    }

    .pharmacy-hero-panel .meta {
        color: rgba(255, 255, 255, 0.76);
        margin-top: 0.5rem;
    }

    .status-card {
        display: block;
        height: 100%;
        border-radius: 22px;
        padding: 1.2rem;
        background: linear-gradient(180deg, rgba(var(--vz-body-bg-rgb), 0.98), var(--pharma-surface-elevated));
        border: 1px solid var(--pharma-border);
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.06);
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        color: inherit;
    }

    .status-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 42px rgba(15, 23, 42, 0.1);
        color: inherit;
    }

    .status-card.active {
        border-color: var(--pharma-border-strong);
        box-shadow: 0 20px 40px rgba(var(--vz-primary-rgb), 0.14);
    }

    .status-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .status-card-icon {
        width: 3rem;
        height: 3rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        font-size: 1.25rem;
    }

    .status-card .count {
        font-size: 2rem;
        line-height: 1;
        font-weight: 800;
        color: var(--pharma-heading);
    }

    .status-card .label {
        display: block;
        margin-top: 0.45rem;
        font-size: 1rem;
        font-weight: 800;
        color: var(--pharma-heading);
    }

    .status-card .description {
        margin: 0.5rem 0 0;
        color: var(--pharma-muted);
        font-size: 0.9rem;
        line-height: 1.65;
    }

    .status-card.status-slate.active {
        background: linear-gradient(135deg, rgba(var(--vz-secondary-bg-rgb), 0.96), var(--pharma-surface-elevated));
    }

    .status-card.status-slate .status-card-icon {
        background: rgba(var(--vz-dark-rgb), 0.08);
        color: var(--vz-body-color);
    }

    .status-card.status-emerald.active {
        background: linear-gradient(135deg, rgba(var(--vz-success-rgb), 0.12), var(--pharma-surface-elevated));
    }

    .status-card.status-emerald .status-card-icon {
        background: rgba(var(--vz-success-rgb), 0.12);
        color: var(--vz-success);
    }

    .status-card.status-amber.active {
        background: linear-gradient(135deg, rgba(var(--vz-warning-rgb), 0.16), var(--pharma-surface-elevated));
    }

    .status-card.status-amber .status-card-icon {
        background: rgba(var(--vz-warning-rgb), 0.14);
        color: var(--vz-warning);
    }

    .status-card.status-cyan.active {
        background: linear-gradient(135deg, rgba(var(--vz-info-rgb), 0.14), var(--pharma-surface-elevated));
    }

    .status-card.status-cyan .status-card-icon {
        background: rgba(var(--vz-info-rgb), 0.12);
        color: var(--vz-info);
    }

    .status-card.status-rose.active {
        background: linear-gradient(135deg, rgba(var(--vz-danger-rgb), 0.14), var(--pharma-surface-elevated));
    }

    .status-card.status-rose .status-card-icon {
        background: rgba(var(--vz-danger-rgb), 0.12);
        color: var(--vz-danger);
    }

    .pharmacy-page-shell .card {
        border: 0;
        border-radius: 24px;
        background: var(--pharma-surface-elevated);
        box-shadow: 0 18px 42px rgba(15, 23, 42, 0.08);
    }

    .pharmacy-page-shell .card-header {
        padding: 1.35rem 1.35rem 1rem;
        background: linear-gradient(180deg, rgba(var(--vz-secondary-bg-rgb), 0.98), rgba(var(--vz-body-bg-rgb), 0.98));
        border-bottom: 1px solid rgba(var(--vz-border-color-rgb), 0.8);
    }

    .pharmacy-page-shell .card-body {
        padding: 1.2rem 1.35rem 1.35rem;
    }

    .pharmacy-page-shell .table {
        margin-bottom: 0;
    }

    .pharmacy-page-shell .table thead th {
        padding-block: 1rem;
        color: var(--pharma-muted);
        background: rgba(var(--vz-secondary-bg-rgb), 0.88);
        border-bottom-width: 1px;
    }

    .pharmacy-page-shell .table tbody td {
        padding-block: 1rem;
        border-color: rgba(var(--vz-border-color-rgb), 0.75);
        color: var(--pharma-text);
    }

    .pharmacy-page-shell .table tbody tr:hover {
        background: rgba(var(--vz-primary-rgb), 0.04);
    }

    .pharmacy-page-shell .table tbody td .fw-medium,
    .pharmacy-page-shell .table tbody td .fw-semibold {
        color: var(--pharma-heading);
    }

    .pharmacy-page-note {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.1rem;
        margin-top: 1rem;
        border-radius: 18px;
        background: linear-gradient(135deg, rgba(var(--vz-primary-rgb), 0.08), rgba(var(--vz-info-rgb), 0.08));
        color: var(--pharma-muted);
    }

    .pharmacy-page-note i {
        font-size: 1.1rem;
        color: var(--pharma-primary);
    }

    @media (max-width: 991.98px) {
        .pharmacy-hero {
            padding: 1.4rem;
        }

        .pharmacy-page {
            padding: 0.75rem;
            border-radius: 24px;
        }

        .pharmacy-hero-panel {
            margin-top: 1rem;
        }
    }
</style>
@endpush

@section('content')
<div class="pharmacy-page">
    <div class="card pharmacy-hero mb-4">
        <div class="row g-4 align-items-center">
            <div class="col-xl-8">
                <span class="pharmacy-eyebrow">
                    <i class="ri-hospital-line"></i>
                    الإدارة المركزية للصيدليات
                </span>
                <h1>{{ $currentCard['label'] }}</h1>
                <p>
                    واجهة متابعة سريعة للتراخيص والملاك والمخالفات. الشاشة الحالية تعرض
                    <strong>{{ number_format($pharmacies->count()) }}</strong>
                    صيدلية ضمن هذا التصنيف مع إبقاء إجراءات الإضافة والتعديل والعرض في نفس المسار.
                </p>

                <div class="pharmacy-hero-actions">
                    @can('add pharmacies')
                        <a href="javascript:void(0);" data-url="{{ route('pharmacies.create') }}"
                            data-title="إضافة صيدلية جديدة" class="btn btn-light open-offcanvas">
                            <i class="ri-add-line align-bottom me-1"></i>
                            إضافة منشأة
                        </a>
                    @endcan

                    <a href="{{ route('home') }}" class="btn btn-outline-light">
                        <i class="ri-line-chart-line align-bottom me-1"></i>
                        العودة للوحة الإحصائية
                    </a>

                    @can('view violations')
                        <a href="{{ route('violations.index') }}" class="btn btn-outline-light">
                            <i class="ri-shield-star-line align-bottom me-1"></i>
                            سجل المخالفات
                        </a>
                    @endcan
                </div>
            </div>

            <div class="col-xl-4">
                <div class="pharmacy-hero-panel">
                    <span class="label">Snapshot</span>
                    <p class="value">{{ number_format($flaggedCount) }}</p>
                    <div class="meta">صيدليات لديها مخالفات مسجلة داخل العرض الحالي.</div>

                    <hr class="border-white border-opacity-25 my-3">

                    <div class="d-flex justify-content-between align-items-center gap-3">
                        <div>
                            <span class="label">الحجم الكلي</span>
                            <div class="fs-4 fw-bold mt-1">{{ number_format($totalPharmacies) }}</div>
                        </div>
                        <div class="text-end">
                            <span class="label">الحالة المختارة</span>
                            <div class="fs-5 fw-bold mt-1">{{ $currentCard['label'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach ($statusCards as $statusCard)
            <div class="col-xxl col-xl-4 col-md-6">
                <a href="{{ $statusCard['route'] }}"
                    class="status-card status-{{ $statusCard['tone'] }} {{ $currentStatus === $statusCard['key'] || ($currentStatus === null && $statusCard['key'] === null) ? 'active' : '' }}">
                    <div class="status-card-top">
                        <div class="status-card-icon">
                            <i class="{{ $statusCard['icon'] }}"></i>
                        </div>
                        <span class="count">{{ number_format($statusCard['count']) }}</span>
                    </div>
                    <span class="label">{{ $statusCard['label'] }}</span>
                    <p class="description">{{ $statusCard['description'] }}</p>
                </a>
            </div>
        @endforeach
    </div>

    <div class="pharmacy-page-shell">
        @include('include.content')
    </div>

    <div class="pharmacy-page-note">
        <i class="ri-search-eye-line"></i>
        <span>البحث الفوري من الشريط العلوي يفلتر الجدول مباشرة حسب اسم الصيدلية أو المالك أو رقم الترخيص.</span>
    </div>
</div>
@endsection
