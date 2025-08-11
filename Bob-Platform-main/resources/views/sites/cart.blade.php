@extends('sites.layouts.master')

<!-- @section('title', 'Beach Bars') -->

@section('navbar')
@include('sites.partials.nav_theme_2')
@endsection
@section('content')
<style>
    body {
        background-image: none;
        background-color: #f8f9fa;
    }
  .iti--allow-dropdown{
        width: 100% ;
    }
</style>
<section class="complete-reservation-form">
   <div class="container">
      <div class="row">
         <div class="col-12">
            <div class="row">
               <div class="col-lg-6 mb-3">
                  <div class="complete-personal-details">
                     <div class="card p-5 border-0">
                        <div class="card-header bg-white border-0">
                           <h3 class="card-heading mb-3">@lang("Complete your personal details")</h3>
                        </div>
                        <div class="card-body">
                           <div class="row mb-4">
                              <div class="col-lg-6">
                                 <label class="form-label">@lang("Name")</label>
                                 <input type="text" class="form-control" name="name" placeholder="@lang('Your name')">
                              </div>
                              <div class="col-lg-6">
                                 <label class="form-label">@lang("Surname")</label>
                                 <input type="text" class="form-control" name="lastname"
                                    placeholder="@lang('Your surname')">
                              </div>
                           </div>
                           <div class="mb-4">
                              <label class="form-label">@lang("Phone Number")</label>
                              <input type="tel" id="phone" name="phone" class="form-control"
                                 placeholder="@lang('Enter your phone number')">
                           </div>
                           <div class="mb-4">
                              <label class="form-label">@lang("Email")</label>
                              <input type="email" class="form-control" name="email" placeholder="@lang('Email')">
                           </div>
                           <!-- <div class="mb-3">
                              this field we need for later
                              <label for=" codi" class="form-label invisible"></label>
                              <select class="form-select" id=" codi" name="codi">
                                  <option>Kodi Promocional</option>
                                  <option>123</option>

                              </select>
                              </div> -->
                           <div class="mb-4">
                              <label for="appt" class="form-label">@lang("The time arrived")</label>
                              <input type="time" id="appt" name="appt" placeholder="@lang('Choose time')"
                                 class="form-control">
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 mb-3">
               <div class="complete-summery-rezervation">
                  <div class="card border-0">
                     <div class="card-header bg-white px-5 pt-5">
                           <h3 class="card-heading mb-3">@lang("Summary")</h3>
                     </div>
                     <div class="card-body p-0">
                           <div class="summery-cost">
                              @foreach ($reservations as $reservation)
                                 <div class="umbrella-item" data-umbrella-id="{{ $reservation['umbrella_id'] }}">
                                       <div class="summary-location px-5 my-4">
                                          <h5 class="location-name" data-beach-id="{{ $reservation['beach_id'] }}">
                                             {{ $reservation['beach_name'] }}
                                          </h5>
                                          <p class="summary-date" data-date-range="{{ $reservation['date_range'] }}">
                                             {{ \Carbon\Carbon::createFromFormat('m/d/Y', explode(' - ', $reservation['date_range'])[0])->format('d M Y') }}
                                          </p>
                                       </div>
                                       <div class="summary-umbrella px-5 py-4 mb-4">
                                          <div class="d-flex align-items-center justify-content-between">
                                             <h5 class="umbrella-id" data-umbrella-id="{{ $reservation['umbrella_id'] }}">
                                                   @lang("Umbrella") {{ $reservation['umbrella_number'] }}
                                             </h5>
                                             <button class="umbrella-remove p-0 border-0" onclick="removeUmbrella({{ $reservation['umbrella_id'] }})">
                                                   <img src="/assets/images/remove_icon.png" alt="remove umbrella">
                                             </button>
                                          </div>
                                          <div class="d-flex justify-content-between">
                                             <span class="bed-umbrella">@lang("Beach Beds")</span>
                                             <span class="number-umbrella">2</span>
                                          </div>
                                       </div>
                                       <div class="summary-beds px-5 mb-4">
                                          <div class="d-flex justify-content-between" data-price="{{ number_format($reservation['price'], 2) }}">
                                             <span>@lang("Beach Beds")</span>
                                             <span class="price">{{ number_format($reservation['price'], 0, '', ',') }} ALL</span>
                                          </div>
                                       </div>
                                 </div>
                              @endforeach
                              <div class="summary-price d-flex align-items-center justify-content-between px-5 my-4">
                                 <span><strong>@lang("Total")</strong></span>
                                 <span class="price" id="total_price" data-total-price="{{ number_format($totalPrice, 2) }}">
                                       <strong>{{ number_format($totalPrice, 0, '', ',') }} ALL</strong>
                                 </span>
                              </div>
                           </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-6">
               <div class="complete-payment-reservation">
                  <div class="card p-5 border-0">
                     <div class="card-header bg-white border-0 ">
                        <h3 class="card-heading">@lang("Pay for reservation")</h3>
                     </div>
                     <div class="card-body">
                        <div class="card-payment-cash card-payment-option mb-3 d-flex align-items-center justify-content-between">
                           <div class="form-check">
                              <input class="form-check-input me-2" type="radio" name="payment_method" value="" id="paycash"
                                 class="form-control">
                              <label class="form-check-label" for="paycash">@lang("Pay when you arrive at place")</label>
                           </div>
                           <img src="/assets/images/hand_cash.png" alt="hand cash">
                        </div>
                        <div class="card-payment-cart card-payment-option mb-3 d-flex align-items-center justify-content-between">
                           <div class="form-check d-flex align-items-center">
                              <input class="form-check-input me-2" type="radio" name="payment_method" value="" id="paycard">
                              <label class="form-check-label" for="paycard">@lang("Payment with Debit/Credit Card")
                              </label>
                           </div>
                           <div class="card-payment-images d-flex align-items-center justify-content-end">
                              <img src="/assets/images/visa.png" alt="visa" class="card-payment-visa">
                              <img src="/assets/images/card.png" alt="master-card" class="card-payment-master">
                           </div>
                        </div>

                        <div id="paymentMethodError" class="invalid-feedback" style="display: none;"></div>
                        <div class="confirm-reservation">
                           <button type="button" id="submitReservations" class="text-white border-0">@lang("Confirmation Reservation")</button>
                        </div>

                     </div>
                     <div class="card-footer bg-white border-0">
                       <div class="text-confirmation">
                       <p> @lang("Confirming you accept the")
                        <span>@lang("Terms and Conditions")</span> @lang("from BOB").<br>
                        @lang("Pay online securely and easily with your Visa and Mastercard credit or debit card.")</p>
                       </div>
                     </div>
                  </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div id="loader" style="display:none;">
         <div class="spinner-border" role="status">
               <span class="sr-only">Loading...</span>
         </div>
      </div>
