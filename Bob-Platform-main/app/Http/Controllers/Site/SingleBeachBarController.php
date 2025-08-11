<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Beach;
use App\Models\BeachVisit;
use App\Models\Reservation;
use App\Models\ReservationUmbrella;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Umbrella;
use Illuminate\Support\Facades\Log;
class SingleBeachBarController extends Controller
{
    public function show(Request $request, $id)
    {
        $fromProfile = $request->has('fromProfile');
        $daterange = $request->query('daterange');
        $showAvailabilityMessage = $daterange ? true : false;

        $beachBar = Beach::with(['services.group', 'beachImages'])->find($id);

        if (!$beachBar) {
            return redirect()->back()->with('error', 'Beach not found');
        }
        
        BeachVisit::create([
            'beach_id' => $id,
            'visitor_ip' => $request->ip(),
            'visited_at' => now(), 
        ]);
        $groupedServices = $beachBar->services->groupBy('group_id');
        return view('sites.single_beach_bar_view', compact('beachBar', 'fromProfile','daterange', 'showAvailabilityMessage', 'groupedServices'));
    }


    public function searchByDate(Request $request)
    {
        $beachId = $request->input('beach_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $totalUmbrellas = Umbrella::where('beach_id',$beachId )->count();

        $reservedUmbrellas = ReservationUmbrella::where('beach_id', $beachId)
        ->where(function ($query) use ($startDate, $endDate) {
            $query->whereBetween('start_date', [$startDate, $endDate])
                  ->orWhereBetween('end_date', [$startDate, $endDate])
                  ->orWhere(function ($q) use ($startDate, $endDate) {
                      $q->where('start_date', '<=', $startDate)
                        ->where('end_date', '>=', $endDate);
                  });
        })
        ->distinct('umbrella_id') 
        ->count('umbrella_id');

        // Calculate availability
        $isAvailable = ($totalUmbrellas - $reservedUmbrellas) > 0;

    
        return response()->json(['is_available' => $isAvailable]);
    }
}