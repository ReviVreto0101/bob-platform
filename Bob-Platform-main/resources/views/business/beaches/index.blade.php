@extends('business.layouts.master')
@section('content')
    @if ($role == 'Main Manager' || $role == 'General Manager')
        <div class="row desktop">
            <!-- Card 1 -->
            <div class="col-md-4">
                <div class="card shadow-sm info-card-dashboard">
                    <div class="card-body text-center d-flex align-items-center">
                        <span class="text-percentage">0%</span>
                        <img src="{{ asset('assets/images/umbrella-dashboard.png') }}" alt="icon">
                        <div>
                            <h5 class="card-title-info">@lang("Bookings today")</h5>
                            <p class="card-text-info">1300 ALL</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="col-md-4">
                <div class="card shadow-sm info-card-dashboard">
                    <div class="card-body text-center d-flex align-items-center">
                        <span class="text-percentage">0%</span>
                        <img src="{{ asset('assets/images/umbrella-dashboard.png') }}" alt="icon">
                        <div>
                            <h5 class="card-title-info">@lang("Customers today")</h5>
                            <p class="card-text-info">0</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="col-md-4">
                <div class="card shadow-sm info-card-dashboard">
                    <div class="card-body text-center d-flex align-items-center">
                        <span class="text-percentage">0%</span>
                        <img src="{{ asset('assets/images/umbrella-dashboard.png') }}" alt="icon">
                        <div>
                            <h5 class="card-title-info">@lang("Free places")</h5>
                            <p class="card-text-info">0</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile view -->
        <div class="row business-mobile telephone">
            <div class="col-12">
                <div class="card shadow-sm info-card-dashboard-mobile">
                    <span class="text-percentage">0%</span>
                    <div class="card-body text-center d-flex align-items-center">
                        <img class="image-card-body" src="{{ asset('assets/images/umbrella-dashboard.png') }}"
                            alt="icon">
                        <div>
                            <h5 class="card-title-info">@lang("Bookings today")</h5>
                            <p class="card-text-info">0.00 ALL</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card shadow-sm info-card-dashboard-mobile">
                    <div class="card-body text-center d-flex align-items-center">
                        <span class="text-percentage">0%</span>
                        <img class="image-card-body" src="{{ asset('assets/images/umbrella-dashboard.png') }}"
                            alt="icon">
                        <div>
                            <h5 class="card-title-info">@lang("Customers today")</h5>
                            <p class="card-text-info">0</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card shadow-sm info-card-dashboard-mobile">
                    <span class="text-percentage">0%</span>
                    <div class="card-body text-center d-flex align-items-center">
                        <img class="image-card-body" src="{{ asset('assets/images/umbrella-dashboard.png') }}"
                            alt="icon">
                        <div>
                            <h5 class="card-title-info">@lang("Free places")</h5>
                            <p class="card-text-info">0</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="beach-content mt-2 shadow-sm">
        @if ($role == 'Main Manager' || $role == 'General Manager')
            <h3 class="title-beach-section pt-4">@lang("Beach")</h3>
            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="create-beach">
                        @if (empty($beach))
                            <a href="{{ route('business.beaches.create') }}">@lang("Create the beach")</a>
                        @else
                            <a href="{{ route('business.beaches.edit', $beach->id) }}">@lang("Manage the beach")</a>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <div class="booking-view-more">
            <h3 class="title-beach-section">@lang("Bookings")</h3>
            @if($totalReservations > 1)
                <div class="view-more-bookings">
                    <a href="{{ route('business.reservations.reservationsAll') }}">@lang("View More")</a>
                </div>
            @endif
        </div>

        <div class="row mt-3">
            <div class="col-md-12">
                <div class="table-beach">
                    <table class="desktop">
                        <thead>
                            <tr>
                                <th>@lang("Name")</th>
                                <th>@lang("Reserved umbrella")</th>
                                <th>@lang("Extra accessories")</th>
                                <th>@lang("Phone number")</th>
                                <th>@lang("Email")</th>
                                <th>@lang("Arrival time")</th>
                                <th>@lang("Status")</th>
                                <th>@lang("Actions")</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reservations as $item)
                                <tr class="data-of-reservations">
                                    <td>{{ $item->reservation->name }}</td>
                                    <td>{{ $item->umbrella->unique_number }}</td>
                                    <td>1 Karrige</td>
                                    <td>{{ $item->reservation->phone }}</td>
                                    <td>{{ $item->reservation->email }}</td>
                                    <td>{{ $item->reservation->arrive_time }}</td>
                                    <td>      
                                        <span @class([
                                        'status',
                                        'arrived' => $item->status === 'Arrived',
                                        'pending' => $item->status === 'Pending',
                                        'canceled' => $item->status === 'Canceled',
                                    ])>
                                    {{ $item->status }}
                                    </span></td>
                                    <td>
                                        <div class="look-data-icon view-reservation"
                                            data-reservation-id="{{ $item->reservation->id }}"
                                            data-customer-name="{{ $item->reservation->name }}"
                                            data-customer-surname="{{ $item->reservation->surname }}"
                                            data-customer-email="{{ $item->reservation->email }}"
                                            data-customer-phone="{{ $item->reservation->phone }}"
                                            data-umbrella-id="{{ $item->umbrella->id }}"
                                            data-umbrella-number="{{ $item->umbrella->unique_number }}"
                                            data-accessories="1 Karrige"
                                            data-arrival-time="{{ $item->reservation->arrive_time }}"
                                            data-price="25"
                                            data-status="{{ $item->status }}">
                                            <img src="{{ asset('assets/images/look-eye.png') }}" alt="icon">
                                            <p>View</p>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">@lang("No reservations available.")</td>
                                </tr>
                            @endforelse
                        </tbody>                       
                    </table>

                    <!-- Custom Pagination -->
          

                    <!-- Mobile table beach -->
                    <table class="mobile">
                        <thead>
                            <tr>
                                <th>@lang("Name")</th>
                                <th>@lang("Umbrella")</th>
                                <th>@lang("Status")</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reservations as $item)
                                <tr class="data-of-reservations">
                                    <td>{{ $item->reservation->name }}</td>
                                    <td>{{ $item->umbrella->unique_number }}</td>
                                    <td><span class="status arrived">{{ $item->reservation->status }}</span></td>
                                </tr>
                            @empty
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @if ($role == 'Main Manager' || $role == 'General Manager')
            <h3 class="title-beach-section pt-5">@lang("Profit chart")</h3>
            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="graphic-beach">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
            </div>
        @endif
    </div>


    <!-- Modal -->
