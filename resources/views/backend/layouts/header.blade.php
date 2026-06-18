        <header class="header-area">
            <div class="sidebar-header">
                <a href="{{ route('backend.dashboard') }}" class="header-logo-icon">
                    @if (get_setting('front_favicon'))
                        <img src="{{ asset('assets/logo/' . get_setting('front_favicon')) }}" alt="header-logo-icon">
                    @else
                        <img src="{{ asset('backend/images/bg/title-loog.svg') }}" alt="header-logo-icon">
                    @endif
                </a>
                <a href="{{ route('backend.dashboard') }}" class="header-logo">
                    @if (get_setting('admin_logo'))
                        <img src="{{ asset('assets/logo/' . get_setting('admin_logo')) }}" alt="admin-logo"
                            height="30">
                    @else
                        <img src="{{ asset('backend/logo.svg') }}" alt="header-logo" height="30">
                    @endif
                </a>

                <img src="{{ asset('backend/images/icons/sidebar.svg') }}" class="sidebar-toggle-button"
                    alt="sidebar-toggle-button">
            </div>
            <div class="main-conent-header">
                <div class="breadcrumb-area">
                    <h5>{{ translate('Dashboard') }}</h5>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">{{ translate('Home') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $page_title ?? '' }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </header>
