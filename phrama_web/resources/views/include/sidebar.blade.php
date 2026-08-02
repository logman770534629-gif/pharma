<div class="app-menu navbar-menu">
    <div class="navbar-brand-box">
        <a href="{{ route('home') }}" class="logo logo-dark sidebar-brand">
            <span class="logo-sm sidebar-brand-sm">
                <span class="sidebar-brand-mark">
                    <i class="ri-capsule-fill"></i>
                </span>
            </span>
            <span class="logo-lg sidebar-brand-lg">
                <span class="sidebar-brand-mark">
                    <i class="ri-capsule-fill"></i>
                </span>
                <span class="sidebar-brand-copy">
                    <strong>صيدلي</strong>
                    <small>إدارة الصيدليات والرقابة</small>
                </span>
            </span>
        </a>
        <a href="{{ route('home') }}" class="logo logo-light sidebar-brand">
            <span class="logo-sm sidebar-brand-sm">
                <span class="sidebar-brand-mark">
                    <i class="ri-capsule-fill"></i>
                </span>
            </span>
            <span class="logo-lg sidebar-brand-lg">
                <span class="sidebar-brand-mark">
                    <i class="ri-capsule-fill"></i>
                </span>
                <span class="sidebar-brand-copy">
                    <strong>صيدلي</strong>
                    <small>إدارة الصيدليات والرقابة</small>
                </span>
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu"></div>

            <ul class="navbar-nav" id="navbar-nav">

                {{-- ======== الرئيسية ======== --}}
                <li class="menu-title"><span>الرئيسية</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->routeIs('home') || request()->routeIs('app') ? 'active' : '' }}"
                        href="{{ route('home') }}">
                        <i class="ri-dashboard-fill"></i> <span>اللوحة الإحصائية</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->routeIs('pharmacies.index') ? 'active' : '' }}"
                        href="{{ route('pharmacies.index') }}">
                        <i class="ri-store-2-fill text-primary"></i> <span>سجل الإدارة المركزية</span>
                    </a>
                </li>

                @can('view violations')
                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->routeIs('violations.index') ? 'active' : '' }}"
                        href="{{ route('violations.index') }}">
                        <i class="ri-shield-star-fill text-danger"></i> <span>سجل المخالفات المركزية</span>
                    </a>
                </li>
                @endcan

                {{-- ======== فرز حسب الحالة ======== --}}
                <li class="menu-title"><span>فرز حسب الحالة</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link {{ !request('status') ? 'active' : '' }}"
                        href="{{ route('pharmacies.index') }}">
                        <i class="ri-list-check text-secondary"></i>
                        <span>الكل</span>
                        <span class="badge bg-secondary-subtle text-secondary ms-auto">{{ isset($pharmacies) ?
                            $pharmacies->count() : '-' }}</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link {{ request('status') == 'active' ? 'active' : '' }}"
                        href="{{ route('pharmacies.index', ['status' => 'active']) }}">
                        <i class="ri-checkbox-circle-line text-success"></i>
                        <span>مرخصة</span>
                        @if(isset($statusCounts['active']))
                        <span class="badge bg-success-subtle text-success ms-auto">{{ $statusCounts['active'] }}</span>
                        @endif
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link {{ request('status') == 'pending' ? 'active' : '' }}"
                        href="{{ route('pharmacies.index', ['status' => 'pending']) }}">
                        <i class="ri-time-line text-warning"></i>
                        <span>قيد المعاملة</span>
                        @if(isset($statusCounts['pending']))
                        <span class="badge bg-warning-subtle text-warning ms-auto">{{ $statusCounts['pending'] }}</span>
                        @endif
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link {{ request('status') == 'new' ? 'active' : '' }}"
                        href="{{ route('pharmacies.index', ['status' => 'new']) }}">
                        <i class="ri-add-circle-line text-info"></i>
                        <span>جديدة</span>
                        @if(isset($statusCounts['new']))
                        <span class="badge bg-info-subtle text-info ms-auto">{{ $statusCounts['new'] }}</span>
                        @endif
                    </a>
                </li>

                {{-- ======== إجراءات سريعة ======== --}}
                <li class="menu-title"><span>إجراءات سريعة</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link open-offcanvas" href="javascript:void(0);"
                        data-url="{{ route('pharmacies.create') }}" data-title="إضافة صيدلية جديدة">
                        <i class="ri-add-line text-primary"></i> <span>إضافة منشأة جديدة</span>
                    </a>
                </li>

                @can('add violations')
                <li class="nav-item">
                    <a class="nav-link menu-link open-offcanvas" href="javascript:void(0);"
                        data-url="{{ route('violations.create') }}" data-title="تسجيل مخالفة سريعة">
                        <i class="ri-error-warning-line text-warning"></i> <span>تسجيل مخالفة</span>
                    </a>
                </li>
                @endcan

                @auth
                {{-- ======== الحساب ======== --}}
                <li class="menu-title"><span>الحساب</span></li>
                @role('super-admin')
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('users.index') }}">
                        <i class="ri-user-settings-line text-info"></i> <span>إدارة المستخدمين</span>
                    </a>
                </li>
                @endrole
                @endauth

            </ul>
        </div>
    </div>
    <div class="sidebar-background"></div>
</div>
