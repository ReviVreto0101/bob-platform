@extends('sites.layouts.master')

@section('title', 'Beaches')

@section('navbar')
@include('sites.partials.nav_theme_2')
@endsection
@section('content')
<div class="white-background">
    <div class="blue-background"></div>
    <div class="container beach-bar-page">
        <h3 class="destination-title">@lang("Your destination this summer")</h3>
        <div class="suggestion-section">
            <div class="mb-3 suggestion-buttons" role="group" aria-label="Basic outlined example">
                <button type="button" class="btn active"
                    data-location-name="all">@lang("Most visited")</button>
                @foreach ($locations as $location)
                    <button type="button" id="{{ $location->id }}" href="javascript:void(0)"
                        data-location-name="{{ $location->name }}"
                        class="btn">{{ $location->name }}</button>
                @endforeach

            </div>
            <div class="suggestion-search">

                <a  href="http://127.0.0.1:8000/map-search" class="suggestion-button d-flex align-items-center justify-content-center ">
                    <i class="bi bi-geo-alt-fill suggestion-map"></i>
                    @lang("Search on Map")
                </a>

            </div>

        </div>
        <div class="row beach-items-section">
            @foreach($beaches as $beach)
                <div class="col-md-4 mb-3">
                    <a href="{{ route('sites.beach.single', ['id' => $beach->id, 'fromProfile' => true]) }}">
                        <div class="card">
                            <div class="cart-header">
                                <h5 class="card-title">{{ $beach->name}}</h5>
                            </div>
                            <div class="post-image-favorite">
                                <img src="{{ route('sites.images.show', ['folder' => 'beaches', 'filename' => $beach->cover_image]) }}"
                                    class="card-img-top" alt="...">
                                <div class="location-post d-flex">
                                    <img src="/assets/images/post-location.png" alt="location">
                                    <p>{{ $beach->location}}</p>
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
                                    class="btn card-btn">@lang("Book Now")</a>
                                <p class="card-price">{{ number_format($beach->umbrella_price) }} @lang("ALL/umbrella")</p>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach

            <!-- Custom Pagination -->
            @if ($beaches->lastPage() > 1)
                <div class="pagination-container pagination-beaches">
                <span class="pagination-info">
                    {{ min($beaches->perPage() * $beaches->currentPage(), $beaches->total()) }}
                    of {{ $beaches->total() }}
                </span>
                    <ul class="pagination">
                        <!-- Previous Button -->
                        @if ($beaches->currentPage() > 1)
                            <li><a href="{{ $beaches->previousPageUrl() }}" class="pagination-link page-icon-first">&lt;</a></li>
                        @endif

                        <!-- First Page -->
                        <li><a href="{{ $beaches->url(1) }}" class="pagination-link {{ $beaches->currentPage() == 1 ? 'active' : '' }}">1</a></li>

                        <!-- Left Ellipsis -->
                        @if ($beaches->currentPage() > 4)
                            <li>
                                <a href="{{ $beaches->url($beaches->currentPage() - 2) }}" class="pagination-link dots">...</a>
                            </li>
                        @endif

                        <!-- Middle Pages -->
                        @for ($i = max(2, $beaches->currentPage() - 2); $i <= min($beaches->lastPage() - 1, $beaches->currentPage() + 2); $i++)
                            <li>
                                <a href="{{ $beaches->url($i) }}" class="pagination-link {{ $beaches->currentPage() == $i ? 'active' : '' }}">
                                    {{ $i }}
                                </a>
                            </li>
                        @endfor

                        <!-- Right Ellipsis -->
                        @if ($beaches->currentPage() < $beaches->lastPage() - 3)
                        <li>
                            <a href="{{ $beaches->url($beaches->currentPage() + 2) }}" class="pagination-link dots">...</a>
                        </li>
                        @endif

                        <!-- Last Page -->
                        <li><a href="{{ $beaches->url($beaches->lastPage()) }}" class="pagination-link {{ $beaches->currentPage() == $beaches->lastPage() ? 'active' : '' }}">{{ $beaches->lastPage() }}</a></li>

                        <!-- Next Button -->
                        @if ($beaches->hasMorePages())
                            <li><a href="{{ $beaches->nextPageUrl() }}" class="pagination-link page-icon-last">&gt;</a></li>
                        @endif
                    </ul>
                </div>
            @endif
        </div>

    </div>
</div>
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
            updateMap(locationName); // Update the map based on selected location
        });

        $('#view-more').on('click', function () {
            page++;
            loadBusinesses(page, locationName);
        });

        var baseUrl = "{{ route('sites.beach.single', ':id') }}?fromProfile=1";
        var imageRoute = "{{ route('sites.images.show', ['folder' => 'beaches', 'filename' => ':filename']) }}";

        function loadBusinesses(page, locationName) {
            $.ajax({
                url: '{{ route(name: "sites.filter.beaches") }}',
                type: 'GET',
                data: { location_name: locationName, page: page },
                success: function (response) {
                    if (page === 1) {
                        $('.beach-items-section').empty();
                    }
                    $.each(response.beaches, function (index, beach) {
                        var beachUrl = baseUrl.replace(':id', beach.id);
                        var coverImageUrl = imageRoute.replace(':filename', beach.cover_image);
                        var beachPrice = parseFloat(beach.umbrella_price).toLocaleString('en-US');
                        var beachHtml = `
                        <div class="col-md-4 mb-3">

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
                                            <a href="#">
                                                <i class="fa-regular fa-heart"></i>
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
                    `;
                        $('.beach-items-section').append(beachHtml);
                    });

                    if (!response.hasMorePages) {
                        $('#view-more').hide();
                    } else {
                        $('#view-more').show();
                    }
                }
            });
        }

        // Initialize the map
        var map = L.map('map').setView([40.1569, 19.6090], 13); // Default center (Drymades Beach)

        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
        }).addTo(map);

        // Default marker
        var defaultMarker = L.marker([40.1569, 19.6090]).addTo(map);
        defaultMarker.bindPopup('Drymades Beach').openPopup();

        // Function to update the map based on selected location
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
                // If no specific location is selected, set the view to default location
                map.setView([40.1569, 19.6090], 13);
            }
        }
    });

</script>

@endsection
