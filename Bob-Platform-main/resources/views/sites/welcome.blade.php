@extends('sites.layouts.master')

@section('title', 'BOB')

@section('navbar')
@include('sites.partials.nav_theme_1')
@endsection


@section('content')
<section>
    <div class="container banner-description">
        <h2 class="text-white">@lang("Reserve your spot on the beach from home!")</h2>
    </div>
    <div class="container-fluid mt-5 main-content">
        <div class="text-center search-filter container">
            <form action="{{ route('sites.search.list') }}" method="GET">
                <div class="input-group search-section-space">
                    <div class="inputs-section">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><img src="/assets/images/search.png"
                                    alt="search icon" /></span>
                        </div>
                        <input class="search-input form-control" type="text" placeholder="@lang('Destination')" name="query"
                            aria-label="Destinacioni">
                    </div>
                    <div class="inputs-section">
                        <div class="input-group-prepend calendar">
                            <span class="input-group-text" id="calendar-icon"><img
                                    src="/assets/images/solar_calendar-outline.png" alt="calendar icon" />
                            </span>
                        </div>
                        <input type="text" name="daterange" id="datepicker" class="form-control"
                            placeholder="Zgjidh datat" aria-label="Zgjidh datat">
                    </div>
                    <button class="btn btn-warning desktop" type="submit" role="button">@lang("Search")</button>
                    <button class="search-mobile telephone" type="submit" role="button">@lang("Search")</button>
                </div>
            </form>
        </div>
        <div class="container mobile-container">
            <h3 class="destination-title">@lang("Your destination this summer")</h3>
            <div class="suggestion-section desktop">
                <div class="mb-3 suggestion-buttons" role="group" aria-label="Basic outlined example">
                    <button type="button" class="btn active"
                        data-location-name="all">@lang("Most visited")</button>
                    @foreach ($locations as $location)
                        <button type="button" id="{{ $location->id }}" href="javascript:void(0)"
                            data-location-name="{{ $location->name }}"
                            class="btn">{{ $location->name }}</button>
                    @endforeach
                </div>
            </div>
            <div class="suggestion-section telephone">
                <div class="btn-group mb-3 suggestion-buttons" role="group" aria-label="Basic outlined example">
                    <button type="button" class="btn btn-outline-primary active"
                        data-location-name="all">@lang("Most visited")</button>
                    @foreach ($locations as $location)
                        <button type="button" id="{{ $location->id }}" href="javascript:void(0)"
                            data-location-name="{{ $location->name }}"
                            class="btn btn-outline-primary">{{ $location->name }}</button>
                    @endforeach
                </div>
            </div>
            <div class="row beach-items-section desktop">
                @foreach ($beaches as $beach)
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('sites.beach.single', ['id' => $beach->id, 'fromProfile' => true]) }}">
                            <div class="card">
                                <div class="cart-header">
                                    <h5 class="card-title">{{ $beach->name }}</h5>
                                </div>
                                <div class="post-image-favorite">

                                    <img src="{{ route('sites.images.show', ['folder' => 'beaches', 'filename' => $beach->cover_image]) }}"
                                        class="card-img-top" alt="{{ $beach->name }}" class="icon">
                                    <div class="location-post d-flex">
                                        <img src="/assets/images/post-location.png" alt="location">
                                        <p>{{ $beach->location }}</p>
                                    </div>
                                    <div class="favorite-post-icon">
                                            <a href="javascript:void(0);"
                                            class="toggle-favorite"
                                            data-beach-id="{{ $beach->id }}"
                                            data-is-favorite="{{ $beach->is_favorite }}">
                                                <i class="fa{{ $beach->is_favorite ? '-solid' : '-regular' }} fa-heart"></i>
                                            </a>
                                    </div>
                                </div>
                                <div class="card-body d-flex justify-content-between align-items-center price-item-section">
                                    <a href="{{ route('sites.beach.single', ['id' => $beach->id, 'fromProfile' => true]) }}"
                                        class="btn card-btn">@lang("Book now")</a>
                                    <p class="card-price">{{ number_format($beach->umbrella_price) }}
                                    @lang("ALL/Umbrella")</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
            <!------------------------Mobile------------------------------->
            <div class="row beach-items-section telephone">
                @foreach ($beaches as $beach)
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('sites.beach.single', ['id' => $beach->id, 'fromProfile' => true]) }}">
                            <div class="card">
                                <div class="post-image-favorite">
                                    <img src="{{ route('sites.images.show', ['folder' => 'beaches', 'filename' => $beach->cover_image]) }}"
                                        class="card-img-top" alt="{{ $beach->name }}" class="icon">
                                    <div class="favorite-post-icon">
                                        <a href="#">
                                            <i class="fa-regular fa-heart"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body price-item-section">
                                    <div class="cart-header">
                                        <h5 class="card-title">{{ $beach->name }}</h5>
                                        <div class="location-post d-flex">
                                            <img src="/assets/images/post-location.png" alt="location">
                                            <p>{{ $beach->location }}</p>
                                        </div>
                                    </div>
                                    <div class="price-and-book">
                                        <p class="card-price">{{ number_format($beach->umbrella_price) }}
                                            @lang("ALL/Umbrella")</p>
                                        <a href="{{ route('sites.beach.single', ['id' => $beach->id, 'fromProfile' => true]) }}"
                                            class="btn card-btn">@lang("Book now")</a>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('sites.beach') }}"
                    class="btn btn-secondary show-more-button">@lang("View All Beaches")</a>
            </div>
        </div>
    </div>
