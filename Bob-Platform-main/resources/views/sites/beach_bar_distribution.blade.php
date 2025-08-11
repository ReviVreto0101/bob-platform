@extends('sites.layouts.master')

@section('title', 'Beach Bars')

@section('navbar')
@include('sites.partials.nav_theme_2')
@endsection
@section('content')

<style>
    body {
        background-image: none;
    }

    .daterangepicker {
        width: 752px;
        height: 470px;
        border-radius: 9px;
        border: none;
        background: #FFF;
        box-shadow: 0px 16px 23.5px 0px rgba(0, 0, 0, 0.15);
    }

    .daterangepicker .drp-calendar {
        max-width: 372px;
    }


    .daterangepicker .drp-calendar.left {
        padding: 16px 0 16px 16px;
    }

    .daterangepicker .drp-calendar.right {
        padding-top: 16px;
        padding-left: 28px;
        padding-right: 16px;
    }

    .daterangepicker .calendar-table th,
    .daterangepicker .calendar-table td {
        padding: 4px 14px;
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


    .daterangepicker .drp-buttons {
        border-top: none;
    }

    .daterangepicker .drp-buttons {
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .daterangepicker .drp-buttons .btn {
        padding: 5px 16px 5px 20px;
        width: 117px;
        height: 51px;
        border-radius: 10px;
        font-weight: 500;
        line-height: normal;
        font-size: 14px;
    }

    .drp-buttons button:nth-of-type(2) {
        border-color: #3A9AAF;
        background-color: white;
        color: #3A9AAF;
        margin-right: 16px;
    }

    .daterangepicker .drp-calendar .calendar-table thead tr:first-child th.month {
        color: #828282;
        text-align: center;
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
    }

    .daterangepicker .drp-calendar .calendar-table thead tr:nth-child(2) {

        font-size: 11px;
        font-style: normal;
        font-weight: 500;
        line-height: 11px;
        letter-spacing: 0.32px;
        text-transform: uppercase;
    }

    .daterangepicker .drp-calendar .calendar-table tbody td {
        text-align: center;
        vertical-align: middle;
        min-width: 32px;
        width: 37px;
        height: 37px;
        line-height: 32px;
        font-size: 14px;
        border: 1px solid transparent;
        cursor: pointer;
    }
</style>


<section class="section-beach-sidebar">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 umbrella-select">
                    @php
                        $allReservations = Session::get('reservations', []);
                        $reservations = collect($allReservations)->where('beach_id', $beach->id);
                        $reservedUmbrellaIds = $reservations->pluck('umbrella_id')->toArray();

                    @endphp
                    <div class="beach-sidebar-header d-flex align-items-center justify-content-start">
                        <a href="{{ route('sites.beach.single', ['id' => $beach->id]) }}@if(request('start_date') && request('end_date'))?start_date={{ request('start_date') }}&end_date={{ request('end_date') }}@endif">           
                            <img src="/assets/images/beach_return_back.png" alt="beach_return_back" class="me-1">
                        </a>
                        <!-- <img src="/assets/images/beach_return_back.png" alt="beach_return_back" class="me-1"> -->
                        <h1 class="beach-sidebar-title">{{ $beach->name }}
                        </h1>
                    </div>
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="beach-sidebar-left d-flex gap-3">
                            <div class="beach-sidebar-date">
                                <div class="form-group position-relative">
                                    <input type="text" name="datefilter" value="" class="form-control bg-white date-filter" required
                                        readonly />
                                    <img src="/assets/images/solar_calendar-outline.png" alt="calendar icon"
                                        class="position-absolute">
                                </div>
                            </div>

                            @if($reservations->isNotEmpty())
                                @foreach($reservations as $reservation)
                                    <div class="beach-sidebar-choose {{ !empty($reservation) ? 'small-width' : '' }}"
                                        id="reservation-{{ $reservation['umbrella_id'] }}">
                                        <div class="form-group position-relative">
                                            <img src="/assets/images/reservation_umbrella.png" alt="reservation umbrella"
                                                class="me-1 position-absolute">
                                            <input type="text"
                                                value="{{ $reservation['umbrella_name'] ?? 'Cadra' }}{{ $reservation['umbrella_id'] ?? '' }}"
                                                class="form-control">
                                            <button type="button" class="close-btn"
                                                onclick="removeReservation({{ $reservation['umbrella_id']}})" aria-label="Close"
                                                style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: transparent; border: none; color: #ccc; cursor: pointer;">
                                                ×
                                            </button>
                                        </div>

                                    </div>
                                @endforeach
                            @else
                                <div class="beach-sidebar-choose" id="empty_umbrella">
                                    <div class="form-group position-relative">
                                        <img src="/assets/images/reservation_umbrella.png" alt="reservation umbrella"
                                            class="me-1 position-absolute">
                                        <input type="text" class="form-control"
                                             placeholder='@lang("Choose on the umbrella for rezervation")'>
                                    </div>

                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-4 text-md-end">
                        <div class="beach-sidebar-reservation">
                            <button type="button" id="reserveButton"
                                class="btn-reservation text-white {{ $reservedUmbrellaIds ? 'reserved' : '' }}"
                                onclick="window.location.href='{{ route('cart') }}'" {{ empty($reservedUmbrellaIds) ? 'disabled' : '' }}>Rezervo tani</button>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-umbrella-reservation">
    <div class="zone-umbrella">
        @foreach($zones as $zone)
            <div class="zone-manual">
                <div class="grid grid-1 grid-single-column">
                    @for ($row = 1; $row <= $zone->row_count; $row++)  
                        <div class="umbrella-row">
                            @for ($col = 1; $col <= $zone->column_count; $col++)  <!-- Loop through each column -->
                                @php
                                    $umbrella = $zone->umbrellas->filter(function($umbrella) use ($row, $col) {
                                        return $umbrella->row == $row && $umbrella->column == $col;
                                    })->first();

                                    $isReserved = in_array($umbrella->id, $reservedUmbrellas);
                                    if ($isReserved) {
                                        $umbrella->status = App\Enums\UmbrellaStatus::OCCUPIED;
                                    }
                                    $statusEnum = $umbrella->status;
                                @endphp
                                <div class="box-umbrella" data-umbrella-id="{{ $umbrella->id }}" data-zone-id="{{ $zone->id }}"
                                    data-row="{{ $row }}" data-umbrella="{{ $umbrella->unique_number }}"
                                    data-price="{{ number_format($umbrella->price, 0, '', ',') }}" data-beach-id="{{ $beach->id }}">
                                    <div class="id_umbrella">
                                        <p>{{ $umbrella->unique_number }}</p>
                                    </div>
                                    <img src="{{ $umbrella->status->imagePath() }}" alt="Umbrella">
                                    <div class="status_umbrella">
                                        <p>{{ $umbrella->status->label() }}</p>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    @endfor
                </div>
            </div>
        @endforeach
    </div>
</section>




<!-- Side modal for displaying umbrella details -->
<div class="side-modal" id="umbrella-modal">

    <div class="side-modal-header">
        <div class="side-modal-heading d-flex align-items-center justify-content-between">
            <h2> @lang("Umbrella")</h2>
            <div class="side-modal-close">X</div>
        </div>
        <input type="hidden" id="beach-id" name="beach_id" value="" />

        <input type="hidden" id="umbrella-id" name="umbrella_id" value="" />
        <p><span id="umbrella-number" class="umbrella-number"></span></p>
        <p class="non-refundable"> <img src="/assets/images/box_info.png" alt="Warning Icon" class="me-1"> 
        @lang ("Non-refundable")</p>
         
        <p class="non-refundable-message"> @lang ("In case of cancellation of the umbrella, this beach bar will not refund your payment.")
          
        </p>
    </div>
    <div class="side-modal-body">
        <div class="beach-items">
            <img src="/assets/images/bech_bed.png" alt="@lang("Beach Beds")">
            <div class="beach-item">
                <p class="beach-beds m-0">@lang("Beach Beds")</p>
                <span>2</span>
            </div>
        </div>
        <div class="beach-info mb-4">
            <p class="m-0">@lang("Each umbrella has 2 shezlong ")</p>
        </div>
        <div class="cost-summary">
            <p>@lang("Umbrella")<span></span></p>
            <p class="fw-bold">@lang("Total")<span></span></p>
        </div>
    </div>
    <div class="side-modal-footer d-flex justify-content-center">
        <button class="confirm-button text-white" onclick="confirmUmbrella()">@lang("Confirmation Umbrella")</button>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(function () {
        var today = moment();
        $('input[name="datefilter"]').daterangepicker({
            autoUpdateInput: false,
            minDate: today,
            locale: {
                cancelLabel: 'Clear'
            }
        });

        function getUrlParameter(name) {
            name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
            const regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
            const results = regex.exec(window.location.search);
            return results === null ? null : decodeURIComponent(results[1].replace(/\+/g, ' '));
        }

        const startDateFromUrl = getUrlParameter('start_date');
        const endDateFromUrl = getUrlParameter('end_date');

        if (startDateFromUrl && endDateFromUrl) {
            const formattedStartDate = moment(startDateFromUrl).format('MM/DD/YYYY');
            const formattedEndDate = moment(endDateFromUrl).format('MM/DD/YYYY');

            // Set the initial value of the input with the date range
            $('input[name="datefilter"]').val(formattedStartDate + ' - ' + formattedEndDate);

            // Optionally, you can also initialize the date range picker with these dates
            $('input[name="datefilter"]').daterangepicker({
                startDate: moment(startDateFromUrl),
                endDate: moment(endDateFromUrl),
                autoUpdateInput: false,
                locale: {
                    cancelLabel: 'Clear'
                }
            });
        } else {
            // Initialize the date range picker without pre-set dates if no URL parameters
            $('input[name="datefilter"]').daterangepicker({
                autoUpdateInput: false,
                locale: {
                    cancelLabel: 'Clear'
                }
            });
        }

        // Update the input value on date selection
        $('input[name="datefilter"]').on('apply.daterangepicker', function (ev, picker) {
            $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
        });

        $('input[name="datefilter"]').on('cancel.daterangepicker', function (ev, picker) {
            $(this).val('');
        });
        // Umbrella click handling
        $(document).ready(function () {

            $('.box-umbrella').on('click', function () {

                const umbrellaStatus = $(this).find('.status_umbrella p').text().toLowerCase();
                if (umbrellaStatus === 'reserved') {
                    return; 
                }
                const zoneId = $(this).data('zone-id');
                const beachId = $(this).data('beach-id');
                const umbrellaId = $(this).data('umbrella-id');
                const rowNumber = $(this).data('row');
                const umbrellaNumber = $(this).data('umbrella');
                const umbrellaPrice = $(this).data('price');

                $('#zone-id').text(zoneId);
                $('#row-number').text(rowNumber);
                $('#umbrella-number').text(umbrellaNumber);
                $('#umbrella-id').val(umbrellaId)
                $('#beach-id').val(beachId);

                // Update price fields dynamically
                $('.cost-summary p:nth-child(1) span').text(`${umbrellaPrice} ALL`); // Update umbrella price
                const totalPrice = umbrellaPrice; // Calculate total price
                $('.cost-summary p:nth-child(2) span').text(`${totalPrice} ALL`); // Update total price

                $('#umbrella-modal').addClass('open');
            });

            $('.side-modal-close').on('click', function () {
                $('#umbrella-modal').removeClass('open');
            });
        });

        // Define confirmUmbrella in the global scope
        function updateReserveButton(isEnabled) {
            const reserveButton = $('#reserveButton');
            if (isEnabled) {
                reserveButton.addClass('reserved').prop('disabled', false);
            } else {
                reserveButton.removeClass('reserved').prop('disabled', true);
            }
        }
        window.confirmUmbrella = function () {
            const umbrellaNumber = $('#umbrella-number').text();
            const dateRange = $('input[name="datefilter"]').val();
            const beachId = $('#beach-id').val();
            console.log(beachId)
            if (!umbrellaNumber || !dateRange) {
                toastr.error('Please select an umbrella and date range first.');
                return;
            }

            $.ajax({
                url: '/reserve-umbrella',
                method: 'POST',
                data: {
                    umbrella_number: umbrellaNumber,
                    date_range: dateRange,
                    beach_id: beachId,
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    if (response.success) {
                        const status = response.status;
        
                        const umbrellaId = response.umbrella_id;
                        const umbrellaElement = $('.box-umbrella[data-umbrella-id="' + umbrellaId + '"]');

                        if (umbrellaElement.length) {
                            // Update the image and status dynamically
                            const statusImages = {
                                'available': '/assets/images/_green_umb.png',
                                'reserved': '/assets/images/_red_umb.png',
                                'occupied': '/assets/images/_yellow_umb.png'
                            };

                            umbrellaElement.find('img').attr('src', statusImages[status]);
                            umbrellaElement.find('.status_umbrella p').text(status.charAt(0).toUpperCase() + status.slice(1));
                        }
                        // Remove the "no reservation" placeholder div if it exists
                        hidePlaceholder();

                        // Add new reservation div
                        const reservationHtml = `
                            <div class="beach-sidebar-choose small-width" data-umbrella-id="${umbrellaId}">
                                <div class="form-group position-relative">
                                    <img src="/assets/images/reservation_umbrella.png" alt="reservation umbrella" class="me-1 position-absolute">
                                    <input type="text" value="Cadra ${umbrellaNumber}" class="form-control">
                                    <button type="button" class="close-btn" onclick="removeReservation(${umbrellaId})" aria-label="Close" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: transparent; border: none; color: #ccc; cursor: pointer;">
                                        ×
                                    </button>
                                </div>
                            </div>`;

                        $('.beach-sidebar-left').append(reservationHtml);
                        updateReserveButton(true);
                        $('#umbrella-modal').removeClass('open');
                    } else {
                        toastr.error(response.message);
                    }
                }
            });
        };

        // Function to remove a reservation
        window.removeReservation = function (umbrellaId) {
            $.ajax({
                url: '/remove-reservation',
                method: 'POST',
                data: {
                    umbrella_id: umbrellaId,
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    if (response.success) {
                        console.log('umbrella id', umbrellaId);
                        // Remove the reservation div
                        // $('.beach-sidebar-choose[data-umbrella-id="' + umbrellaId + '"]').remove();
                        const reservationDiv = $('.beach-sidebar-choose[data-umbrella-id="' + umbrellaId + '"]');
                        const umbrellaElement = $('.box-umbrella[data-umbrella-id="' + umbrellaId + '"]');

                        if (umbrellaElement.length) {
                            umbrellaElement.find('img').attr('src', '/assets/images/_green_umb.png');
                            umbrellaElement.find('.status_umbrella p').text('Available');
                        }
                        $('#reservation-' + umbrellaId).remove();


                        // Check if the reservation div has the small-width class and remove it
                        if (reservationDiv.hasClass('small-width')) {
                            reservationDiv.hide();
                        }
                        reservationDiv.remove();
                        // If no reservations are left, show the "no reservation" placeholder
                        if ($('.beach-sidebar-choose.small-width').length === 0) {
                            
                            $('#empty_umbrella').show();
                              updateReserveButton(false);
                        }

                    } else {
                        alert('Failed to remove the reservation.');
                    }
                }
            });
        };



        function hidePlaceholder() {
            const placeholder = $('#empty_umbrella');
            if (placeholder.length) { // Check if the element exists
                placeholder.css('display', 'none');
            }
        }

    });
</script>

@endsection