</section>

@endsection


@section('scripts')
<script>

    document.addEventListener("DOMContentLoaded", function () {
        var phoneInput = document.querySelector("#phone");

        var iti = window.intlTelInput(phoneInput, {
            initialCountry: "al",
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input/build/js/utils.js"
        });


    });

      function removeUmbrella(umbrellaId) {
         // Find the umbrella item container to remove later
         const umbrellaItem = document.querySelector('.umbrella-item[data-umbrella-id="' + umbrellaId + '"]');
         if (!umbrellaItem) {
            console.error("@lang('Umbrella not found')");
            return;
         }

         // AJAX call to remove the reservation from the backend
         $.ajax({
            url: '/remove-reservation', // Your backend route for handling reservation removal
            method: 'POST',
            data: {
                  umbrella_id: umbrellaId,
                  _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                  if (response.success) {
                     // Successfully removed the umbrella from the backend

                     // Remove the umbrella item from the DOM
                     umbrellaItem.remove();

                     // Recalculate the total price after removal
                     recalculateTotalPrice();
                  } else {
                      alert("@lang('Failed to remove the reservation.')");
                  }
            },
            error: function () {
               alert("@lang('An error occurred while removing the reservation.')");
            }
         });
      }

      function recalculateTotalPrice() {
         // Get all the price elements
         const priceElements = document.querySelectorAll('.summary-beds .price');
         let total = 0;

         // Sum the prices of all remaining items
         priceElements.forEach(function (priceElement) {
            const price = parseFloat(priceElement.textContent.replace(',', '').replace(' ALL', ''));
            total += price;
         });

         // Update the total price display
         const totalPriceElement = document.getElementById('total_price');
         totalPriceElement.textContent = total.toFixed(0) + ' ALL';
         totalPriceElement.setAttribute('data-total-price', total.toFixed(2));
      }