</section>
<section class="suggestion-section container-fluid">
    <div class="container suggestion-div-top">
        <div class="my-5">
            <h2 class="mb-5 title-section">@lang("Advantages of the BOB Platform")</h2>
            <div class="row justify-content-center">
                <div class="col-md-4 advantage">
                    <img src="/assets/images/unbrella.svg" alt="Icon 1">
                    <div>
                        <h5>@lang("Find your favorite beach")</h5>
                        <p>@lang("Choose from the best beaches in Albania")</p>
                    </div>
                </div>
                <div class="col-md-4 advantage">
                    <img src="/assets/images/hand-cursor.svg" alt="Icon 2">
                    <div>
                        <h5>@lang("Choose the umbrella position")</h5>
                        <p>@lang("Reserve your spot on the beach directly from the platform.")</p>
                    </div>
                </div>
                <div class="col-md-4 advantage">
                    <img src="/assets/images/cart-icon.svg" alt="Icon 3">
                    <div>
                        <h5>@lang("Pay securely")</h5>
                        <p>@lang("Pay with debit or credit card directly from the platform")</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="my-5 desktop">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0 title-section">@lang("Most visited destinations")</h2>
            </div>
            <div class="row">
                @foreach ($mostVisitedBeaches as $beach)
                    <div class="col-md-3 destination-card">
                        <a href="{{ route('sites.location', ['location' => $beach->location]) }}">
                            <div class="destination-image">
                                <img src="{{ route('sites.images.show', ['folder' => 'beaches', 'filename' => $beach->cover_image]) }}"
                                    alt="{{ $beach->location }}">
                            </div>
                            <p class="destination-title">{{ $beach->location }}</p>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="my-5 mobile">
            <h2 class="title-section">@lang("Most visited destinations")</h2>
            <div class="row most-visited-destination">
                @foreach ($mostVisitedBeaches as $beach)
                    <div class="col-md-3 destination-card">
                        <a href="{{ route('sites.beach', ['location' => $beach->location]) }}">
                            <div class="destination-image">
                            <img src="{{ route('sites.images.show', ['folder' => 'beaches', 'filename' => $beach->cover_image]) }}"
                                    alt="{{ $beach->location }}">
                            </div>
                            <p class="destination-title">{{ $beach->location }}</p>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>
<section class="banner-learn-section container-fluid desktop">
   <div class="container">
      <div class="promo-section text-white text-center d-flex align-items-center justify-content-center">
         <div class="row">
            <div class="col-md-6 d-flex flex-column align-items-start justify-content-center banner-section-bottom">
               <h2>@lang("No. 1 software for managing beach umbrellas in Albania")</h2>
               <a href="http://127.0.0.1:8000/about-us" class="btn btn-learn-more btn-dark mt-3">@lang("Learn more")</a>
            </div>
            <div class="col-md-6">
               <img class="laptop-image" src="/assets/images/laptop.svg" alt="Laptop Image">
            </div>
         </div>
      </div>
   </div>
</section>
<section class="banner-learn-section container-fluid mobile">
   <div class="container promo-section">
      <div class="row">
         <div class="col-md-6 banner-section-bottom">
            <h2>@lang("No. 1 software for managing beach umbrellas in Albania")</h2>
            <a href="http://127.0.0.1:8000/about-us" class="btn btn-dark mt-3">@lang("Learn more")</a>
         </div>
         <div class="col-md-6">
            <img class="laptop-image" src="/assets/images/laptop.svg" alt="Laptop Image">
         </div>
      </div>
   </div>
