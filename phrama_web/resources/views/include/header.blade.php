<header id="page-topbar">
    <div class="layout-width">
        <div class="navbar-header">
            <div class="d-flex">
                <!-- LOGO -->
                <div class="navbar-brand-box horizontal-logo">
                    <a href="{{ route('home') }}" class="logo logo-dark">
                        <span class="logo-sm"><i class="ri-capsule-fill fs-22 text-primary"></i></span>
                        <span class="logo-lg"><span style="font-size: 1.3rem; font-weight: 700; color: #405189;"><i
                                    class="ri-capsule-fill me-1"></i>صيدلي</span></span>
                    </a>
                    <a href="{{ route('home') }}" class="logo logo-light">
                        <span class="logo-sm"><i class="ri-capsule-fill fs-22 text-info"></i></span>
                        <span class="logo-lg"><span style="font-size: 1.3rem; font-weight: 700; color: #fff;"><i
                                    class="ri-capsule-fill me-1"></i>صيدلي</span></span>
                    </a>
                </div>

                <button type="button"
                    class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger material-shadow-none"
                    id="topnav-hamburger-icon">
                    <span class="hamburger-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>

                <!-- App Search (Instant) -->
                <div class="app-search d-none d-md-block">
                    <div class="position-relative">
                        <input type="text" class="form-control"
                            placeholder="ابحث باسم الصيدلية، المالك، أو رقم الترخيص..." autocomplete="off"
                            id="header-search-input">
                        <span class="mdi mdi-magnify search-widget-icon"></span>
                        <span class="mdi mdi-close-circle search-widget-icon search-widget-icon-close d-none"
                            id="search-close-btn" style="cursor: pointer; pointer-events: auto; z-index: 10;"></span>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center">

                <!-- بحث الجوال -->
                <div class="dropdown d-md-none topbar-head-dropdown header-item">
                    <button type="button"
                        class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle"
                        id="page-header-search-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="false">
                        <i class="bx bx-search fs-22"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                        aria-labelledby="page-header-search-dropdown">
                        <form action="{{ route('pharmacies.index') }}" method="GET" class="p-3">
                            <div class="form-group m-0">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="ابحث..."
                                        value="{{ request('search') }}">
                                    @if(request('status'))
                                    <input type="hidden" name="status" value="{{ request('status') }}">
                                    @endif
                                    <button class="btn btn-primary" type="submit"><i
                                            class="mdi mdi-magnify"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ملء الشاشة -->
                <div class="ms-1 header-item d-none d-sm-flex">
                    <button type="button"
                        class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle"
                        data-toggle="fullscreen">
                        <i class='bx bx-fullscreen fs-22'></i>
                    </button>
                </div>

                <!-- الوضع الليلي / النهار -->
                <div class="ms-1 header-item d-none d-sm-flex">
                    <button type="button"
                        class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle light-dark-mode">
                        <i class='bx bx-moon fs-22'></i>
                    </button>
                </div>

                <!-- قائمة المستخدم -->
                <div class="dropdown ms-sm-3 header-item topbar-user">
                    <button type="button" class="btn material-shadow-none" id="page-header-user-dropdown"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="d-flex align-items-center">
                            <div class="avatar-xs">
                                <div class="avatar-title rounded-circle bg-primary text-white fs-16">
                                    {{ Auth::check() ? mb_substr(Auth::user()->name, 0, 1) : '?' }}
                                </div>
                            </div>
                            <span class="text-start ms-xl-2">
                                <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">
                                    {{ Auth::check() ? Auth::user()->name : 'زائر' }}
                                </span>
                                <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text">
                                    {{ Auth::check() ? Auth::user()->email : '' }}
                                </span>
                            </span>
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <h6 class="dropdown-header">مرحباً {{ Auth::check() ? Auth::user()->name : 'زائر' }}!</h6>
                        <a class="dropdown-item" href="{{ route('home') }}">
                            <i class="mdi mdi-view-dashboard text-muted fs-16 align-middle me-1"></i>
                            <span class="align-middle">لوحة التحكم</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
