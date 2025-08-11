@extends('sites.layouts.master')

@section('title', 'Search Map')

@section('navbar')
    @include('sites.partials.nav_theme_2')
@endsection

@section('content')
    <div class="white-background">
        <div class="container beach-bar-page">
            <!-- <h3 class="destination-title">@lang("Your destination this summer")</h3> -->
        </div>
        <div class="map-search-page mt-4">
            <div class="row map-view">
                <div class="col-md-2">
                    <div class="filter-section">
                        <h5>@lang("Filter by:")</h5>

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
                <div class="col-md-3">
                    <div class="result-card-container">
                        @foreach ($results as $index => $beach)
                            @if ($index < 4)
                                <div class="result-card map-search">
                                    <div class="row">
                                        <div class="col-md-6 position-relative">
                                            <img src="/assets/images/seach-post-image.png" class="img-fluid" alt="Beach">

                                        </div>
                                        <div class="col-md-6 post-search-description">
                                            <div class="post-text">
                                                <h5>{{ $beach->name }}</h5>
                                                <p class="location-beach"><img src="/assets/images/post-icon-location.png"
                                                        class="img-fluid" alt="icon" /> {{ $beach->location }}</p>
                                            </div>
                                            <div class="post-buttons">
                                                <a href="{{ route('sites.beachBar.show', $beach->id) }}"
                                                    class="btn book-btn">Rezervo tani</a>
                                            </div>
                                        </div>
                                        <div class="col-md-6 price-in-map">
                                            <span class="price-badge">{{ number_format($beach->umbrella_price) }} ALL
                                                /Çadër</span>
                                        </div>
                                        <div class="col-md-6 get-directions">
                                            <img src="/assets/images/direction-icon.png" class="img-fluid" alt="Beach">
                                            <span> <a href="{{ $beach->map_link }}" target="_blank" class="">Get
                                                    Direction</a>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                            @endif
                        @endforeach
                    </div>
                    <div class="text-center mt-3">
                        @if (count($results) > 4)
                            <button type="button" id="view-more" class="btn btn-secondary show-more-button">@lang("Load More")</button>
                        @endif
                    </div>

                </div>
                <div class="col-md-7">
                    <div class="location-beach-bar">
                        <div class="row">
                            <div class="col-sm-12">
                                <div id="map" style="width: 100%; height: 853px;"></div>
                                <a class="close-map" href="javascript:void(0);" onclick="window.history.back();">@lang("Close the map")
                                    <i class="fa-solid fa-x"></i></a>
                                <!-- <div class="map-beach-bar">
                                    <div id="map" style="width: 100%; height: 450px;"></div>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endsection
    @section('scripts')
        <script>
            $(document).ready(function() {
                var page = 1;
                var locationName = null;
                var loading = false;

                $('.suggestion-buttons').on('click', 'button', function() {
                    locationName = $(this).data('location-name');
                    if (locationName === 'all') {
                        locationName = null;
                    }
                    page = 1;
                    loadBusinesses(page, locationName);
                    updateMap(locationName);
                });

                $('#view-more').on('click', function() {
                    if (loading) return;
                    loading = true;
                    page++;
                    loadBusinesses(page, locationName);
                });

                function loadBusinesses(page, locationName) {
                    $.ajax({
                        url: '{{ route('sites.filter.beaches') }}',
                        type: 'GET',
                        data: {
                            location_name: locationName,
                            page: page
                        },
                        success: function(response) {
                            console.log("Response received:", response); // Debug
                            if (page === 1) {
                                $('.result-card-container')
                                    .empty(); // Clear previous results for a new location
                            }
                            $.each(response.beaches, function(index, beach) {
                                var beachUrl = `{{ route('sites.beach.single', ':id') }}`.replace(
                                    ':id', beach.id);
                                var coverImageUrl =
                                    `{{ route('sites.images.show', ['folder' => 'beaches', 'filename' => ':filename']) }}`
                                    .replace(':filename', beach.cover_image);

                                var beachHtml = `
                            <div class="result-card map-search">
                                <div class="row">
                                    <div class="col-md-6 position-relative">
                                        <img src="${coverImageUrl}" class="img-fluid" alt="Beach">
                                    </div>
                                    <div class="col-md-6 post-search-description">
                                        <div class="post-text">
                                            <h5>${beach.name}</h5>
                                            <p class="location-beach"><img src="/assets/images/post-icon-location.png" class="img-fluid" alt="icon" /> ${beach.location}</p>
                                        </div>
                                        <div class="post-buttons">
                                            <a href="${beachUrl}" class="btn book-btn">@lang("Book Now")</a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 price-in-map">
                                        <span class="price-badge">{{ number_format($beach->umbrella_price) }} @lang("ALL/Umbrella")</span>
                                    </div>
                                    <div class="col-md-6 get-directions">
                                        <img src="/assets/images/direction-icon.png" class="img-fluid" alt="Beach">                                                                                   
                                        <span> 
                                            <a href="{{ $beach->map_link }}" target="_blank" class="">@lang("Get Direction")</a>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <hr>
                        `;
                                $('.result-card-container').append(beachHtml);
                            });

                            // Show or hide the "Shfaq më shumë" button
                            if (!response.hasMorePages) {
                                $('#view-more').hide();
                            } else {
                                $('#view-more').show();
                            }
                            loading = false; // Reset loading state
                        },
                        error: function(xhr, status, error) {
                            console.error("@lang('Error loading beaches:')", error); // Debug
                            alert("@lang('There was an error loading more beaches.')");
                            loading = false;
                        }
                    });
                }

                // Initialize the map with Leaflet.js and set up markers
                var map = L.map('map');
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                }).addTo(map);
                var bounds = L.latLngBounds();

                @foreach ($results as $beach)
                    var beachLatLng = [{{ $beach->latitude }}, {{ $beach->longitude }}];
                    var beachMarker = L.marker(beachLatLng).addTo(map);

                    beachMarker.bindPopup(`
                <p><b>{{ $beach->name }}</b></p>
                <img src="{{ route('sites.images.show', ['folder' => 'beaches', 'filename' => $beach->cover_image]) }}" width="200px" alt="{{ $beach->name }}"/><br>
                <p class="price-umbrella">{{ number_format($beach->umbrella_price) }} @lang("ALL/Umbrella")</p>
                    <div class="get-directions">
                        <img src="/assets/images/direction-icon.png" class="img-fluid" alt="Beach">                                                                                   
                        <span> 
                            <a href="{{ $beach->map_link }}" target="_blank" class="">@lang("Get Direction")</a>
                        </span>
                    </div>
            `);

                    bounds.extend(beachLatLng);
                @endforeach

                map.fitBounds(bounds);

                // Function to update map view based on selected location
                function updateMap(locationName) {
                    if (locationName) {
                        var encodedLocation = encodeURIComponent(locationName);
                        fetch(`https://nominatim.openstreetmap.org/search?q=${encodedLocation}&format=json`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.length > 0) {
                                    var latlng = [data[0].lat, data[0].lon];
                                    map.setView(latlng, 13);
                                    L.marker(latlng).addTo(map).bindPopup(locationName).openPopup();
                                } else {
                                    alert('Lokacioni nuk u gjet.');
                                }
                            });
                    } else {
                        map.setView([40.1569, 19.6090], 13); // Default view
                    }
                }
            });
        </script>

    @endsection