function recalculateTotalPrice() {
    // Get all the price elements
    const priceElements = document.querySelectorAll('.summary-beds .price');
    let total = 0;

    // Sum the prices of all remaining items
    priceElements.forEach(function (priceElement) {
        const price = parseFloat(priceElement.textContent.replace(',', '').replace(' ALL', ''));
        total += price;
    });

    // Update the total price display
    const totalPriceElement = document.getElementById('total_price');
    totalPriceElement.textContent = total.toFixed(0) + ' ALL';
    totalPriceElement.setAttribute('data-total-price', total.toFixed(2));
}



    $('#submitReservations').on('click', function (e) {
      e.preventDefault();
      $('#loader').show();
        let totalPrice =$('#total_price').data('total-price');

        totalPrice = totalPrice.replace(',', '');
        totalPrice = parseFloat(totalPrice);
        console.log(totalPrice)
        const reservationData = {
            name: $('input[name="name"]').val(),
            lastname: $('input[name="lastname"]').val(),
            phone: $('input[name="phone"]').val(),
            email: $('input[name="email"]').val(),
            arrive_time: $('input[name="appt"]').val(),
            promo_code: $('#promo_code').val(),
            cashPay: $('#paycash').is(':checked'),
            creditCardPay: $('#paycard').is(':checked'),
            total_price:totalPrice,
            // total_price : $(this).find('.d-flex').data('total-price'),
            umbrellas: [] // This will hold each umbrella's data
        };

        // Loop through each umbrella to gather its specific data
        let reservationsArray = [];

        $('.umbrella-item').each(function () {
            let price = $(this).find('.summary-beds .d-flex').data('price');
            price = price.replace(',', '');
            price = parseFloat(price);
            console.log('price',price)
            let umbrellaData = {
                beach_id: $(this).find('.location-name').data('beach-id'),
                date_range: $(this).find('.summary-date').data('date-range'),
                umbrella_id: $(this).find('.umbrella-id').data('umbrella-id'),
                umbrella_number: $(this).find('.umbrella-id').text().replace('Umbrella ', '').trim(),
                price: price,
                // price: $(this).find('.d-flex').data('price'),
            };

            reservationData.umbrellas.push(umbrellaData);
        });


        console.log('reservationData', reservationData);
        $('input').on('input', function () {
            var fieldElement = $(this);


            fieldElement.removeClass('is-invalid');
            fieldElement.siblings('.invalid-feedback').remove();


            if (fieldElement.attr('name') === 'payment_method') {
                $('#paymentMethodError').hide();
            }
        });


        $('input[name="payment_method"]').on('change', function () {
            $('#paymentMethodError').hide();
            $(this).removeClass('is-invalid');
            $(this).siblings('.invalid-feedback').remove();
        })
        // Send the reservation data via AJAX
        $.ajax({
            url: '/store-reservations',
            type: 'POST',
            contentType: 'application/json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: JSON.stringify(reservationData),
            success: function (data) {
                if (data.html) {
                    $('.content').html(data.html);
                }
            },
            error: function (response) {
                if (response.status === 422) {
                    var errors = response.responseJSON.errors;


                    $.each(errors, function (field, messages) {
                    var fieldElement = $('input[name="' + field + '"]');

                    if (field !== 'payment_method') {
                        fieldElement.addClass('is-invalid');

                        messages.forEach(function (message) {
                            var errorHtml = '<div class="invalid-feedback">' + message + '</div>';
                            fieldElement.after(errorHtml);
                        });
                    }


                    if (field === 'payment_method') {
                        var errorMessage = messages.join(', ');
                        $('#paymentMethodError').text(errorMessage).show();
                    }
                });


                } else {
                    alert('An error occurred: ' + response.responseJSON.message);
                }
            },
            complete: function() {
               // Hide the loader regardless of success or error
               $('#loader').hide();
            }
        });

    });
</script>
@endsection