</section>
@endsection
@section('scripts')
<script>


    $(document).ready(function () {
        var page = 1;
        var locationName = null;

        $('.suggestion-buttons').on('click', 'button', function () {
            locationName = $(this).data('location-name');
            if (locationName === 'all') {
                locationName = null;
            }

            page = 1; // Reset page number
            loadBusinesses(page, locationName);
        });

        $('#view-more').on('click', function () {
            page++;
            loadBusinesses(page, locationName);
        });
        var baseUrl = "{{ route('sites.beach.single', ':id') }}?fromProfile=1";
        var imageRoute =
            "{{ route('sites.images.show', ['folder' => 'beaches', 'filename' => ':filename']) }}";

        function loadBusinesses(page, locationName) {
            $.ajax({
                url: '{{ route('sites.filter.beaches') }}',
                type: 'GET',
                data: {
                    location_name: locationName,
                    page: page
                },
                success: function (response) {
                    // If it's the first page, replace the content
                    if (page === 1) {
                        $('.beach-items-section').empty();
                    }
                    // Append new businesses to the section
                    $.each(response.beaches, function (index, beach) {
                        var beachUrl = baseUrl.replace(':id', beach.id);
                        var coverImageUrl = imageRoute.replace(':filename', beach
                            .cover_image);
                        var isFavoriteClass = beach.is_favorite ? 'fa-solid' : 'fa-regular';
                        var beachPrice = parseFloat(beach.umbrella_price).toLocaleString('en-US');
                        var beachHtml = `
                            <div class="col-md-4 mb-3 desktop">
                                 <a href="${beachUrl}">
                                    <div class="card">
                                        <div class="cart-header">
                                            <h5 class="card-title">${beach.name}</h5>
                                        </div>
                                        <div class="post-image-favorite">
                                            <img src="${coverImageUrl}" class="card-img-top" alt="...">
                                            <div class="location-post d-flex">
                                                <img src="/assets/images/post-location.png" alt="location">
                                                <p>${beach.location}</p>
                                            </div>
                                            <div class="favorite-post-icon">
                                                <a href="javascript:void(0);" class="toggle-favorite" data-beach-id="${beach.id}" data-is-favorite="${beach.is_favorite}">
                                                    <i class="fa ${isFavoriteClass} fa-heart"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="card-body d-flex justify-content-between align-items-center price-item-section">
                                            <a href="{{ route('sites.beach.single', $beach->id) }}" class=" btn card-btn">@lang("Book Now")</a>
                                            <p class="card-price">${beachPrice} @lang("ALL/Umbrella")</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                             <div class="col-md-4 mb-3 telephone">
                                <a href="${beachUrl}">
                                    <div class="card">
                                        <div class="post-image-favorite">
                                            <img src="${coverImageUrl}"
                                                class="card-img-top" alt="{{ $beach->name }}" class="icon">
                                            <div class="favorite-post-icon">
                                                <a href="#">
                                                    <i class="fa-regular fa-heart"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="card-body price-item-section">
                                            <div class="cart-header">
                                                <h5 class="card-title">${beach.name}</h5>
                                                <div class="location-post d-flex">
                                                    <img src="/assets/images/post-location.png" alt="location">
                                                    <p>${beach.location}</p>
                                                </div>
                                            </div>
                                            <div class="price-and-book">
                                                <p class="card-price">${beachPrice}
                                                    @lang("ALL/Umbrella")</p>
                                                <a href="{{ route('sites.beach.single', ['id' => $beach->id, 'fromProfile' => true]) }}"
                                                    class="btn card-btn">@lang("Book now")</a>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        `;
                        $('.beach-items-section').append(beachHtml);
                    });

                    // Show or hide the "View More" button based on whether there are more pages
                    if (!response.hasMorePages) {
                        $('#view-more').hide();
                    } else {
                        $('#view-more').show();
                    }
                }

            });
        }
    });
    $(function () {
        const today = new Date();
        const formattedDate = `${today.getMonth() + 1}/${today.getDate()}/${today.getFullYear()}`;
        $('#datepicker').val(formattedDate);
        $('input[name="daterange"]').daterangepicker({
            autoUpdateInput: false,
            minDate: today,
            locale: {
                cancelLabel: 'Clear'
            }
        });

        $('input[name="daterange"]').on('apply.daterangepicker', function (ev, picker) {
            $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
        });

        $('input[name="daterange"]').on('cancel.daterangepicker', function (ev, picker) {
            $(this).val('');
        });
        // Trigger calendar when the calendar icon is clicked
        $('#calendar-icon').on('click', function () {
            $('input[name="daterange"]').focus();
        });
    });


</script>
@endsection
