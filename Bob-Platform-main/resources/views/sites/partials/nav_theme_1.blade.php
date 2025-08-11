<section class="header-section-theme-1">
    <header class="text-white text-center py-3">
        <div class="container-fluid header-section-menu">
            <nav class="navbar navbar-expand-lg navbar-custom desktop">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="/assets/images/logo.svg" alt="logo">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="{{ route('sites.beach') }}">@lang("Beaches")</a>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="nav-link" href="#">@lang("Events")</a>
                        </li> -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('sites.business') }}">@lang("List your business")</a>
                        </li>
                    </ul>
                    @if(count($cart) > 0)
                    <div class="my-cart-menu">
                        <button class="btn-cart dropdown-toggle" type="button" id="dropdownCart" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <img src="/assets/images/cart-icon.png" alt="logo">
                            <p>@lang("My cart")</p>
                        </button>
                        <div class="dropdown-menu dropdown-cart" aria-labelledby="dropdownCart">
                            <h2>@lang("MY CART")</h2>
                            <hr>
                                <div class="bussiness-cart">
                                @foreach($cart as $item)
                                <div id="cart-item-{{ $item['umbrella_id'] }}" class="cart-item">
                                    <div class="name-and-date">
                                        <div class="name-of-bussiness">
                                        <h3>{{ $item['beach_name'] }}</h3>
                                        <img src="/assets/images/remove-icon-x.png" alt="" class="remove-item-btn" data-id="{{ $item['umbrella_id'] }}">
                                        </div>
                                    <p> {{ \Carbon\Carbon::createFromFormat('m/d/Y', explode(' - ', $item['date_range'])[0])->format('d M Y') }}</p>
                                    </div>
                                    <div class="umbrella-number-id">
                                    <h3>@lang("Çadra "){{ $item['umbrella_number'] }}</h3>
                                        <div class="no-of-beds">
                                        <p>@lang("Shtreter Plazhi")</p>
                                        <span>2</span>
                                        </div>
                                    </div>
                                    <div class="cost-of-umbrella">
                                    <p>@lang("Shtreter Plazhi")</p>
                                    <p>{{ number_format($item['price'], 0, '', ',') }}ALL</p>
                                </div>
                                <div class="cost-of-service">
                                    <!-- <p>@lang("Kostoja e sherbimit")</p>
                                    <p>150ALL</p> -->
                                    </div>
                                    <hr>
                                </div>
                                    @endforeach
                                    <div class="total-cost">
                                        <p>@lang("Total")</p>
                                        <p>{{ number_format($totalPrice, 0, '', ',') }} ALL </p>
                                    </div>
                                </div>
                            <div class="card-body price-item-section">
                                <a class="btn card-btn" href="{{ route('cart') }}">@lang("Book now")</a>
                            </div>
                        </div>
                    </div>
                    @endif
                    <!-- <div class="custom-weather">
                        <img src="/assets/images/weather-icon.svg" alt="weather">
                        <span>Tirana 28°C</span>
                    </div> -->
                    <div class="dropdown language-dropdown">

                        @include('sites.partials.language.dropdown')
                    </div>
                    @auth
                        @include('sites.partials.dropdown_menu')
                    @endauth

                    @guest
                        <a href="{{ route('auth.login') }}" class="btn btn-primary ms-3 login-header-button">@lang("Log in")</a>
                    @endguest
                </div>
            </nav>

            <!-- Mobile version -->
            <nav class="nav-mobile telephone">
                <div class="header-mobile container-fluid">
                    <div class="menu-of-mobile">
                        <a class="navbar-brand" href="{{ route('home') }}">
                            <img src="/assets/images/logo.svg" alt="logo">
                        </a>
                        <div class="dropdown language-dropdown" style="display: none;">

                            @include('sites.partials.language.dropdown')
                        </div>
                        @auth
                            @include('sites.partials.dropdown_menu')
                        @endauth
                        <div class="right-header user-logged-in">
                            <i class="fa-solid fa-user fa-user-mobile"></i>
                            <div class="hamburger-menu" id="hamburger-menu">
                                <span class="line"></span>
                                <span class="line"></span>
                                <span class="line"></span>
                            </div>
                        </div>
                    </div>
                    <ul class="dropdown-menu-mobile" id="menu-user-interface">
                        <li class="nav-item">
                            <a class="mobile-menu" aria-current="page" href="{{ route('sites.beach') }}">@lang("Beaches")</a>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="mobile-menu" href="#">@lang("Events")</a>
                        </li> -->
                        <li class="nav-item">
                            <a class="mobile-menu" href="{{ route('sites.business') }}">@lang("List your business")</a>
                        </li>
                        <hr class="separate-line">
                        <li class="nav-item">
                            <a class="mobile-menu-under" aria-current="page" href="{{ route('sites.beach') }}">@lang("About us")</a>
                        </li>
                        <li class="nav-item">
                            <a class="mobile-menu-under" href="{{ route('sites.business') }}">@lang("List your business")</a>
                        </li>
                        <li class="nav-item">
                            <a class="mobile-menu-under" href="#">@lang("Terns & Conditions")</a>
                        </li>
                    </ul>
                    <div class="header-open-bottom">
                        @guest
                        <a href="{{ route('auth.login') }}" class="login-header-button">@lang("Log in")</a>
                        @endguest
                        <p>©2024 BOB.<br>@lang("All rights reserved.")</p>
                    </div>
                    <!-- <div class="custom-weather">
                        <img src="/assets/images/weather-icon.svg" alt="weather">
                        <span>Tirana 28°C</span>
                    </div> -->
                </div>
            </nav>
        </div>
    </header>

</section>
