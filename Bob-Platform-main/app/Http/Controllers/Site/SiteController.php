<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Beach;
use App\Models\BeachDistributionZone;
use App\Models\BeachImage;
use App\Models\BeachTemplate;
use App\Models\Location;
use App\Models\ManualBeach;
use App\Models\ReservationUmbrella;
use App\Models\Service;
use App\Models\ServiceGroup;
use App\Models\Umbrella;
use App\Models\Zone;
use Carbon\Carbon;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\Favorite;

class SiteController extends Controller
{

    public function index()
    {
        $beaches = Beach::limit(6)->get();
        
        $user = Sentinel::check();

        if ($user) {

            $user = userData();
            $user->load('favorites');
            $userFavoriteBeachIds = $user->favorites ? $user->favorites->pluck('beach_id')->toArray() : [];
            
            foreach ($beaches as $beach) {
                $beach->is_favorite = in_array($beach->id, $userFavoriteBeachIds);
            }
        } else {
            foreach ($beaches as $beach) {
                $beach->is_favorite = false;
            }
        }
        

        $mostVisitedBeaches = Beach::withCount('visits')
        ->with(['beachImages' => function ($query) {
            $query->orderBy('id')->limit(1); 
        }])
        ->orderByDesc('visits_count') 
        ->get()
        ->groupBy('location')
        ->flatMap(function ($beaches) {
            return $beaches->take(1); 
        })
        ->take(4);
    
        $mostVisitedLocations = $mostVisitedBeaches->pluck('location')->unique();


        // Fetch all locations
        $locations = Location::all();
        
        return view('sites.welcome', compact('beaches', 'locations', 'mostVisitedBeaches', 'mostVisitedLocations'));
    }

    public function aboutUs()
    {

        return view('sites.about');
    }

    // public function beachBars()
    // {
    //     $beaches = Beach::limit(6)->get();
    //     $locations = Location::all();
    //     return view('sites.beach_bars', compact('beaches', 'locations'));
    // }


    public function beachBars()
    {
        // Fetch beaches with the limit
        // $beaches = Beach::limit()->get();
        $beaches = Beach::paginate(6); // Show 12 per page, add pagination
        
        // Fetch all locations
        $locations = Location::all();

        if (Sentinel::check()) {
            $user = userData();
            foreach ($beaches as $beach) {
                $beach->is_favorite = userfavoriteBeaches($beach, $user);
            }
        } else {
    
            foreach ($beaches as $beach) {
                $beach->is_favorite = false;
            }
        }

        return view('sites.beach_bars', compact('beaches', 'locations'));
    }


    public function business()
    {

        return view('sites.business');
    }

    public function businessApplicationForm()
    {

        return view('sites.business_form');
    }

