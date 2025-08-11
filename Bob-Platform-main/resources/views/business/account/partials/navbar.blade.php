<ul class="nav nav-tabs" id="userInfoTab" role="tablist">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('user.profile') ? 'active' : '' }}" id="profile-tab" href="{{ route('user.profile') }}">Profili im</a>
    </li>
    <!-- <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('business.beachBar') ? 'active' : '' }}" id="account-tab" href="{{ route('business.beachBar') }}" role="tab">Beach Bar</a>
    </li> -->
</ul>
