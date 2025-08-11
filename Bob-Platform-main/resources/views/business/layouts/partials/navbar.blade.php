<nav class="navbar navbar-expand-lg navbar-light desktop">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('business.home') }}">
            <img src="{{ asset('assets/images/manager-logo.png') }}" alt="dashboard-logo">
        </a>
        <form class="mx-auto ms-5 search-header">
            <div class="input-group">
                <span class="input-group-text" id="basic-addon1"><i class="fas fa-search"></i></span>
                <input type="text" class="form-control" placeholder="Type here ..." aria-label="Username"
                    aria-describedby="basic-addon1">
            </div>
        </form>

        <div class="d-flex align-items-center">
            @include('business.layouts.partials.notifications')
            <!-- <span>{{ userData()->full_name }}</span> -->
            <div class="dropdown user-logged-in">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">

                    <i class="fas fa-bars"></i>
                    <span class="name-business">{{ strtoupper(substr(userData()->full_name, 0, 1)) }}</span>
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown" id="menu-business">
                    <li>
                        <i class="fa-solid fa-user"></i>
                        <a class="dropdown-item" href="{{ route('business.profile.index') }}">@lang("My account")</a>
                    </li>
                    <li>
                        <img src="/assets/images/business/change-password.png" alt="password">
                        <a class="dropdown-item" href="{{ route('business.profile.password') }}">@lang("Change Password")</a>
                    </li>
                    <hr>
                    <li>
                        <form id="logout-form" action="{{ route('auth.logout') }}" method="POST">
                            @csrf
                            <img src="/assets/images/logout.png" alt="logout">
                            <button type="submit" class="dropdown-item btn btn-link"
                                style="border: none; background: none;">@lang("Log out")</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
</nav>


<!-- Mobile navbar -->
<nav class="nav-mobile telephone">
    <div class="header-mobile container-fluid">
        <div class="menu-of-mobile">
            <a class="navbar-brand" href="{{ route('business.home') }}">
                <img src="{{ asset('assets/images/manager-logo.png') }}" alt="dashboard-logo" id="logo-mob">
            </a>
            <div class="right-header user-logged-in">
                <div class="hamburger-menu" id="hamburger-menu">
                    <span class="line"></span>
                    <span class="line"></span>
                    <span class="line"></span>
                </div>
                <span class="name-business">{{ strtoupper(substr(userData()->full_name, 0, 1)) }}</span>
            </div>
        </div>
        <ul class="dropdown-menu-mobile" id="menu-business-sidebar">
            <li>
                <a class="mobile-menu" href="{{ route('business.profile.index') }}">@lang("My account")</a>
                <i class="fa-solid fa-user"></i>
            </li>
            <li>
                <a class="mobile-menu" href="{{ route('business.home') }}">@lang("Dashboard")</a>
                <img src="{{ asset('assets/images/dashboard.png') }}" alt="dashboard">
            </li>
            <li>
                <a class="mobile-menu" href="{{ route('business.business') }}">@lang("Business")</a>
                <img src="{{ asset('assets/images/business/team.png') }}" alt="business">
            </li>
            <li>
                <a class="mobile-menu" href="{{ route('business.reservations') }}">@lang("Booking")</a>
                <img src="{{ asset('assets/images/clarity_calendar-line.png') }}" alt="calendar">
            </li>
            <li>
                <a class="mobile-menu" href="{{ route('business.cashbox') }}">@lang("Case")</a>
                <img src="{{ asset('assets/images/kasa.png') }}" alt="kasa">
            </li>
            <li>
                <a class="mobile-menu" href="{{ route('business.statistics') }}">@lang("Statistics")</a>
                <img src="{{ asset('assets/images/statistic.png') }}" alt="statistic">
            </li>
            <li>
                <a class="mobile-menu" href="{{ route('business.staff') }}">@lang("Staff")</a>
                <img src="{{ asset('assets/images/staff.png') }}" alt="staff">
            </li>
            <li>
                <a class="mobile-menu" href="{{ route('business.profile.password') }}">@lang("Change Password")</a>
                <img src="/assets/images/business/change-password.png" alt="password">
            </li>
        </ul>
        <div class="header-open-bottom">
            <form id="logout-form" action="{{ route('auth.logout') }}" method="POST">
                @csrf
                <img src="/assets/images/logout.png" alt="logout">
                <button type="submit" class="btn btn-link mobile-menu"
                    style="border: none; background: none;">@lang("Log out")</button>
            </form>
            <p>©2024 BOB.<br>@lang("All rights reserved.")</p>
        </div>
    </div>
</nav>