    public function searchListView(Request $request)
    {
        $location = $request->input('query');
        $dateRange = $request->input('daterange');


        $perPage = 10; // Number of results per page

        $resultsQuery = Beach::with('services', 'umbrellas'); // Eager load umbrellas for availability checks

        // Filter by location
        if (!empty($location)) {
            $resultsQuery->where('location', 'LIKE', "%{$location}%");
        }

        // Parse start and end dates from dateRange
        if ($dateRange) {
            $dates = explode(' - ', $dateRange);
            $startDate = Carbon::parse($dates[0])->startOfDay();
            $endDate = isset($dates[1]) ? Carbon::parse($dates[1])->endOfDay() : $startDate->copy()->endOfDay();

            // Get all umbrella IDs that are reserved within the date range
            $reservedUmbrellaIds = ReservationUmbrella::where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($query) use ($startDate, $endDate) {
                        $query->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                    });
            })->pluck('umbrella_id')->unique();
        }

        // Fetch beaches with pagination
        $results = $resultsQuery->paginate($perPage);

        // Check availability for each beach
        $this->setResStatusForBeaches($results, $reservedUmbrellaIds ?? []);

        $servicesGroups = ServiceGroup::with(['services' => function ($query) {
            $query->where('status', Service::ACTIVE);
        }])->status(ServiceGroup::ACTIVE)->get();

        if (Sentinel::check()) {
            $user = userData();
      
          if ($user) {
              foreach ($results  as $beach) {
                  $beach->is_favorite = userfavoriteBeaches($beach, $user);
              }
          }
        }else{
            if ($request->ajax()) {
                session()->put('url.intended', url()->previous());
                return response()->json([
                    'results' => $results->items(),
                    'hasMorePages' => $results->hasMorePages(),
                    'nextPageUrl' => $results->nextPageUrl(),
                    'dateRange' => $dateRange,

                ]);
            }
        }

        return view('sites.search_list_view', compact('results', 'servicesGroups', 'dateRange', 'location'));
    }


    public function beachesByLocation($location)
    {
        $perPage = 10; // Number of results per page
        $dateRange = now()->format('Y-m-d');
        // Fetch beaches filtered by location with necessary relationships
        $results = Beach::with('services', 'umbrellas')
            ->where('location', 'LIKE', "%{$location}%")
            ->paginate($perPage);

        // Fetch available service groups
        $servicesGroups = ServiceGroup::with(['services' => function ($query) {
            $query->where('status', Service::ACTIVE);
        }])->status(ServiceGroup::ACTIVE)->get();

        // Check if the user has favorited any beaches
        if (Sentinel::check()) {
            $user = userData();

            if ($user) {
                foreach ($results as $beach) {
                    $beach->is_favorite = userfavoriteBeaches($beach, $user);
                }
            }
        }

        return view('sites.search_list_view', compact('results', 'servicesGroups', 'location', 'dateRange'));
    }

    public function filterBeaches(Request $request)
    {
        $locationName = $request->input('location_name');
        $page = $request->input('page', 1);
        $perPage = 6; // Adjust as needed
    
        if ($locationName) {
            $beaches = Beach::where('location', $locationName)->paginate($perPage, ['*'], 'page', $page);
        } else {
            $beaches = Beach::paginate($perPage, ['*'], 'page', $page);
        }
    
        // Check if the user is authenticated
        if (Sentinel::check()) {
              $user = userData();
        
            if ($user) {
                foreach ($beaches as $beach) {
                    $beach->is_favorite = userfavoriteBeaches($beach, $user);
                }
            }
        }else{
            session()->put('url.intended', url()->previous());
            
            return response()->json([
                'beaches' => $beaches->items(),
                'hasMorePages' => $beaches->hasMorePages(),
                'redirect' => route('auth.login')
            ]);
        }

        // $user = userData();
        
        // if ($user) {
        //     foreach ($beaches as $beach) {
        //         $beach->is_favorite = userfavoriteBeaches($beach, $user);
        //     }
        // }
    
        return response()->json([
            'beaches' => $beaches->items(),
            'hasMorePages' => $beaches->hasMorePages(),
        ]);
    }

    public function filterByServices(Request $request)
    {
        $serviceIds = $request->input('service_ids', []);
        $previousUrl = url()->previous();

        // Parse previous URL to retrieve query parameters
        $queryString = parse_url($previousUrl, PHP_URL_QUERY);
        parse_str($queryString, $queryParams);

        // Extract previous search parameters
        $location = $queryParams['query'] ?? null;
        $dateRange = $queryParams['daterange'] ?? null;
        $sortByPrice = $request->input('sort_by_price', '');
        $perPage = 10;

        $resultsQuery = Beach::with('services'); // Eager load services

        // Apply location filter
        if (!empty($location)) {
            $resultsQuery->where('location', 'LIKE', "%{$location}%");
        }

        // Apply date range filter
        if ($dateRange) {
            $dates = explode(' - ', $dateRange);
            $startDate = Carbon::parse($dates[0])->startOfDay();
            $endDate = isset($dates[1]) ? Carbon::parse($dates[1])->endOfDay() : $startDate->copy()->endOfDay();

            $reservedUmbrellaIds = ReservationUmbrella::where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($query) use ($startDate, $endDate) {
                        $query->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                    });
            })->pluck('umbrella_id')->unique();
        }

        // Filter by selected services
        if (!empty($serviceIds)) {
            $resultsQuery->whereHas('services', function ($query) use ($serviceIds) {
                $query->whereIn('services.id', $serviceIds);
            });
        }

        // Sort by price if specified
        if ($sortByPrice === 'asc') {
            $resultsQuery->orderBy('umbrella_price', 'asc');
        } elseif ($sortByPrice === 'desc') {
            $resultsQuery->orderBy('umbrella_price', 'desc');
        }

        // Paginate and fetch results

        $results = $resultsQuery->paginate($perPage);
        $this->setResStatusForBeaches($results, $reservedUmbrellaIds ?? []);
        if ($request->ajax()) {
            return response()->json([
                'results' => $results->items(),
                'hasMorePages' => $results->hasMorePages(),
                'nextPageUrl' => $results->nextPageUrl(),
            ]);
        }

        // For non-AJAX, return a view (if necessary)
        return view('beaches.index', compact('results'));
    }



    public function showImage($folder, $filename = null)
    {
        // Handle null filename
        if (is_null($filename)) {
            return response()->json(['message' => 'No file specified.'], 200);
        }
    
        // Construct the path based on the folder and filename
        $path = $folder . '/images/' . $filename;
    
        // Check the environment and choose the appropriate disk
        $disk = app()->environment('local') ? 'public' : 'do';
    
        // Check if the file exists
        if (Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->response($path);
        }
    
        // File not found
        return abort(404, 'File not found.');
    }
    

    // public function showBeachBar($id)
    // {
    //     $templates = BeachTemplate::all(); // Fetch all templates
    //     $user = Sentinel::getUser(); // Get the authenticated user
    //     $beach = Beach::with(['services', 'umbrellas'])->find($id); // Find the beach with its services

    //     // Initialize empty collections
    //     $beachImages = collect();
    //     $selectedServiceIds = collect();
    //     $distributionZones = collect(); 
    //     $umbrellasByZone = collect(); // Initialize collection for umbrellas by zone

    //     if ($beach) {
    //         // Get the distribution zones associated with the beach
    //         $distributionZones = BeachDistributionZone::where('beach_id', $beach->id)->get();

    //         // Fetch umbrellas associated with each distribution zone in a single query
    //         $umbrellas = Umbrella::whereIn('distribution_zone_id', $distributionZones->pluck('id'))->get();

    //         // Group umbrellas by distribution zone ID
    //         $umbrellasByZone = $umbrellas->groupBy('distribution_zone_id');

    //         // Get beach images
    //         $beachImages = BeachImage::where('beach_id', $beach->id)->get();

    //         // Get selected service IDs for the beach
    //         $selectedServiceIds = $beach->services()->pluck('service_id');

    //         // Paginate manual beaches if related to this beach
    //         $manualBeaches = ManualBeach::where('beach_id', $beach->id)->get();
    //     }

    //     // Fetch all services
    //     $services = Service::all();
    //     $reservations = Session::get('reservations', []); // Get current reservations

    //     // Pass all data to the view
    //     return view('sites.beach_bar_distribution', compact(
    //         'templates', 'user', 'beach', 'beachImages', 'selectedServiceIds', 
    //         'distributionZones', 'manualBeaches', 'services', 'umbrellasByZone'
    //     ));
    // }

    public function showBeachBar(Request $request, $id)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $templates = BeachTemplate::all();
        $user = Sentinel::getUser();
        $beach = Beach::with(['services', 'umbrellas'])->find($id);

        // Initialize collections and arrays
        $beachImages = collect();
        $selectedServiceIds = collect();
        $distributionZones = collect();
        $umbrellasByZone = collect();
        $manualBeaches = collect();
        $rUmbrellas = [];
        $manualBeachDetails = [];

        if ($beach) {
            // Fetch the zones related to this beach
            $zones = Zone::where('beach_id', $beach->id)->get();

            // Fetch umbrellas for each zone
            foreach ($zones as $zone) {
                $zone->umbrellas = Umbrella::where('zone_id', $zone->id)->get(); // Get umbrellas for each zone
            }

            // Additional beach data
            $beachImages = BeachImage::where('beach_id', $beach->id)->get();
            $selectedServiceIds = $beach->services()->pluck('service_id');

            $reservedUmbrellasQuery = ReservationUmbrella::where('beach_id', $beach->id);

            if ($startDate && $endDate) {
                $reservedUmbrellasQuery->where(function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('start_date', [$startDate, $endDate])
                        ->orWhereBetween('end_date', [$startDate, $endDate])
                        ->orWhere(function ($query) use ($startDate, $endDate) {
                            $query->where('start_date', '<=', $startDate)
                                ->where('end_date', '>=', $endDate);
                        });
                });
            }

            // Collect only the umbrella IDs from the result
            $rUmbrellas = $reservedUmbrellasQuery->pluck('umbrella_id')->toArray();
        }

        $reservedUmbrellaIdsFromSession = (array) Session::get('reservations', []);
        $reservedUmbrellas = array_map(function ($reservation) {
            return $reservation['umbrella_id'];  // Extract the umbrella_id from each reservation
        }, $reservedUmbrellaIdsFromSession);
        $services = Service::all();
        session(['url.intended' => '/cart']);
        return view('sites.beach_bar_distribution', compact(
            'templates', 'user', 'beach', 'beachImages', 'selectedServiceIds', 
            'zones', 'manualBeaches', 'services', 'umbrellasByZone', 
            'rUmbrellas', 'startDate', 'endDate', 'manualBeachDetails', 'reservedUmbrellas'
        ));
    }
    public function mapSearch(Request $request)
    {
        Log::info('Request data:', $request->all());

        $serviceIds = $request->input('service_ids', []);
        $previousUrl = url()->previous();
        $queryString = parse_url($previousUrl, PHP_URL_QUERY);

        parse_str($queryString, $queryParams);

        $location = $queryParams['query'] ?? null;
        $sortByPrice = $request->input('sort_by_price', '');
        $perPage = 10;

        $resultsQuery = Beach::with('services'); // Query the Beach model and eager load services

        // Filter by location if provided
        if (!empty($location)) {
            $resultsQuery->where('location', 'LIKE', "%{$location}%");
        }

        // Filter by service IDs if provided
        if (!empty($serviceIds)) {
            $resultsQuery->whereHas('services', function ($query) use ($serviceIds) {
                $query->whereIn('services.id', $serviceIds);
            });
        }

        // Sort by umbrella price if specified
        if ($sortByPrice === 'asc') {
            $resultsQuery->orderBy('umbrella_price', 'asc');
        } elseif ($sortByPrice === 'desc') {
            $resultsQuery->orderBy('umbrella_price', 'desc');
        }

        // Paginate the results
        $results = $resultsQuery->paginate($perPage);

        // Return JSON response for AJAX requests
        if ($request->ajax()) {
            return response()->json([
                'results' => $results->items(),
                'hasMorePages' => $results->hasMorePages(),
                'nextPageUrl' => $results->nextPageUrl()
            ]);
        }
        $servicesGroups = ServiceGroup::with(['services' => function ($query) {
            $query->where('status', Service::ACTIVE);
        }])->status(ServiceGroup::ACTIVE)->get();
      
        return view('sites.map_search', compact('results', 'servicesGroups'));
    }

    private function setResStatusForBeaches($beaches, $reservedUmbrellaIds)
    {
        foreach ($beaches as $beach) {
            // Filter umbrellas that are not reserved within the selected date range
            $availableUmbrellas = $beach->umbrellas->whereNotIn('id', $reservedUmbrellaIds ?? []);

            // Add a status to each beach based on availability
            $beach->res_status = $availableUmbrellas->isNotEmpty() ? 'Available' : 'Unavailable';
        }
    }

    public function addFavorites(Request $request)
    {
        $beachId = $request->input('beach_id');
    
        // Check if the user is authenticated
        if (!Sentinel::check()) {
            Log::info($request);
            // Store the intended URL in the session
            session()->put('url.intended', url()->previous());
            
            return response()->json(['redirect' => route('auth.login')]);
        }
    
        $user = Sentinel::getUser();
    
        // Check if already added
        if (!Favorite::where('user_id', $user->id)->where('beach_id', $beachId)->exists()) {
            Favorite::create([
                'user_id' => $user->id,
                'beach_id' => $beachId,
            ]);
    
            return response()->json(['success' => true, 'action' => 'added']);
        }
    
        return response()->json(['success' => false, 'message' => 'Already in favorites']);
    }
    

    public function removeFavorites(Request $request)
    {
        $beachId = $request->input('beach_id');
        if (!Sentinel::check()) {
            Log::info($request);
            // Store the intended URL in the session
            session()->put('url.intended', url()->previous());
            
            return response()->json(['redirect' => route('auth.login')]);
        }
        $user = Sentinel::getUser();
        // Remove favorite
        $deleted = Favorite::where('user_id', $user->id)
            ->where('beach_id', $beachId)
            ->delete();

        if ($deleted) {
            return response()->json(['success' => true, 'action' => 'removed']);
        }

        return response()->json(['success' => false, 'message' => 'Not found']);
    }


}
