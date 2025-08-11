<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\Beach;
use App\Models\Business;
use App\Models\Invoice;
use App\Models\Reservation;
use App\Models\ReservationUmbrella;
use App\Models\Umbrella;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Contracts\View\ViewCompilationException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

class BusinessDashboardController extends Controller
{
    public function index()
    {
        $beach = getBusinessBeaches();

        if ($beach) {
            // Use pagination instead of `take(5)`, if needed
            // $reservations = ReservationUmbrella::where('beach_id', $beach->id)
            //     ->orderBy('created_at', 'desc')
            //     ->paginate(5); 
            $reservations = ReservationUmbrella::orderBy('created_at', 'desc')
                ->paginate(5);

            $totalReservations = ReservationUmbrella::where('beach_id', $beach->id)->count();
        } else {
            $reservations = collect(); // Empty collection if no beach
            $totalReservations = 0;
        }

        $role = getUserBusinessRole();

        return view('business.beaches.index', compact('beach', 'role', 'reservations', 'totalReservations'));
    }

    public function reservationsAll()
    {
        $reservations = ReservationUmbrella::orderBy('created_at', 'desc')
            ->paginate(5); // Show 20 per page
        return view('business.reservations.reservationsAll', compact('reservations'));
    }





    // public function reservations()
    // {
    //     $business = Business::where('id', getBusinessId())->first();
    //     $beach = Beach::where('business_id', $business->id)->first();

    //     $reservations = ReservationUmbrella::where('beach_id', $beach->id)->get();

    //     // Map data to FullCalendar-compatible format
    //     $events = $reservations->map(function ($reservation) {
    //         return [
    //             'title' =>  $reservation->umbrella_number. ' | '.$reservation->reservation->name .' '. $reservation->reservation->lastname,
    //             'umbrella' => $reservation->umbrella_number,
    //             'start' => $reservation->start_date ? \Carbon\Carbon::parse($reservation->start_date)->toIso8601String() : null,
    //             'end' => $reservation->end_date ? \Carbon\Carbon::parse($reservation->end_date)->toIso8601String() : null,
    //         ];
    //     })->toArray();

    //     return view('business.reservations.index', [
    //         'events' => json_encode($events), // Make sure data is correctly encoded as JSON
    //     ]);
    // }

    public function reservations()
    {
        // Merr biznesin aktual dhe plazhin e lidhur me të
        $business = Business::findOrFail(getBusinessId()); // Kontrollo nëse ekziston biznesi
        $beach = Beach::where('business_id', $business->id)->first();

        if (!$beach) {
            // Nëse nuk ka plazh të lidhur, kthe një dataset bosh
            return view('business.reservations.index', [
                'resources' => json_encode([]),
                'events' => json_encode([]),
            ]);
        }

        $umbrellas = Umbrella::where('beach_id', $beach->id)->get(); // Merr të gjitha çadrat

        // Merr rezervimet me lidhjet përkatëse (eager loading)
        $reservations = ReservationUmbrella::with('reservation') // Lidhja me rezervimin
            ->where('beach_id', $beach->id)
            ->get();

        // Formo burimet (resources) për FullCalendar
        $resources = $umbrellas->map(function ($umbrella) {
            return [
                'id' => $umbrella->id, // ID unike për burimin
                'title' => $umbrella->number, // Numri i çadrës
            ];
        });

        // Ndarja e rezervimeve për çdo ditë dhe formimi i ngjarjeve
        $events = $reservations->flatMap(function ($reservation) {
            $events = [];
            $startDate = \Carbon\Carbon::parse($reservation->start_date);
            $endDate = \Carbon\Carbon::parse($reservation->end_date);

            while ($startDate <= $endDate) {
                $events[] = [
                    'title' => optional($reservation->reservation)->name . ' ' . optional($reservation->reservation)->lastname,
                    'resourceId' => $reservation->umbrella_id,
                    'umbrella_number' => $reservation->umbrella_number,
                    'start' => $startDate->toIso8601String(),
                    'end' => $startDate->copy()->endOfDay()->toIso8601String(),
                    'allDay' => true, // Shëno si event i përditshëm
                    'backgroundColor' => $reservation->status === 'confirmed' ? '#28a745' : '#ffc107',
                    'borderColor' => $reservation->status === 'confirmed' ? '#28a745' : '#ffc107',
                    'arrivalTime' => date('H:i', strtotime($reservation->reservation->arrive_time)),
                ];
                $startDate->addDay(); // Kalon te dita tjetër
            }

            return $events;
        })->toArray();

        // Kalo burimet dhe ngjarjet te pamja
        return view('business.reservations.index', [
            'resources' => $resources,
            'events' => $events,
        ]);
    }

    public function cashbox()
    {
        $totalCash = Reservation::where('beach_id', getBeachId())->sum('total_price');
        $beach = Beach::find(getBeachId());

        $invoices = Invoice::where('beach_id', getBeachId())->get();

        return view('business.cashbox.index', compact('totalCash', 'beach', 'invoices'));
    }
    public function statistics()
    {
        $beach = Beach::where('business_id', getBusinessId())->first();

        return view('business.statistics.index', compact('beach'));
    }
    public function staff()
    {

        $staff = Business::where('id', getBusinessId())->with('users')->first();


        return view('business.staff.index', compact('staff'));
    }

    public function business()
    {

        $business = Business::find(getBusinessId())->first();

        return view('business.business.index', compact('business'));
    }

    public function updateStatus(Request $request, $id)
    {
        try {
    
            $reservationUmb = ReservationUmbrella::where('reservation_id', $id)
                ->where('umbrella_id', $request->umbrella_id)
                ->first();
    
            if (!$reservationUmb) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Reservation not found'
                ], 404);
            }
    
            $reservationUmb->status = $request->status;
    
            if ($reservationUmb->save()) {
    
                return response()->json([
                    'success' => true, 
                    'message' => 'Status updated successfully',
                    'status' => $request->status,
                    'umbrella_id' => $request->umbrella_id,
                    'reservation_id' => $reservationUmb->reservation_id
                ]);
            } else {
                return response()->json([
                    'success' => false, 
                    'message' => 'Failed to update status'
                ], 500);
            }
        } catch (\Exception $e) {
        
            return response()->json([
                'success' => false, 
                'message' => 'An unexpected error occurred'
            ], 500);
        }
    }
    
    

    public function generateInvoice($id)
    {
        $data = Invoice::findOrFail($id);

        $pdf = PDF::loadView('components.invoice', ['data' => $data]);

        $invoiceNumber = $data->invoice_number ?? 'invoice';

        return $pdf->download("invoice_{$invoiceNumber}.pdf");
    }
}
