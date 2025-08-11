<header class="top-header">
    <nav class="navbar navbar-expand align-items-center gap-4">
        <div class="btn-toggle">
            <a href="javascript:;"><i class="material-icons-outlined">menu</i></a>
        </div>
        <div class="search-bar flex-grow-1">
            <div class="position-relative">
                <input class="form-control rounded-5 px-5 search-control d-lg-block d-none" type="text"
                    placeholder="Search">
                <span
                    class="material-icons-outlined position-absolute d-lg-block d-none ms-3 translate-middle-y start-0 top-50">search</span>
                <span
                    class="material-icons-outlined position-absolute me-3 translate-middle-y end-0 top-50 search-close">close</span>
                <div class="search-popup p-3">
                    <div class="card rounded-4 overflow-hidden">
                        <div class="card-header d-lg-none">
                            <div class="position-relative">
                                <input class="form-control rounded-5 px-5 mobile-search-control" type="text"
                                    placeholder="Search">
                                <span
                                    class="material-icons-outlined position-absolute ms-3 translate-middle-y start-0 top-50">search</span>
                                <span
                                    class="material-icons-outlined position-absolute me-3 translate-middle-y end-0 top-50 mobile-search-close">close</span>
                            </div>
                        </div>
                        <div class="card-body search-content">
                            <p class="search-title">Recent Searches</p>
                            <div class="d-flex align-items-start flex-wrap gap-2 kewords-wrapper">
                                <a href="javascript:;" class="kewords"><span>Test 1</span><i
                                        class="material-icons-outlined fs-6">search</i></a>
                                <a href="javascript:;" class="kewords"><span>test 2</span><i
                                        class="material-icons-outlined fs-6">search</i></a>
                                <a href="javascript:;" class="kewords"><span>test 2</span><i
                                        class="material-icons-outlined fs-6">search</i></a>
                                <a href="javascript:;" class="kewords"><span>test 2</span><i
                                        class="material-icons-outlined fs-6">search</i></a>
                                <a href="javascript:;" class="kewords"><span>test 2</span><i
                                        class="material-icons-outlined fs-6">search</i></a>
                                <a href="javascript:;" class="kewords"><span>test 2</span><i
                                        class="material-icons-outlined fs-6">search</i></a>
                                <a href="javascript:;" class="kewords"><span>test 2</span><i
                                        class="material-icons-outlined fs-6">search</i></a>
                            </div>
                            <hr>
                            <p class="search-title">Tutorials</p>
                            <div class="search-list d-flex flex-column gap-2">
                                <div class="search-list-item d-flex align-items-center gap-3">
                                    <div class="list-icon">
                                        <i class="material-icons-outlined fs-5">play_circle</i>
                                    </div>
                                    <div class="">
                                        <h5 class="mb-0 search-list-title ">Wordpress Tutorials</h5>
                                    </div>
                                </div>
                                <div class="search-list-item d-flex align-items-center gap-3">
                                    <div class="list-icon">
                                        <i class="material-icons-outlined fs-5">shopping_basket</i>
                                    </div>
                                    <div class="">
                                        <h5 class="mb-0 search-list-title">eCommerce Website Tutorials</h5>
                                    </div>
                                </div>

                                <div class="search-list-item d-flex align-items-center gap-3">
                                    <div class="list-icon">
                                        <i class="material-icons-outlined fs-5">laptop</i>
                                    </div>
                                    <div class="">
                                        <h5 class="mb-0 search-list-title">Responsive Design</h5>
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <p class="search-title">Members</p>

                            <div class="search-list d-flex flex-column gap-2">
                                <div class="search-list-item d-flex align-items-center gap-3">
                                    <div class="memmber-img">
                                        <img src="https://placehold.co/110x110/png" width="32" height="32"
                                            class="rounded-circle" alt="">
                                    </div>
                                    <div class="">
                                        <h5 class="mb-0 search-list-title ">Andrew Stark</h5>
                                    </div>
                                </div>

                                <div class="search-list-item d-flex align-items-center gap-3">
                                    <div class="memmber-img">
                                        <img src="https://placehold.co/110x110/png" width="32" height="32"
                                            class="rounded-circle" alt="">
                                    </div>
                                    <div class="">
                                        <h5 class="mb-0 search-list-title ">Snetro Jhonia</h5>
                                    </div>
                                </div>

                                <div class="search-list-item d-flex align-items-center gap-3">
                                    <div class="memmber-img">
                                        <img src="https://placehold.co/110x110/png" width="32" height="32"
                                            class="rounded-circle" alt="">
                                    </div>
                                    <div class="">
                                        <h5 class="mb-0 search-list-title">Michle Clark</h5>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="card-footer text-center bg-transparent">
                            <a href="javascript:;" class="btn w-100">See All Search Results</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <ul class="navbar-nav gap-1 nav-right-links align-items-center">
            <li class="nav-item d-lg-none mobile-search-btn">
                <a class="nav-link" href="javascript:;"><i class="material-icons-outlined">search</i></a>
            </li>



            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="javascript:;"
                    data-bs-toggle="dropdown">
                    @if (app()->getLocale() == 'al')
                        <img src="/assets/images/albania-flag.svg" width="35" alt="Albania Flag">
                    @else
                        <img src="/assets/images/flag/usa-flag.svg" width="26" alt="USA Flag">
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end">

                    <li><a class="dropdown-item d-flex align-items-center py-2"
                            onclick="event.preventDefault(); document.getElementById('change-locale-al').submit();"
                            href="javascript:;"><img src="/assets/images/albania-flag.svg" width="26"
                                alt=""><span class="ms-2">Albania</span></a>

                        <form id="change-locale-al" action="{{ route('sites.language.change') }}" method="POST"
                            style="display: none;">
                            @csrf
                            <input type="hidden" name="lang" value="al">
                        </form>
                    </li>

                    <li><a class="dropdown-item d-flex align-items-center py-2"
                            onclick="event.preventDefault(); document.getElementById('change-locale-en').submit();"
                            href="javascript:;"><img src="/assets/images/flag/usa-flag.svg" width="21"
                                alt=""><span class="ms-2">English</span></a>

                        <form id="change-locale-en" action="{{ route('sites.language.change') }}" method="POST"
                            style="display: none;">
                            @csrf
                            <input type="hidden" name="lang" value="en">
                        </form>
                    </li>



                </ul>
            </li>

            @include('admin.layouts.partials.notifications')
            <li class="nav-item dropdown">
                <a href="javascrpt:;" class="dropdown-toggle dropdown-toggle-nocaret" data-bs-toggle="dropdown">
                    <img src="{{ asset('assets/images/staff.png') }}" class="rounded-circle p-1 border"
                        width="37" height="37" alt="">
                </a>
                <div class="dropdown-menu dropdown-user dropdown-menu-end shadow">
                    <a class="dropdown-item  gap-2 py-2" href="javascript:;">
                        <div class="text-center">
                            <img src="{{ asset('assets/images/staff.png') }}" class="rounded-circle p-1 shadow mb-3"
                                width="40" height="40" alt="">
                            <h6 class="user-name mb-0 fw-bold">{{ userData()->full_name }}</h6>
                        </div>
                    </a>
                    <hr class="dropdown-divider">
                    <a class="dropdown-item d-flex align-items-center gap-2 py-2"
                        href="{{ route('admin.dashboard.profile') }}"><i
                            class="material-icons-outlined">person_outline</i>Profile</a>


                    <hr class="dropdown-divider">
                    <form id="logout-form" action="{{ route('auth.logout') }}" method="POST"class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item d-flex align-items-center gap-2 py-2"> <i
                                class="material-icons-outlined">power_settings_new</i>Dil</button>
                    </form>
                </div>
            </li>
        </ul>

    </nav>
</header>
