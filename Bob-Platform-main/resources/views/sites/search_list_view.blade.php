@extends('sites.layouts.master')

@section('title', 'Search List View')

@section('navbar')
    @include('sites.partials.nav_theme_2')
@endsection

@section('content')

    <div class="container-fluid seach-list-view">
        <div class="seach-select-date">
            <div class="text-center search-filter-search container">
                <form action="{{ route('sites.search.list') }}" method="GET">
                    <div class="input-group search-section-space">
                        <div class="inputs-section">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><img src="/assets/images/search.png"
                                        alt="search icon" /></span>
                            </div>
                            <input class="search-input form-control" type="text" placeholder="Destinacioni"
                                name="query" aria-label="Destinacioni" value="{{ $location }}">
                        </div>
                        <div class="inputs-section">
                            <div class="input-group-prepend calendar">
                                <span class="input-group-text" id="calendar-icon"><img
                                        src="/assets/images/solar_calendar-outline.png" alt="calendar icon" /></span>
                            </div>
                            <input type="text" name="daterange" id="datepicker" class="form-control"
                                placeholder="@lang('Choose date')" aria-label="Zgjidh datat" value="{{ $dateRange }}">
                        </div>
                        <button class="btn btn-warning" type="submit" role="button">@lang('Search')</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-3">
                    <div class="map-container position-relative text-center">
                        <img src="/assets/images/map-search.png" class="img-fluid" alt="Map">
                        <a href="{{ route('sites.map.search') }}" class="btn find-in-map">@lang('Find on the map')</a>
                    </div>
                    <div class="filter-section">
                        <h5>@lang('Filter by:')</h5>

                        @foreach ($servicesGroups as $item)
                            <hr>
                            <p>
                                <strong> @lang($item->name)</strong>
                            </p>

                            @foreach ($item->services as $service)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" data-service-id="{{ $service->id }}"
                                        id="service_{{ $service->id }}">
                                    <label class="form-check-label" for="service_{{ $service->id }}">
                                        @lang($service->name)
                                    </label>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>

                <div class="col-md-9">
                    <div class="result-beach-header">
                        @php
                            $uniqueLocations = $results->pluck('location')->unique()->filter()->values();
                            $displayLocation =
                                $location ??
                                ($uniqueLocations->count() === 1 ? $uniqueLocations->first() : 'All Locations');
                        @endphp

                        <div class="result-text">
                            <h6>{{ $displayLocation }}:</h6>
                            <p>{{ $results->count() }} @lang('Results found')</p>
                        </div>


                        <div class="list-options">
                            <p>@lang('Sort by'):</p>
                            <select id="sort-by-price" name="sort_by_price">
                                <option value="">@lang('Default')</option>
                                <option value="asc" {{ request('sort_by_price') === 'asc' ? 'selected' : '' }}>
                                    @lang('Price from lowest to highest')</option>
                                <option value="desc" {{ request('sort_by_price') === 'desc' ? 'selected' : '' }}>
                                    @lang('Price from highest to lowest')</option>
                            </select>
                        </div>
                    </div>
                    <div class="result-card-container">
                        @foreach ($results as $beach)
                            <div class="result-card">
                                <div class="row">
                                    <div class="col-md-4 position-relative">
                                        <img src="{{ route('sites.images.show', ['folder' => 'beaches', 'filename' => $beach->cover_image]) }}"
                                            class="img-fluid" alt="{{ $beach->name }}">
                                        <span class="price-badge">{{ number_format($beach->umbrella_price) }}
                                            @lang('ALL/Umbrella')</span>
                                        <div class="favorite-post-icon-2">
                                            <a href="javascript:void(0);" id="heartIcon" class="toggle-favorite"
                                                data-beach-id="{{ $beach->id }}"
                                                data-is-favorite="{{ $beach->is_favorite }}">
                                                <i
                                                    class="fa{{ $beach->is_favorite ? '-solid' : '-regular' }} fa-heart"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-8 post-seach-description">
                                        <div class="post-text">
                                            <h5>{{ $beach->name }}</h5>
                                            <p
                                                class="@if ($beach->res_status == 'Available') text-success @else text-danger @endif">
                                                {{ $beach->res_status }}
                                            </p>
                                            <p class="location-beach"><img src="/assets/images/post-icon-location.png"
                                                    class="img-fluid" alt="icon" /> {{ $beach->location }}</p>
                                            <p class="beach-description">*.{{ $beach->description }}</p>
                                        </div>
                                        <div class="post-buttons">
                                            <p><img src="/assets/images/info-post-icon.png" class="img-fluid"
                                                    alt="info">@lang('Few spots left')!</p>
                                            <a href="{{ route('sites.beach.single', ['id' => $beach->id, 'fromProfile' => true]) }}?daterange={{ request('daterange') }}"
                                                class="btn book-btn">@lang('Reserve now')</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if ($results->count() !== 0)
                        <div class="text-center mt-5">
                            <button type="button" class="btn btn-secondary show-more-button">@lang('Show More')</button>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {

            function updateResults(results) {
                // Convert the results object into an array of values
                var resultsArray = Object.values(results);
                var imageRoute =
                    "{{ route('sites.images.show', ['folder' => 'beaches', 'filename' => ':filename']) }}";
                // Clear the container before appending new results
                $('.result-card-container').empty();

                if (Array.isArray(resultsArray) && resultsArray.length > 0) {
                    resultsArray.forEach(function(result) {
                        // Ensure that `result.beach` and other fields exist to avoid errors
                        var beach = result || {};
                        var coverImageUrl = imageRoute.replace(':filename', beach.cover_image);
                        var isFavoriteClass = beach.is_favorite ? 'fa-solid' : 'fa-regular';
                        var businessHtml = `
                            <div class="result-card">
                                <div class="row">
                                    <div class="col-md-4 position-relative">
                                        <img src="${coverImageUrl || 'default-image.png'}" class="img-fluid" alt="@lang('Beach')">
                                        <span class="price-badge">${beach.umbrella_price} @lang('ALL/Umbrella')</span>
                                        <div class="favorite-post-icon-2">
                                             <a href="javascript:void(0);" class="toggle-favorite" id="heartIcon" data-beach-id="${beach.id}" data-is-favorite="${beach.is_favorite}">
                                                <i class="fa ${isFavoriteClass} fa-heart"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-8 post-seach-description">
                                        <div class="post-text"> 
                                            <h5>${beach.name || '@lang('Unknown')'}</h5>
                                            <p class="${beach.res_status === 'Available' ? 'text-success' : 'text-danger'}">
                                                ${beach.res_status}
                                            </p>
                                            <p class="location-beach">
                                                <img src="/assets/images/post-icon-location.png" class="img-fluid" alt="@lang('icon')"/> 
                                                ${beach.location || '@lang('Unknown')'}
                                            </p>
                                            <p class="beach-description">
                                                ${beach.description || '@lang('No description available')'}
                                            </p>
                                        </div>
                                        <div class="post-buttons">
                                            <p>
                                                <img src="/assets/images/info-post-icon.png" class="img-fluid" alt="@lang('info')">
                                                @lang('Few places left!')
                                            </p>
                                            <button class="btn book-btn">@lang('Book Now')</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;

                        $('.result-card-container').append(businessHtml);
                    });
                } else {
                    $('.result-card-container').html('<p>@lang('0 results found.')</p>');
                }

                // Handle "Show More" button visibility based on pagination
                if (results.hasMorePages) {
                    $('.show-more-button').show();
                } else {
                    $('.show-more-button').hide();
                }
            }


            $(document).ready(function() {
                function loadFilteredResults() {
                    var query = $('input[name="query"]').val();
                    var daterange = $('input[name="daterange"]').val();

                    $.ajax({
                        url: '{{ route('sites.search.list') }}',
                        type: 'GET',
                        data: {
                            query: query,
                            daterange: daterange,
                        },
                        success: function(response) {
                            updateResults(response.results);
                        }
                    });
                }

                function filterByServices() {
                    var serviceIds = [];
                    $('.form-check-input:checked').each(function() {
                        serviceIds.push($(this).data('service-id'));
                    });

                    // Get the location filter
                    var query = $('input[name="query"]').val();
                    var sortByPrice = $('#sort-by-price').val();
                    console.log(sortByPrice)
                    $.ajax({
                        url: '{{ route('sites.filter.services') }}',
                        type: 'GET',
                        data: {
                            service_ids: serviceIds,
                            query: query, // Pass the location filter
                            sort_by_price: sortByPrice
                        },
                        success: function(response) {
                            if (typeof response.results === 'object') {
                                // Update the UI with the results
                                updateResults(response.results);
                            } else {
                                console.error('Expected an object but got:', response.results);
                            }
                        }
                    });
                }


                // Handle search input and date range filter
                $('input[name="query"], input[name="daterange"]').on('change', function() {
                    loadFilteredResults();
                });

                // Handle service filter changes
                $('.form-check-input').on('change', function() {
                    filterByServices();
                });

                // Handle show more button click
                $('.show-more-button').on('click', function() {
                    // Load more results logic
                });

                $('#sort-by-price').on('change', function() {
                    filterByServices(); // Trigger the filtering with the selected sorting option
                });

            });
            $(function() {
                $('input[name="daterange"]').daterangepicker({
                    autoUpdateInput: false,
                    locale: {
                        cancelLabel: 'Clear'
                    }
                });

                $('input[name="daterange"]').on('apply.daterangepicker', function(ev, picker) {
                    $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate
                        .format('MM/DD/YYYY'));
                });

                $('input[name="daterange"]').on('cancel.daterangepicker', function(ev, picker) {
                    $(this).val('');
                });
                // Trigger calendar when the calendar icon is clicked
                $('#calendar-icon').on('click', function() {
                    $('input[name="daterange"]').focus();
                });
            });
        });
    </script>
@endsection