<div id="reservationModal" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content p-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="modal-title">@lang("Reservations") #<span id="modalReservationId"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <hr>
            <div class="modal-body both-side-modal">
                <div class="left-side-modal">
                    <input type="hidden" id = "umbrellaId" name="umbrellaId" value="" />
                    <h4 id="modalCustomerName"></h4>
                    <h4 id="modalCustomerSurname"></h4>
                    <p id="modalCustomerEmail"></p>
                    <p id="modalCustomerPhone"></p>
                    <h5>Lorem Ipsum</h5>
                    <p style="max-width: 240px;">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                </div>
                <div class="right-side-modal">
                    <h3><span id="modalPrice"></span>€</h3>

                    <div class="data-of-umbrella">
                        <p style="padding-right: 5px;">@lang('Umbrella Number'):</p>
                        <p id="modalUmbrellaNumber"></p>
                    </div>
                    <div class="data-of-umbrella">
                        <p style="padding-right: 5px;">@lang('Accessories'):</p>
                        <p id="modalAccessories"></p>
                    </div>

                    <div class="data-of-umbrella">
                        <p style="padding-right: 5px;">@lang('Arrival Time'):</p>
                        <p id="modalArrivalTime"></p>
                    </div>

                    <div class="status-modal">
                        <p>@lang('Status')</p>
                        <select id="modalStatusSelect">
                            <option value="Pending">Pending</option>
                            <option value="Arrived">Arrived</option>
                            <option value="Canceled">Canceled</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
