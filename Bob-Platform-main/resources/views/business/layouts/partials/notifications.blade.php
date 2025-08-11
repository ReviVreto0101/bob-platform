<div class="dropdown" id="notification-business">


    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownNotf" role="button" data-bs-toggle="dropdown"
        aria-expanded="true">
        <img src="{{ asset('assets/images/bell.png') }}" alt="bell"> <span class=""
            style="color: red">{{ $notificationsCount }}</span>
    </a>
    <ul class="dropdown-menu" aria-labelledby="navbarDropdownNotf">
        @forelse ($notifications as $item)
            <li><a class="dropdown-item" href="{{ $item->click_url }}">{{ $item->title }}</a></li>
            <li>
                <hr class="dropdown-divider">
            </li>
        @empty
            <li>
                <a class="dropdown-item">
                    <span>@lang("There is none notifications")</a></span>
            </li>
        @endforelse


    </ul>
</div>
