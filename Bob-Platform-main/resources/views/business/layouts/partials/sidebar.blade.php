<div id="body-pd">
    <div class="l-navbar" id="nav-bar">
        <nav class="nav">
            <div class="nav_list" id="nav-list">
                <a href="{{ route('business.home') }}" class="nav_link active">
                    <img src="{{ asset('assets/images/dashboard.png') }}" alt="dashboard">
                    <span class="nav_name">Dashboard</span>
                </a>
                @can('check_bussines_accessibility', 'business.business')
                    <a href="{{ route('business.business') }}" class="nav_link">
                        <img src="{{ asset('assets/images/business/team.png') }}" alt="business">
                        <span class="nav_name">@lang("Business")</span>
                    </a>
                @endcan
                @can('check_bussines_accessibility', 'business.beachBar')
                    {!! beach() !!}
                @endcan
                @can('check_bussines_accessibility', 'business.reservations')
                    <a href="{{ route('business.reservations') }}" class="nav_link">
                        <img src="{{ asset('assets/images/clarity_calendar-line.png') }}" alt="calendar">
                        <span class="nav_name">@lang("Booking")</span>
                    </a>
                @endcan
                @can('check_bussines_accessibility', 'business.cashbox')
                    <a href="{{ route('business.cashbox') }}" class="nav_link">
                        <img src="{{ asset('assets/images/kasa.png') }}" alt="kasa">
                        <span class="nav_name">@lang("Case")</span>
                    </a>
                @endcan
                @can('check_bussines_accessibility', 'business.statistics')
                    <a href="{{ route('business.statistics') }}" class="nav_link">
                        <img src="{{ asset('assets/images/statistic.png') }}" alt="statistic">
                        <span class="nav_name">@lang("Statistics")</span>
                    </a>
                @endcan
                @can('check_bussines_accessibility', 'business.staff')
                    <a href="{{ route('business.staff') }}" class="nav_link">
                        <img src="{{ asset('assets/images/staff.png') }}" alt="staff">
                        <span class="nav_name">@lang("Staff")</span>
                    </a>
                @endcan
            </div>
        </nav>
    </div>
