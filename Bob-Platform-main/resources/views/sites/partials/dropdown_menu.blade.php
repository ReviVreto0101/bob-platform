<div class="dropdown language-dropdown user-logged-in">
    <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
        aria-expanded="false">
        <i class="fa fa-bars" aria-hidden="true"></i>

        <span>{{ strtoupper(substr(userData()->full_name, 0, 1)) }}</span>


    </button>

    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
        @if (userData()->inRole('user'))
            <li><a class="dropdown-item" href="{{ route('user.profile') }}">@lang("My account")</a></li>
            <li><a class="dropdown-item" href="{{ route('user.myreservation') }}">@lang("My Reservations")</a></li>
            <li><a class="dropdown-item" href="{{ route('user.favorites') }}">@lang("Favorites")</a></li>
            <li><a class="dropdown-item" href="{{ route('user.myevaluation') }}">@lang("My Ratings")</a></li>
            <li><a class="dropdown-item" href="/business">@lang("List the business")</a></li>
            <li><a class="dropdown-item" href="{{ route('user.faq') }}">@lang("FAQs")</a></li>
            <hr>
        @elseif(userData()->inRole('business'))
            <li><a class="dropdown-item" href="{{ route('business.home') }}">@lang("Dashboard")</a></li>
        @elseif(userData()->inRole('admin'))
            <li><a class="dropdown-item" href="{{ route('admin.dashboard.home') }}">@lang("Dashboard")</a></li>
        @endif
        <li class="dropdown-item">
            <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" class="d-inline">
                @csrf

                <button type="submit" class="dropdown-item btn btn-link"
                    style="padding: 0; border: none; background: none;">@lang("Log out")<img
                        src="/assets/images/symbol-logout.png" alt="logout"></button>
            </form>
        </li>
    </ul>

</div>
