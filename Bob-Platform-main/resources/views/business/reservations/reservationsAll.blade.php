@extends('business.layouts.master')
@section('content')

    <h3 class="title-beach-section pt-5">@lang("Bookings")</h3>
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
                                <td><span class="status arrived">{{ $item->reservation->status }}</span></td>
                                <td>
                                    <div class="look-data-icon view-reservation"
                                        data-reservation-id="{{ $item->reservation->id }}"
                                        data-customer-name="{{ $item->reservation->name }}"
                                        data-customer-email="{{ $item->reservation->email }}"
                                        data-customer-phone="{{ $item->reservation->phone }}"
                                        data-umbrella-number="{{ $item->umbrella->unique_number }}"
                                        data-accessories="1 Karrige"
                                        data-arrival-time="{{ $item->reservation->arrive_time }}"
                                        data-price="25"
                                        data-status="{{ $item->reservation->status }}">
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
                @if ($reservations->lastPage() > 1)
                    <div class="pagination-container pagination-reservations">
                    <span class="pagination-info">
                        {{ min($reservations->perPage() * $reservations->currentPage(), $reservations->total()) }} 
                        of {{ $reservations->total() }}
                    </span>

                        <ul class="pagination">
                            {{-- Previous Page --}}
                            @if ($reservations->currentPage() > 1)
                                <li><a class="pagination-link" href="{{ $reservations->previousPageUrl() }}">&lt;</a></li>
                            @endif

                            {{-- First Page --}}
                            @if ($reservations->currentPage() > 3)
                                <li><a class="pagination-link" href="{{ $reservations->url(1) }}">1</a></li>
                            @endif

                            {{-- Left Dots (Jump 2 Pages Back) --}}
                            @if ($reservations->currentPage() > 4)
                                <li>
                                    <a class="pagination-link" href="{{ $reservations->url($reservations->currentPage() - 2) }}">...</a>
                                </li>
                            @endif

                            {{-- Page Numbers (Show 5 Numbers Around the Current Page) --}}
                            @for ($i = max(1, $reservations->currentPage() - 2); $i <= min($reservations->lastPage(), $reservations->currentPage() + 2); $i++)
                                <li>
                                    <a class="pagination-link" href="{{ $reservations->url($i) }}" class="{{ $i == $reservations->currentPage() ? 'active' : '' }}">{{ $i }}</a>
                                </li>
                            @endfor

                            {{-- Right Dots (Jump 2 Pages Forward) --}}
                            @if ($reservations->currentPage() < $reservations->lastPage() - 3)
                                <li>
                                    <a class="pagination-link" href="{{ $reservations->url($reservations->currentPage() + 2) }}">...</a>
                                </li>
                            @endif

                            {{-- Last Page --}}
                            @if ($reservations->currentPage() < $reservations->lastPage() - 2)
                                <li><a class="pagination-link" href="{{ $reservations->url($reservations->lastPage()) }}">{{ $reservations->lastPage() }}</a></li>
                            @endif

                            {{-- Next Page --}}
                            @if ($reservations->currentPage() < $reservations->lastPage())
                                <li><a class="pagination-link" href="{{ $reservations->nextPageUrl() }}">&gt;</a></li>
                            @endif
                        </ul>
                    </div>
                @endif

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
                    <h4 id="modalCustomerName"></h4>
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
                        <span id="modalStatus" class="badge"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection



@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".view-reservation").forEach(function (element) {
            element.addEventListener("click", function () {
                // Get data attributes from the clicked element
                let reservationId = this.getAttribute("data-reservation-id");
                let customerName = this.getAttribute("data-customer-name");
                let customerEmail = this.getAttribute("data-customer-email");
                let customerPhone = this.getAttribute("data-customer-phone");
                let umbrellaNumber = this.getAttribute("data-umbrella-number");
                let accessories = this.getAttribute("data-accessories");
                let arrivalTime = this.getAttribute("data-arrival-time");
                let price = this.getAttribute("data-price");
                let status = this.getAttribute("data-status");

                // Populate the modal with data
                document.getElementById("modalReservationId").textContent = reservationId;
                document.getElementById("modalCustomerName").textContent = customerName;
                document.getElementById("modalCustomerEmail").textContent = customerEmail;
                document.getElementById("modalCustomerPhone").textContent = customerPhone;
                document.getElementById("modalUmbrellaNumber").textContent = umbrellaNumber;
                document.getElementById("modalAccessories").textContent = accessories;
                document.getElementById("modalArrivalTime").textContent = arrivalTime;
                document.getElementById("modalPrice").textContent = price;

                // Status Styling
                let modalStatus = document.getElementById("modalStatus");
                modalStatus.textContent = status;
                modalStatus.className = "badge"; // Reset previous class
                if (status === "Arrived") {
                    modalStatus.classList.add("bg-success");
                } else {
                    modalStatus.classList.add("bg-warning", "text-dark");
                }

                // Show Bootstrap Modal
                let modal = new bootstrap.Modal(document.getElementById("reservationModal"));
                modal.show();
            });
        });
    });
</script>
@endsection
