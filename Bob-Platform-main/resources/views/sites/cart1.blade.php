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

    .reservation-cart-section {
        width: 90%;
        margin: 20px auto;
        padding: 15px;
    }
</style>

<section class="reservation-cart-section">
    <h3>Your Reservations</h3>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Umbrella Number</th>
                    <th>Date Range</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reservations as $reservation)
                    <tr>
                        <td><strong>Umbrella #{{ $reservation['umbrella_number'] }}</strong></td>
                        <td>{{ $reservation['date_range'] }}</td>
                        <td>{{ $reservation['price'] }}</td>
                        <td>
                            <button class="btn btn-danger btn-sm remove-umbrella" data-cart-id="{{ $reservation['umbrella_id'] }}">X</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No reservations in the cart.</td>
                    </tr>
                @endforelse
            </tbody>
            @if(count($reservations) > 0)
                <tfoot>
                    <tr>
                        <td colspan="2" class="font-weight-bold">Total:</td>
                        <td class="font-weight-bold">${{ array_sum(array_column($reservations, 'price')) }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
    @if(count($reservations) > 0)
        <button class="btn btn-primary">Checkout</button>
    @endif
</section>

@endsection

@section('scripts')
<script>
      $(document).ready(function () {
        $(document).on('click', '.remove-umbrella', function () {
            const umbrellaId = $(this).data('cart-id');
            const row = $(this).closest('tr'); // Target the row to remove

            $.ajax({
                url: '/remove-reservation',
                method: 'POST',
                data: {
                    umbrella_id: umbrellaId,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        // Remove the specific row from the table
                        row.remove();

                        // Update total if a total row exists
                        if (response.reservations.length > 0) {
                            $('table tfoot .font-weight-bold').text(`$${response.total.toFixed(2)}`);
                        } else {
                            // If no reservations left, hide total row and checkout button
                            $('table tfoot').hide();
                            $('.btn-primary').hide();
                        }
                    } else {
                        alert('Failed to remove reservation.');
                    }
                },
                error: function() {
                    alert('An error occurred while attempting to remove the reservation.');
                }
            });
        });

    });
</script>
@endsection