<script>
    new Chart(document.getElementById("line-chart"), {
        type: 'line',
        data: {
            labels: [1500, 1600, 1700, 1750, 1800, 1850, 1900, 1950, 1999, 2050],
            datasets: [{
                data: [86, 114, 106, 106, 107, 111, 133, 221, 783, 2478],
                label: "Africa",
                borderColor: "#3e95cd",
                fill: false
            }, {
                data: [282, 350, 411, 502, 635, 809, 947, 1402, 3700, 5267],
                label: "Asia",
                borderColor: "#8e5ea2",
                fill: false
            }, {
                data: [168, 170, 178, 190, 203, 276, 408, 547, 675, 734],
                label: "Europe",
                borderColor: "#3cba9f",
                fill: false
            }, {
                data: [40, 20, 10, 16, 24, 38, 74, 167, 508, 784],
                label: "Latin America",
                borderColor: "#e8c3b9",
                fill: false
            }, {
                data: [6, 3, 2, 2, 7, 26, 82, 172, 312, 433],
                label: "North America",
                borderColor: "#c45850",
                fill: false
            }]
        },
        options: {
            title: {
                display: true,
                text: 'World population per region (in millions)'
            }
        }
    });
</script> -->
@section('scripts')
    <script>
        const ctx = document.getElementById('lineChart').getContext('2d');
        const lineChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Fitimet',
                    data: [100, 200, 300, 400, 250, 500, 450, 350, 400, 200, 350, 450],
                    fill: true,
                    backgroundColor: 'rgba(0, 255, 255, 0.2)',
                    borderColor: 'rgba(0, 255, 255, 1)',
                    tension: 0.5 // Smoothing curve
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            display: true // Disables y-axis grid lines
                        }
                    },
                    x: {
                        grid: {
                            display: false // You can also disable x-axis grid lines if needed
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false // Hide the legend
                    }
                }
            }
        });
        $(document).ready(function () {
            // Handle reservation view click
            $(document).on("click", ".view-reservation", function () {
                let reservationId = $(this).data("reservation-id");
                let customerName = $(this).data("customer-name");
                let customerEmail = $(this).data("customer-email");
                let customerPhone = $(this).data("customer-phone");
                let umbrellaNumber = $(this).data("umbrella-number");
                let umbrellaId = $(this).data("umbrella-id");
                let accessories = $(this).data("accessories");
                let arrivalTime = $(this).data("arrival-time");
                let price = $(this).data("price");
                let status = $(this).data("status");

                // Populate modal fields
                $("#modalReservationId").text(reservationId);
                $("#modalCustomerName").text(customerName);
                $("#modalCustomerEmail").text(customerEmail);
                $("#modalCustomerPhone").text(customerPhone);
                $("#modalUmbrellaNumber").text(umbrellaNumber);
                $("#umbrellaId").val(umbrellaId);
                $("#modalAccessories").text(accessories);
                $("#modalArrivalTime").text(arrivalTime);
                $("#modalPrice").text(price);

                // Populate Status Dropdown
                $("#modalStatusSelect").val(status).attr("data-reservation-id", reservationId);

                // Show Modal
                $("#reservationModal").modal("show");
            });

            // Auto-update status on change
            $(document).on("change", "#modalStatusSelect", function () {
                let reservationId = $(this).data("reservation-id");
                let newStatus = $(this).val();
                let umbrellaId = $("#umbrellaId").val();

                $.ajax({
                    url: `/business/update-reservation-status/${reservationId}`,
                    method: "POST",
                    data: {
                        status: newStatus,
                        umbrella_id: umbrellaId,
                        _token: $('meta[name="csrf-token"]').attr("content")
                    },
                    success: function (response) {
                        console.log(response)
                        if (response.success) {
                            console.log(response)
                            console.log(response.reservation_id)
                            let reservationId = response.reservation_id; // If you include this in the response
                            let umbrellaId = response.umbrella_id;
                            let newStatus = response.status;

                            let statusBadge = $(`.view-reservation[data-reservation-id="${reservationId}"][data-umbrella-id="${umbrellaId}"]`)
                                .closest("tr").find(".status");

                            statusBadge.text(newStatus).removeClass("arrived pending canceled");

                            if (newStatus === "Arrived") {
                                statusBadge.addClass("arrived");
                            } else if (newStatus === "Canceled") {
                                statusBadge.addClass("canceled");
                            } else {
                                statusBadge.addClass("pending");
                            }

                            // Close the modal
                            $("#reservationModal").modal("hide");
                        } else {
                            alert("Failed to update status.");
                        }
                    },
                    error: function (xhr) {
                        console.error(xhr.responseText);
                        alert("An error occurred while updating the status.");
                    }
                });
            });
        });


    </script>
@endsection
