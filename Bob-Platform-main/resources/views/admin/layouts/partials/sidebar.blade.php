<aside class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div class="logo-icon">
            <img src="{{ asset('/assets/images/logo-black.svg') }}" class="logo-img" alt="Logo">
        </div>

        <div class="sidebar-close">
            <span class="material-icons-outlined">close</span>
        </div>
    </div>
    <div class="sidebar-nav">

        <ul class="metismenu" id="sidenav">
            <li class="{{ menuActive('admin.admin.*', 2) }}">
                <a href="{{ route('admin.dashboard.home') }}">
                    <div class="parent-icon"><i class="material-icons-outlined">home</i></div>
                    <div class="menu-title">@lang('Dashboard')</div>
                </a>
            </li>

            <li>
                <a class="has-arrow" href="javascript:;">
                    <div class="parent-icon"><i class="material-icons-outlined">people</i>
                    </div>
                    <div class="menu-title mm-show">@lang('Users')</div>
                </a>
                <ul class="{{ menuActive('admin.users.*', 1) }}">
                    @can('check_accessibility', 'admin.users.all')
                        <li class="{{ menuActive('admin.users.*', 2) }}"><a href="{{ route('admin.users.all') }}"><i
                                    class="material-icons-outlined">arrow_right</i>@lang('All Users')</a>
                        @endcan

                    </li>
                    @can('check_accessibility', 'admin.roles.all')
                        <li class="{{ menuActive('admin.roles.*', 2) }}"><a href="{{ route('admin.roles.all') }}"><i
                                    class="material-icons-outlined">arrow_right</i>@lang('Roles & Permission')</a>
                        </li>
                    @endcan
                </ul>

            </li>

            <li>
                <a class="has-arrow" href="javascript:;">
                    <div class="parent-icon"><i class="material-icons-outlined">domain</i>
                    </div>
                    <div class="menu-title mm-show">@lang('Businesses')</div>
                </a>
                <ul class="{{ menuActive('admin.applications.*', 1) }}">
                    @can('check_accessibility', 'admin.applications.all')
                        <li class="{{ menuActive('admin.applications.*', 2) }}"><a
                                href="{{ route('admin.applications.all') }}"><i
                                    class="material-icons-outlined">arrow_right</i>@lang('Business Applications')</a>
                        @endcan

                    </li>
                    @can('check_accessibility', 'admin.businesses.all')
                        <li class="{{ menuActive('admin.businesses.*', 2) }}"><a
                                href="{{ route('admin.businesses.all') }}"><i
                                    class="material-icons-outlined">arrow_right</i>@lang('All Businesses')</a>
                        </li>
                    @endcan
                </ul>

            </li>
            @can('check_accessibility', 'admin.reservations.all')
                <li class="{{ menuActive('admin.reservations.*', 2) }}">
                    <a href="{{ route('admin.reservations.all') }}">
                        <div class="parent-icon"><i class="material-icons-outlined">calendar_today</i></div>
                        <div class="menu-title">@lang('Reservations')</div>
                    </a>
                </li>
            @endcan
            @can('check_accessibility', 'admin.beaches.all')
                <li class="{{ menuActive('admin.beaches.*', 2) }}">
                    <a href="{{ route('admin.beaches.all') }}">
                        <div class="parent-icon"><i class="material-icons-outlined">check_box_outline_blank</i></div>
                        <div class="menu-title">@lang('Beaches')</div>
                    </a>
                </li>
            @endcan
            @can('check_accessibility', 'admin.invoices.all')
            <li class="{{ menuActive('admin.invoices.*', 2) }}">
                <a href="{{ route('admin.invoices.all') }}">
                    <div class="parent-icon"><i class="material-icons-outlined">picture_as_pdf</i></div>
                    <div class="menu-title">@lang('Invoices')</div>
                </a>
            </li>
        @endcan
            @can('check_accessibility', 'admin.services.all')
                <li class="{{ menuActive('admin.services.*', 2) }}">
                    <a href="{{ route('admin.services.all') }}">
                        <div class="parent-icon"><i class="material-icons-outlined">folder</i></div>
                        <div class="menu-title">@lang('Services')</div>
                    </a>
                </li>
            @endcan
            @can('check_accessibility', 'admin.languages.all')
                <li class="{{ menuActive('admin.languages.*', 2) }}">
                    <a href="{{ route('admin.languages.all') }}">
                        <div class="parent-icon"><i class="material-icons-outlined">language</i></div>
                        <div class="menu-title">@lang('Languages')</div>
                    </a>
                </li>
            @endcan

            @can('check_accessibility', 'admin.faqs.all')
                <li class="{{ menuActive('admin.faqs.*', 2) }}">
                    <a href="{{ route('admin.faqs.all') }}">
                        <div class="parent-icon"><i class="material-icons-outlined">info</i></div>
                        <div class="menu-title">@lang('FAQs')</div>
                    </a>
                </li>
            @endcan

        </ul>
    </div>
</aside>
