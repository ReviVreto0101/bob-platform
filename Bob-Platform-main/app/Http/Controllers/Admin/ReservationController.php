<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\ReservationUmbrella;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {

        $reservations = Reservation::all();

        return view('admin.reservation.index', compact('reservations'));
    }

    public function view($id)
    {

        $reservation = Reservation::find($id);

        if (!$reservation) {
            return redirect()->back()->with('error', 'Reservation not found.');
        }


        $umbrellas = ReservationUmbrella::where('reservation_id', $reservation->id)->get();


        $umbrellaReservations = $umbrellas->map(function ($umbrella) {

            $startDate = \Carbon\Carbon::parse($umbrella->start_date);
            $endDate = \Carbon\Carbon::parse($umbrella->end_date);
            $daysReserved = $startDate->diffInDays($endDate) + 1;

            return [
                'umbrella_number' => $umbrella->umbrella_number,
                'start_date' => $umbrella->start_date,
                'end_date' => $umbrella->end_date,
                'days_reserved' => $daysReserved,
                'umbrella_price' => $umbrella->price,
            ];
        });

        return view('admin.reservation.view', compact('reservation', 'umbrellaReservations'));
    }
}
