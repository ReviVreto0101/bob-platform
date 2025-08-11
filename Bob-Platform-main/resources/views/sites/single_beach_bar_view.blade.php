@extends('sites.layouts.master')

@section('title', 'BOB' . ' - ' . $beachBar->name)

@section('navbar')
    @include('sites.partials.nav_theme_2')
@endsection
@section('content')
    <style>
        /* Custom styles for the daterangepicker */

        .daterangepicker {
            width: 752px;
            height: 470px;
            left: 660px !important;
            border-radius: 9px;
            border: 1px solid #c8c8c8;
            background-color: #fff;
            border: none;
            box-shadow: 0px 16px 23.5px 0px rgba(0, 0, 0, 0.15);
        }

        .daterangepicker .drp-calendar {
            max-width: 372px;
        }

        .daterangepicker .drp-calendar.left {
            padding-top: 50px;
            padding-bottom: 27px;
            padding-left: 28px;
        }

        .daterangepicker .drp-calendar.right {
            padding-top: 50px;
            padding-bottom: 27px;
            padding-right: 28px;
        }


        .daterangepicker .calendar-table table {
            width: 372px;
            height: 222px;
            max-width: 100%;
        }

        .daterangepicker .calendar-table th,
        .daterangepicker .calendar-table td {
            width: 37px;
            height: 37px;
        }

        .daterangepicker td.active,
        .daterangepicker td.active:hover {
            background: #1294f2;
        }


        /** Start Remove icon::before */
        .daterangepicker.opensright:before {
            left: 0;
        }

        .daterangepicker:before {
            top: 0;
            border: 0;
        }

        .daterangepicker:before,
        .daterangepicker:after {
            position: relative;
        }

        /** End Remove icon::before */

        /* Style for the month and year line (month header) */
        .daterangepicker .drp-calendar .calendar-table thead tr:first-child th.month {
            color: #828282;
            text-align: center;
            font-size: 18px;
            padding-bottom: 22px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            font-family: "Lato", sans-serif;
            position: relative;
        }

        .daterangepicker .drp-calendar .calendar-table thead tr:first-child th.month::after {
            position: absolute;
            content: "";
            width: 315px;
            background-color: #bdbdbd;
            height: 1px;
            bottom: 5px;
            left: -37px;
            z-index: 1;
        }

        /* Style for the day headers (Su, Mo, Tu, etc.) */
        .daterangepicker .drp-calendar .calendar-table thead tr:nth-child(2) th {
            color: #000;
            font-size: 11px;
            font-style: normal;
            font-weight: 500;
            line-height: 11px;
            letter-spacing: 0.32px;
            text-transform: uppercase;
            font-family: "Lato", sans-serif;
        }



        .daterangepicker .drp-buttons {
            border-top: none;
        }



        .daterangepicker .drp-buttons .btn {
            padding: 5px 16px 5px 20px;
            width: 117px;
            height: 51px;
            border-radius: 10px;
            font-weight: 500;
            line-height: normal;
            text-align: center;
            font-size: 14px;
            font-family: Poppins;
        }

        .drp-buttons button:nth-of-type(2) {
            border-color: #3a9aaf;
            background-color: white;
            color: #3a9aaf;
            margin-right: 32px;
        }


        input::placeholder {
            color: white;
        }


        .select-date>.form-group .form-control {
            display: inline-block;
        }

        .select-date>.form-group input::placeholder {
            color: white;
        }

        .change-date .form-control {
            border: none;
        }

        .form-control:disabled,
        .form-control[readonly] {
            background-color: #fff;
        }

        @media only screen and (max-width: 1380px) {
            .daterangepicker {
                left: auto !important;
            }
        }

        @media only screen and (max-width: 767px) {

            .select-date .form-group input {
                width: 100%;
                margin-bottom: 15px;
            }

        }

        @media only screen and (max-width: 563px) {
            .daterangepicker {
                width: 100vw;
                height: auto;

            }

            .daterangepicker .drp-calendar {
                width: 100%;
                max-width: 100%;
            }

            .daterangepicker .drp-calendar.left,
            .daterangepicker .drp-calendar.right {
                margin: 20px auto;
                padding: 0 50px;
            }

            .daterangepicker .drp-buttons .btn {
                padding: 5px 10px 5px 10px;
            }

            .drp-buttons .drp-selected {
                display: none;
            }
        }
    </style>
    <div class="white-background">
        <div class="shadow-div">
            <div class="container gallery-section">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="title-and-sharesave desktop">
                            <h2 class="section-title-beach-bar">{{ $beachBar->name }}</h2>
                            <div class="d-flex align-items-center share-beach-bar">
                                <input type="hidden" id="beach_id" value="{{ $beachBar->id }}" />
                                <span class="me-2"><i class="fas fa-star"></i> 4.83</span>
                                <!-- <span class="me-2"><a href="#">1,800 @lang('reviews')</a></span> -->
                                <span class="me-2">·</span>
                                <span class="me-5"><a href="#">@lang('Address:')
                                        {{ $beachBar->location }}</a></span>
                                <span class="me-4"><a href="#"><i
                                            class="fas fa-share-alt"></i>@lang('Share')</a></span>
                                <span><a href="#"><i class="far fa-heart"></i>@lang('Save')</a></span>
                            </div>
                        </div>
                        <div class="title-and-sharesave telephone">
                            <h2 class="section-title-beach-bar">{{ $beachBar->name }}</h2>
                            <div class="d-flex align-items-center share-beach-bar">
                                <span class="me-4"><a href="#"><i
                                            class="fas fa-share-alt"></i>@lang('Share')</a></span>
                                <span><a href="#"><i class="far fa-heart"></i>@lang('Save')</a></span>
                            </div>
                        </div>
                        <input type="hidden" id="beach_id" value="{{ $beachBar->id }}" />
                        <div class=" align-items-center mb-2 telephone">
                            <span class="me-2"><i class="fas fa-star"></i> 4.83</span>
                            <!-- <span class="me-2"><a href="#">1,800 @lang('reviews')</a></span> -->
                            <span class="me-2">·</span>
                            <span><a href="#">@lang('Address'): {{ $beachBar->location }}</a></span>
                        </div>
                    </div>

                </div>
            </div>


        </div>
        <div class="container carousel-section">
            <div id="beachCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach ($beachBar->beachImages->chunk(3) as $chunkIndex => $chunk)
                        <div class="carousel-item {{ $chunkIndex === 0 ? 'active' : '' }}">
                            <div class="d-flex">
                                @foreach ($chunk as $image)
                                    <img src="{{ route('sites.images.show', ['folder' => 'beaches', 'filename' => $image->image]) }}"
                                        class="img-fluid single-beach-image" alt="Beach Image">
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#beachCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">@lang('Previous')</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#beachCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">@lang('Next')</span>
                </button>
            </div>
        </div>
        <div class="container carousel-bottom">
            <div class="row d-flex align-items-center">
                <div class="col-12 col-md-6" id="default-selection"
                    @if ($fromProfile) style="display: block;" @else style="display: none;" @endif>
                    <div class="select-date">
                        <h3 class="section-subtitle">@lang('Selected dates')</h3>
                        <p>@lang('You have not selected any date, please select a date to continue.')</p>
                    </div>
                </div>
                <div class="col-md-6 " id="space-div">
                    <div>This is space div</div>
                </div>
                <div class="col-12 col-md-6 text-md-end text-center mt-md-0">
                    <div class="rezervation">
                        <a href="#" class="rezervation-button" id="reserve-button" style="display: none;">
                            @lang('Book Now')</a>
                        <div class="select-date" id="datefilter-container">
                            <div class="form-group">
                                <input type="text" name="datefilter" class="form-control text-center"
                                    placeholder="@lang('Select date')" required readonly id="datefilter-input" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-6" id="availability-message"
                    style="display: {{ $showAvailabilityMessage ? 'block' : 'none' }}">
                    <div class="change-date">
                        <h3 class="section-subtitle">@lang('Selected period')
                        </h3>
                        <div class="text-secondary d-md-flex align-items-center">
                            <span id="selected-date-range">
                                @if ($daterange)
                                    {{ $daterange }}
                                @else
                                @endif
                            </span>
                            <div class="form-group position-relative">
                                <img src="/assets/images/edit_date.png" alt="" class="edit-date" id="edit-icon">
                                <input type="text" name="datefilter" value="" class="form-control"
                                    placeholder="@lang('Change date')" required readonly />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-6" id="no-availability-message" style="display: none;">
                    <p class="text-danger">@lang('The selected dates have available umbrellas.')</p>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="blockquote">
                        <blockquote class="blockquote">
                            "{{ $beachBar->description }}"
                        </blockquote>
                    </div>
                </div>
                <hr>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <h3 class="section-subtitle">@lang('Price per umbrella')</h3>
                    <p>@lang('Starting from') <strong>{{ number_format($beachBar->umbrella_price) }}</strong>
                        @lang('ALL/Umbrella')</p>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <h3 class="section-subtitle">@lang('What does this destination offer?')</h3>
                    <p>@lang('Sun Marine chef culinary creations is the passion and devotion to great food paired with the most eclectic ambiance...')</p>
                </div>
            </div>
            <div class="row mt-3">
                @foreach ($groupedServices as $groupId => $services)
                    <div class="col-md-3"> <!-- Adjust column width as needed -->
                        <h5 class="text-center">{{ $services->first()->group->name ?? 'Other Services' }}</h5>
                        <div class="d-flex flex-column align-items-center">
                            @foreach ($services as $service)
                                <div class="feature-item text-center mb-2">
                                    <img src="{{ route('sites.images.show', ['folder' => 'services', 'filename' => $service->image]) }}" 
                                        alt="{{ $service->name }}" class="icon">
                                    <p class="mt-1">{{ $service->name }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <hr>
        </div>
        <!-- <div class="container event-suggestion">
                                <h2 class="section-title">@lang('Events')</h2>
                                <div class="row">
                                    <div class="col-md-4 col-6 mb-4">
                                        <div class="card">
                                            <img src="/assets/images/event-1.png" class="card-img-top" alt="Event 1">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-6 mb-4">
                                        <div class="card">
                                            <img src="/assets/images/event-2.png" class="card-img-top" alt="Event 2">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-6 mb-4">
                                        <div class="card">
                                            <img src="/assets/images/event-3.png" class="card-img-top" alt="Event 3">
                                        </div>
                                    </div>
                                </div>
                            </div> -->
        <div class="container">
            <h2 class="section-title">@lang('Location')</h2>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3049.3426528576388!2d19.60899000728243!3d40.156923996508354!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x135b2b2c71c19059%3A0x8e79b1e398c988f9!2sDrymades%20Beach!5e0!3m2!1sen!2s!4v1722422855935!5m2!1sen!2s"
                width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <!-- <div class="container review-section">
                                <h2 class="section-title">@lang('Review')</h2>
                                <div class="row star-review">
                                    <div class="col-md-12 d-flex align-items-center mb-3">
                                        <span class="me-2"><i class="fas fa-star"></i> 4.83</span>
                                        <span>• 1,800 @lang('reviews')</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 review-progress">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>@lang('Cleanliness')</span>
                                            <div class="d-flex item-review justify-content-end align-items-center">
                                                <div class="progress flex-grow-1 mx-2">
                                                    <div class="progress-bar bg-dark" role="progressbar" style="width: 96%;" aria-valuenow="96"
                                                        aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <span>4.8</span>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>@lang('Communication')</span>
                                            <div class="d-flex item-review justify-content-end align-items-center">
                                                <div class="progress flex-grow-1 mx-2">
                                                    <div class="progress-bar bg-dark" role="progressbar" style="width: 96%;" aria-valuenow="96"
                                                        aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <span>4.8</span>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>@lang('Check')</span>
                                            <div class="d-flex item-review justify-content-end align-items-center">
                                                <div class="progress flex-grow-1 mx-2">
                                                    <div class="progress-bar bg-dark" role="progressbar" style="width: 96%;" aria-valuenow="96"
                                                        aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <span>4.8</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 review-progress">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>@lang('Check')</span>
                                            <div class="d-flex item-review justify-content-end align-items-center">
                                                <div class="progress flex-grow-1 mx-2">
                                                    <div class="progress-bar bg-dark" role="progressbar" style="width: 96%;" aria-valuenow="96"
                                                        aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <span>4.8</span>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>@lang('Check')</span>
                                            <div class="d-flex item-review justify-content-end align-items-center">
                                                <div class="progress flex-grow-1 mx-2">
                                                    <div class="progress-bar bg-dark" role="progressbar" style="width: 96%;" aria-valuenow="96"
                                                        aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <span>4.8</span>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>@lang('Check')</span>
                                            <div class="d-flex item-review justify-content-end align-items-center">
                                                <div class="progress flex-grow-1 mx-2">
                                                    <div class="progress-bar bg-dark" role="progressbar" style="width: 96%;" aria-valuenow="96"
                                                        aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <span>4.8</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
        <div class="container leave-comment">
            <hr>
            <div class="row row-comment">
                <div class="col-md-4 mb-4">
                    <div class="testimonial">
                        <div class="image-name">
                            <img src="/assets/images/avatar1.png" alt="Geby" class="rounded-circle mb-3"
                                style="width: 60px; height: 60px;">
                            <div class="name-date">
                                <h5>@lang('Geby')</h5>
                                <small class="text-muted">@lang('April') 2023</small>
                            </div>
                        </div>
                        <p class="mt-3">@lang("The perfect place to spend on the nusa islands. I couldn't have been happier.")</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="testimonial">
                        <div class="image-name">
                            <img src="/assets/images/avatar2.png" alt="Heng" class="rounded-circle mb-3"
                                style="width: 60px; height: 60px;">
                            <div class="name-date">
                                <h5>@lang('Heng')</h5>
                                <small class="text-muted">@lang('April') 2023</small>
                            </div>
                        </div>
                        <p class="mt-3">@lang('One of the most amazing locations in Bali. The food was amazing and the staff was so kind.')</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="testimonial">
                        <div class="image-name">
                            <img src="/assets/images/avatar2.png" alt="Heng" class="rounded-circle mb-3"
                                style="width: 60px; height: 60px;">
                            <div class="name-date">
                                <h5>@lang('Heng')</h5>
                                <small class="text-muted">@lang('April') 2023</small>
                            </div>
                        </div>
                        <p class="mt-3">@lang('One of the most amazing locations in Bali. The food was amazing and the staff was so kind.')</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 text-center">
                    <button type="button" class="btn btn-secondary show-more-btn">@lang('Load more')</button>
                </div>
            </div>
        </div>
        <div class="container suggestion-destination">
            <h2 class="section-title">@lang('Other destinations in Palasa')</h2>
            <div class="row beach-items-section desktop">
                <div class="col-md-4 mb-3">
                    <a href="#">
                        <div class="card">
                            <div class="cart-header">
                                <h5 class="card-title">@lang('Beach Bar')</h5>
                            </div>
                            <div class="post-image-favorite">
                                <img src="/assets/images/ohana.png" class="card-img-top" alt="...">
                                <div class="location-post d-flex">
                                    <img src="/assets/images/post-location.png" alt="location">
                                    <p>@lang('Palase')</p>
                                </div>
                                <div class="favorite-post-icon">
                                    <a href="#" id="heartIcon">
                                        <i class="fa-regular fa-heart"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="card-body d-flex justify-content-between align-items-center price-item-section">
                                <a href="#" class="btn card-btn">@lang('Book Now')</a>
                                <p class="card-text">2,500 @lang('ALL/Umbrella')</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="#">
                        <div class="card">
                            <div class="cart-header">
                                <h5 class="card-title">@lang('Ohana Beach Bar')</h5>
                            </div>
                            <div class="post-image-favorite">
                                <img src="/assets/images/ohana.png" class="card-img-top" alt="...">
                                <div class="location-post d-flex">
                                    <img src="/assets/images/post-location.png" alt="location">
                                    <p>@lang('Ohana')</p>
                                </div>
                                <div class="favorite-post-icon">
                                    <a href="#" id="heartIcon">
                                        <i class="fa-regular fa-heart"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="card-body d-flex justify-content-between align-items-center price-item-section">
                                <a href="#" class="btn card-btn">@lang('Book Now')</a>
                                <p class="card-text">2,500 @lang('ALL/Umbrella')</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="#">
                        <div class="card">
                            <div class="cart-header">
                                <h5 class="card-title">@lang('Ohana Beach Bar')</h5>
                            </div>
                            <div class="post-image-favorite">
                                <img src="/assets/images/ohana.png" class="card-img-top" alt="...">
                                <div class="location-post d-flex">
                                    <img src="/assets/images/post-location.png" alt="location">
                                    <p>@lang('Ohana')</p>
                                </div>
                                <div class="favorite-post-icon">
                                    <a href="#" id="heartIcon">
                                        <i class="fa-regular fa-heart"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="card-body d-flex justify-content-between align-items-center price-item-section">
                                <a href="#" class="btn card-btn">@lang('Book Now')</a>
                                <p class="card-text">2,500 @lang('ALL/Umbrella')</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="row beach-items-section telephone">
                <div class="col-md-4 mb-3">
                    <a href="#">
                        <div class="card">
                            <div class="post-image-favorite">
                                <img src="/assets/images/ohana.png" class="card-img-top" alt="...">
                                <div class="favorite-post-icon">
                                    <a href="#" id="heartIcon">
                                        <i class="fa-regular fa-heart"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="card-body price-item-section">
                                <div class="cart-header">
                                    <h5 class="card-title">@lang('Beach Bar')</h5>
                                    <div class="location-post d-flex">
                                        <img src="/assets/images/post-location.png" alt="location">
                                        <p>@lang('Palase')</p>
                                    </div>
                                </div>
                                <div class="price-and-book">
                                    <p class="card-price">2500 @lang('ALL/Umbrella')</p>
                                    <a href="#" class="btn card-btn">@lang('Book now')</a>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="#">
                        <div class="card">
                            <div class="post-image-favorite">
                                <img src="/assets/images/ohana.png" class="card-img-top" alt="...">
                                <div class="favorite-post-icon">
                                    <a href="#" id="heartIcon">
                                        <i class="fa-regular fa-heart"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="card-body price-item-section">
                                <div class="cart-header">
                                    <h5 class="card-title">@lang('Beach Bar')</h5>
                                    <div class="location-post d-flex">
                                        <img src="/assets/images/post-location.png" alt="location">
                                        <p>@lang('Palase')</p>
                                    </div>
                                </div>
                                <div class="price-and-book">
                                    <p class="card-price">2500 @lang('ALL/Umbrella')</p>
                                    <a href="#" class="btn card-btn">@lang('Book now')</a>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="#">
                        <div class="card">
                            <div class="post-image-favorite">
                                <img src="/assets/images/ohana.png" class="card-img-top" alt="...">
                                <div class="favorite-post-icon">
                                    <a href="#" id="heartIcon">
                                        <i class="fa-regular fa-heart"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="card-body price-item-section">
                                <div class="cart-header">
                                    <h5 class="card-title">@lang('Beach Bar')</h5>
                                    <div class="location-post d-flex">
                                        <img src="/assets/images/post-location.png" alt="location">
                                        <p>@lang('Palase')</p>
                                    </div>
                                </div>
                                <div class="price-and-book">
                                    <p class="card-price">2500 @lang('ALL/Umbrella')</p>
                                    <a href="#" class="btn card-btn">@lang('Book now')</a>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            const reserveButton = document.getElementById('reserve-button');
            const dateInput = document.getElementById('datefilter-input');
            const spaceDiv = document.getElementById('space-div');

            function updateSpaceDiv() {
                const isDateInputVisible = getComputedStyle(dateInput).display !== 'none';
                const isReserveButtonVisible = getComputedStyle(reserveButton).display !== 'none';

                if (isDateInputVisible) {
                    spaceDiv.style.display = 'none';
                } else if (isReserveButtonVisible) {
                    spaceDiv.style.display = '';
                    spaceDiv.style.visibility = 'hidden';
                } else {
                    spaceDiv.style.display = '';
                    spaceDiv.style.visibility = 'visible';
                }
            }


            updateSpaceDiv();

            const observer = new MutationObserver(updateSpaceDiv);
            observer.observe(reserveButton, {
                attributes: true,
                attributeFilter: ['style']
            });
            observer.observe(dateInput, {
                attributes: true,
                attributeFilter: ['style']
            });
        });


        $(function() {
            // Initialize date picker with minDate set to today and custom cancel label
            var today = moment();
            $('input[name="datefilter"]').daterangepicker({
                autoUpdateInput: false,
                minDate: today,
                locale: {
                    cancelLabel: 'Clear'
                }
            });

            $('#edit-icon').on('click', function() {
                $(this).siblings('input[name="datefilter"]').trigger('focus');
            });

            // Load initial URL parameters (start_date and end_date)
            const urlParams = new URLSearchParams(window.location.search);
            const startDateFromUrl = urlParams.get('start_date');
            const endDateFromUrl = urlParams.get('end_date');

            if (startDateFromUrl && endDateFromUrl) {
                // Set initial date range and update reserve button link
                const startDate = moment(startDateFromUrl);
                const endDate = moment(endDateFromUrl);

                // Display the date range and number of days
                let numberOfDays = endDate.diff(startDate, 'days') + 1;
                $('#selected-date-range').text(
                    `From ${startDate.format('MMM D, YYYY')} to ${endDate.format('MMM D, YYYY')} - ${numberOfDays} days`
                );

                // Update the reserve button with selected date range
                $('#reserve-button').attr('href', "{{ route('sites.beachBar.show', $beachBar->id) }}?start_date=" +
                    startDate.format('YYYY-MM-DD') + "&end_date=" + endDate.format('YYYY-MM-DD'));

                // Check availability for loaded dates
                checkAvailability(startDate, endDate);
            }

            // Date selection event: updates URL, display, and checks availability
            $('input[name="datefilter"]').on('apply.daterangepicker', function(ev, picker) {
                let startDate = picker.startDate.format('YYYY-MM-DD');
                let endDate = picker.endDate.format('YYYY-MM-DD');

                // Update URL with selected date range
                let newUrl = window.location.protocol + "//" + window.location.host + window.location
                    .pathname +
                    `?start_date=${startDate}&end_date=${endDate}`;
                window.history.pushState({
                    path: newUrl
                }, '', newUrl);

                // Update reserve button link with selected dates
                $('#reserve-button').attr('href',
                    "{{ route('sites.beachBar.show', $beachBar->id) }}?start_date=" + startDate +
                    "&end_date=" + endDate);

                // Calculate and display the selected date range and number of days
                let numberOfDays = picker.endDate.diff(picker.startDate, 'days') + 1;
                $('#selected-date-range').text(
                    `From ${picker.startDate.format('MMM D, YYYY')} to ${picker.endDate.format('MMM D, YYYY')} - ${numberOfDays} days`
                );

                // Check availability based on selected dates
                checkAvailability(picker.startDate, picker.endDate);
            });

            // Function to check availability based on selected date range
            function checkAvailability(startDate, endDate) {
                $.ajax({
                    url: "{{ route('sites.search.by.date') }}",
                    method: 'POST',
                    data: {
                        beach_id: $('#beach_id').val(),
                        start_date: startDate.format('YYYY-MM-DD'),
                        end_date: endDate.format('YYYY-MM-DD'),
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $('#no-date-message').hide();
                        if (response.is_available) {
                            $('#availability-message').show();
                            $('#no-availability-message').hide();
                            $('#default-selection').hide();
                            $('#datefilter-input').hide();
                            $('#reserve-button').show();
                        } else {
                            $('#no-availability-message').show();
                            $('#availability-message').hide();
                            $('#default-selection').hide();
                            $('#datefilter-input').show();
                            $('#reserve-button').hide();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error:", error);
                    }
                });
            }
            let fromProfile = urlParams.has('fromProfile') ? urlParams.get('fromProfile') : null;
            // Clear the date selection and reset messages
            $('input[name="datefilter"]').on('cancel.daterangepicker', function() {
                $(this).val('');
                $('#default-selection').show();
                $('#availability-message').hide();
                $('#no-availability-message').hide();

                // Get the current URL parameters
                let urlParams = new URLSearchParams(window.location.search);

                // Construct the new URL while keeping 'fromProfile' if present
                let newUrl = window.location.protocol + "//" + window.location.host + window.location
                    .pathname;
                if (fromProfile !== null) {
                    newUrl += '?fromProfile=' + encodeURIComponent(fromProfile);
                }

                // Update the URL without reloading the page
                window.history.pushState({
                    path: newUrl
                }, '', newUrl);

                // Hide buttons and reset display
                $('#reserve-button').hide();
                $('#datefilter-input').show();
            });
        });
    </script>


@endsection
