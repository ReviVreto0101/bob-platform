<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Umbrella;
use Illuminate\Support\Facades\Session;
use App\Enums\UmbrellaStatus;
use App\Services\ReservationService;
use App\Http\Requests\Site\ReservationRequest;
use App\Models\Beach;
use App\Http\Requests\Site\StoreReservationRequest;
use App\Models\BusinessNotification;
use Carbon\Carbon;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Exception;
use Illuminate\Support\Facades\Log;

class ReservationController extends Controller
{
    protected $reservationService;

    public function __construct(ReservationService $reservationService)
    {
        $this->reservationService = $reservationService;
    }

    public function reserveUmbrella(Request $request)
    {
        Log::info($request);
        $beachId = $request->input('beach_id');
        $beach = Beach::where('id', $beachId)->first();
        $umbrellaNumber = $request->input('umbrella_number');
        $dateRange = $request->input('date_range');
    
        // Check if the user already has a reservation for a different beach
        $existingReservations = Session::get('reservations', []);
        foreach ($existingReservations as $reservation) {
            if ($reservation['beach_id'] != $beachId) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only reserve umbrellas on one beach at a time.'
                ]);
            }
        }
    
        $umbrella = Umbrella::where('unique_number', $umbrellaNumber)->where('beach_id', $beach->id)->first();
    
        if ($umbrella) {
            // Check if the umbrella is already in session
            foreach ($existingReservations as $reservation) {
                if ($reservation['umbrella_id'] === $umbrella->id) {
                    return response()->json(['success' => false, 'message' => 'Umbrella already reserved in your cart.']);
                }
            }
    
            // Add reservation to session
            $reservation = [
                'beach_id' => $beach->id,
                'umbrella_id' => $umbrella->id,
                'umbrella_number' => $umbrella->unique_number,
                'date_range' => $dateRange,
                'price' => $umbrella->price,
                'beach_id' => $beach->id,
                'status' => UmbrellaStatus::OCCUPIED->value,
            ];
    
            Session::push('reservations', $reservation);
    
            return response()->json([
                'success' => true,
                'message' => 'Umbrella reserved successfully!',
                'umbrella_id' => $umbrella->id,
                'beach_id' => $beach->id,
                'date_range' => $dateRange,
                'status' => UmbrellaStatus::OCCUPIED->value,
            ]);
        }
    
        return response()->json(['success' => false, 'message' => 'Umbrella not found.']);
    }  



    public function cart()
    {
        $reservations = Session::get('reservations', []);
        $totalPrice = 0;

        foreach ($reservations as &$reservation) {
            $beach = Beach::find($reservation['beach_id']);
            $reservation['beach_name'] = $beach ? $beach->name : '';
            $totalPrice += (float) $reservation['price']; // Accumulate total price

        }
        // dd($reservations);
        return view('sites.cart', compact('reservations', 'totalPrice'));
    }

    public function removeReservation(Request $request)
    {
        $umbrellaId = $request->input('umbrella_id');

        $reservations = Session::get('reservations', []);

        foreach ($reservations as $key => $reservation) {
            Log::info($reservation['umbrella_id']);
            $umbrella = Umbrella::where('id', $reservation['umbrella_id'])->first();
            if ($reservation['umbrella_id'] == $umbrellaId) {
                unset($reservations[$key]);
                break;
            }
        }

        // Reindex the array to avoid gaps in keys
        $updatedReservations = array_values($reservations);

        if (empty($updatedReservations)) {
            Session::forget('reservations');
        } else {
            Session::put('reservations', $updatedReservations);
        }

        return response()->json([
            'success' => true,
            'reservations' => $updatedReservations,
            'total' => array_sum(array_column($updatedReservations, 'price'))
        ]);
    }

    public function store(StoreReservationRequest $request)
    {
        
        Log::info('Request Data: ', $request->all());

        try {
            $reservation = $this->reservationService->createReservation($request->all());

            $reservation->load('reservationUmbrella.beach');

            $totalPrice = 0;
            $umbrellaDetails = [];

            foreach ($reservation->reservationUmbrella as $umbrella) {
                $totalPrice += $umbrella->price;
                $umbrellaDetails[] = [
                    'beach_name' => $umbrella->beach->name ?? 'N/A',
                    'umbrella_id' => $umbrella->unique_number,
                    'price' => $umbrella->price,
                    'beds' => $umbrella->beds ?? 2,
                ];
            }




            $notification = new BusinessNotification();

            $notification->user_id = Sentinel::check() ? Sentinel::getUser()->id : null;
            $notification->title = 'New Reservation: Beach Chair Reserved by ' . Sentinel::getUser()->full_name;
            $notification->click_url = route('business.reservations');
            $notification->save();

            $user = Sentinel::getUser();
            notify($user, 'Booking_Confirmation_' . app()->getLocale(), [
                'name' => $user->full_name,
                'umbrella' => $umbrella->unique_number,
                'beach' => $umbrella->beach->name,
                'date' => $today = Carbon::today()->format('d-m-Y'),
                'arrive_time' => $reservation->arrive_time,
                'from' => Carbon::parse($reservation->reservationBeach->start_date)->format('d-m-y'),
                'to' => Carbon::parse($reservation->reservationBeach->end_date)->format('d-m-y'),

            ], ['email']);


            Session::forget('reservations');

            $view = view('sites.orderModal', compact('reservation', 'totalPrice', 'umbrellaDetails'))->render();

            return response()->json(['html' => $view]);
        } catch (Exception $e) {
            Log::error('Reservation Creation Error: ' . $e->getMessage());

            return response()->json([
                'error' => 'Failed to create reservation.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }



    public function success()
    {
        return view('sites.orderModal');
    }
}
