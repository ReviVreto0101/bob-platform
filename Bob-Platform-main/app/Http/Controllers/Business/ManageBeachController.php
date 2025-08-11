<?php

namespace App\Http\Controllers\Business;

use App\Enums\BeachType;
use App\Enums\UmbrellaStatus;
use App\Http\Controllers\Controller;
use App\Models\Beach;
use App\Models\BeachDistributionZone;
use App\Models\BeachTemplate;
use App\Models\BeachImage;
use App\Models\Business;
use App\Models\Service;
use App\Models\ServiceGroup;
use App\Models\Zone;
use App\Models\ManualBeach;
use App\Models\UmbrellaType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use App\Services\CdnService;
use App\Http\Requests\Do\DigitalOceanStoreRequest; // Adjust import as needed
use App\Models\Umbrella;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\MessageHelper;
use App\Models\ReservationUmbrella;
use Carbon\Carbon;

class ManageBeachController extends Controller
{

    private $cdnService;

    public function __construct(CdnService $cdnService)
    {
        $this->cdnService = $cdnService;
    }
    public function index()
    {
        $user = Sentinel::getUser();
        $business = Business::where('user_id', $user->id)->first();
        $beach = Beach::where('business_id',$business->id)->first();
        return view('business.beaches.index', compact('beach'));
    }

    public function create()
    {
        $types = BeachType::options();
        $imageMap = BeachType::imageMap();
        $umbrellaTypes = UmbrellaType::all();
        $templates = BeachTemplate::all();
        $user = Sentinel::getUser();
        $business = Business::where('user_id', $user->id)->first();

        $beach = null;
        $beachImages = collect(); // Initialize as an empty collection
        $selectedServiceIds = collect();
        if ($business) {
            $beach = Beach::where('business_id', $business->id)->first();
    
            if ($beach) {
                $beachImages = BeachImage::where('beach_id', $beach->id)->get();
                $selectedServiceIds = $beach->services()->pluck('service_id'); // Get selected service IDs
            }
        }
    
        $servicesGroups = ServiceGroup::with(['services' => function ($query) {
            $query->where('status', Service::ACTIVE);
        }])->status(ServiceGroup::ACTIVE)->get();
        return view('business.beaches.create', compact('types', 'imageMap','umbrellaTypes', 'templates','user', 'servicesGroups', 'business', 'beach', 'beachImages','selectedServiceIds'));
    }

    public function handleStep(Request $request)
    {
        try {
            $step = $request->input('step');
            
            // Validate the current step's data
            $this->validateStep($request, $step);
    
            // Save the step data to the session
            $this->saveStepData($request, $step);
    
            // Determine the next step
            $nextStep = $this->getNextStep($step);
    
            if ($nextStep) {
                return response()->json(['nextStep' => $nextStep]);
            } else {
                // Save all data
                // $this->saveAllData();
                $beachId = $this->saveAllData();
                Log::info($beachId);
                return response()->json(['message' => 'Plazhi u krijua me sukses', 'id' => $beachId]);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Return validation errors to the frontend
            return response()->json([
                'errors' => $e->validator->errors()
            ], 422); // 422 Unprocessable Entity status code
    
        } catch (\Exception $e) {
            // Log the error message
            Log::error('Error in handleStep: ' . $e->getMessage());
    
            // Return error response with exception details
            return response()->json([
                'error' => 'Ka ndodhur një gabim gjatë përpunimit të hapit.',
                'details' => $e->getMessage()
            ], 500);
        }
    }
    

    protected function validateStep(Request $request, $step)
    {
        Log::info($request);
        switch ($step) {
            case '1':
                $request->validate([
                    'name' => 'required',
                    'type' => 'required'
                ]);
                break;

            case '2':
                $request->validate([
                    'location' => 'required',
                    'latitude' => 'required',
                    'latitude' => 'required',
                    'map_link'=>'required',
                    'description' => 'required',
                    // 'image' => 'required|image|mimes:jpg,jpeg,png' 
                ]);
                break;

            case '3':
                $request->validate([
                    'address' => 'required',
                  
                ]);
                break;
            case '4':
                $request->validate([
                    'umbrella_number' => 'required',
                    'umbrella_type' => 'required'
                ]);
                break;

            case '5':
                $request->validate([
                    'template' => 'nullable|exists:beach_templates,id',
                    'num_zones' => 'required_if:template,null|integer|min:1',
                    'rows.*' => 'required_if:num_zones,!null|integer|min:1',
                    'columns.*' => 'required_if:num_zones,!null|integer|min:1'
                ]);
                break;
        }
    }

    // protected function saveStepData(Request $request, $step)
    // {
    //     $data = $request->except('step');

    //     // Handle file upload
    //     if ($request->hasFile('image')) {
    //         $image = $request->file('image');
    //         $imagePath = $image->store('images', 'public');
    //         $data['image'] = $imagePath;
    //     }
    //     if ($request->hasFile('files')) {
    //         $filePaths = [];
    //         foreach ($request->file('files') as $photo) {
    //             $path = $photo->store('uploads/beaches/images', 'public');
    //             $filePaths[] = $path;
    //         }
    //         $data['files'] = $filePaths;
    //     }
        
    //     session()->put('form_step' . $step, $data);
    // }


    protected function saveStepData(Request $request, $step)
    {
        $data = $request->except('step');
    
        // Define a custom folder for uploads
        $folder = 'beaches/images'; // Change this to your desired path
    
        // Determine the storage disk and URL prefix based on the environment
        if (App::environment('local')) {
            $disk = 'public'; // Local environment
            $urlPrefix = '/storage'; // Local storage public URL prefix
        } else {
            $disk = 'do'; // DigitalOcean Spaces
            $urlPrefix = Storage::disk($disk)->url(env('DO_URL')); // Generate full URL
        }
    
        // Handle single image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = (string) Str::uuid() . '.' . $image->getClientOriginalExtension(); // Preserve the original extension
    
            // Store the image with correct headers
            Storage::disk($disk)->put(
                "{$folder}/{$fileName}",
                file_get_contents($image->getRealPath()), // Ensure correct file path
                [
                    'visibility' => 'public',
                    'ContentType' => $image->getMimeType(), // Explicitly set MIME type
                ]
            );
    
            $data['image'] = "{$fileName}";
        }
    
        // Handle multiple file uploads
        if ($request->hasFile('files')) {
            $filePaths = [];
            foreach ($request->file('files') as $file) {
                $fileName = (string) Str::uuid() . '.' . $file->getClientOriginalExtension(); // Preserve the original extension
    
                // Store the file with correct headers
                Storage::disk($disk)->put(
                    "{$folder}/{$fileName}",
                    file_get_contents($file->getRealPath()),
                    [
                        'visibility' => 'public',
                        'ContentType' => $file->getMimeType(), // Explicitly set MIME type
                    ]
                );
    
                $filePaths[] = "{$urlPrefix}{$folder}/{$fileName}";
            }
            $data['files'] = $filePaths;
        }
    
        session()->put('form_step' . $step, $data); // Save to session
    }
    

    
    protected function getNextStep($step)
    {
        $steps = ['1', '2', '3', '4', '5']; // Define your steps here

        $currentIndex = array_search($step, $steps);
        return $steps[$currentIndex + 1] ?? null;
    }

    protected function saveAllData()
    {
        try {
            $data = [];
            $steps = ['1', '2', '3', '4', '5'];
    
            // Collect all step data from the session
            foreach ($steps as $step) {
                $stepData = session()->get('form_step' . $step, []);
                $data = array_merge($data, $stepData);
            }
    
            // Determine the build_type dynamically
            $buildType = isset($data['template']) ? 'template' : 'manual';
    
            // Save Beach data
            $user = Sentinel::getUser();
            $business = Business::where('user_id', $user->id)->first();
    
            $beach = new Beach();
            $beach->business_id = $business->id;
            $beach->name = $data['name'];
            $beach->location = $data['location'];
            $beach->map_link = $data['map_link'];
            $beach->address = $data['address'];
            $beach->description = $data['description'];
            $beach->type = $data['type'];
            $beach->latitude = $data['latitude'];
            $beach->longitude = $data['longitude'];
            $beach->build_type = $buildType; // Dynamically set build type
            $beach->status = 'open'; // Default status
            $beach->open_time = $data['open_time'] ?? null;
            $beach->close_time = $data['close_time'] ?? null;
            $beach->latitude = $data['latitude'];
            $beach->longitude = $data['longitude'];
            $beach->cover_image = $data['image'];
            $beach->umbrella_number = $data['umbrella_number'] ?? null;
            $beach->umbrella_price = $data['umbrella_price'] ?? null;
            $beach->umbrella_type_id = $data['umbrella_type'] ?? null;
    
            if ($buildType === 'template') {
                $beach->template_id = $data['template'];
            }
    
            $beach->save();
    
            if (!empty($data['services'])) {
                $beach->services()->sync($data['services']);
            }
            // Save Beach Images
            if (isset($data['files'])) {
                foreach ($data['files'] as $filePath) {
                    BeachImage::create([
                        'beach_id' => $beach->id,
                        'image' => $filePath,
                    ]);
                }
            }
    
            // Save Zones and Umbrellas
            if ($buildType === 'template' && isset($data['template'])) {
                // Template-based distribution
                $template = BeachTemplate::findOrFail($data['template']);
                $zones = (int) $template->zones; // Number of zones from the template
                Log::info("Zones {$zones} ");
            
                // Loop through each zone to save umbrella distributions
                for ($i = 1; $i <= $zones; $i++) {
                    $columns = $data['columns'][$i] ?? 0; // Get columns for the current zone
                    $umbrellasPerRow = $data['umbrellas_per_row'][$i] ?? 0; // Get umbrellas per row for the current zone
                    $umbrellaCount = $this->calculateManualUmbrellas($columns, $umbrellasPerRow);
            
                    // Create a Zone
                    $zoneModel = new Zone();
                    $zoneModel->beach_id = $beach->id;
                    $zoneModel->name = "Zone $i"; // Zone name
                    $zoneModel->row_count = $umbrellasPerRow; // Number of rows is the same as umbrellas per row
                    $zoneModel->column_count = $columns; // Columns for the zone
                    $zoneModel->save();
                    Log::info("Created Zone {$zoneModel->name}");
            
                    // Save umbrellas for this zone
                    for ($row = 1; $row <= $umbrellasPerRow; $row++) { // Loop through rows
                        for ($column = 1; $column <= $columns; $column++) { // Loop through columns
                            Umbrella::create([
                                'beach_id' => $beach->id,
                                'zone_id' => $zoneModel->id, // Use the correct zone_id
                                'unique_number' => $this->generateUniqueNumber($beach->id),
                                'price' => $data['umbrella_price'] ?? 0,
                                'row' => $row, // Save the current row
                                'column' => $column, // Save the current column
                                'status' => UmbrellaStatus::AVAILABLE,
                            ]);
                        }
                    }
                }
            } else {
                // Manual zone distribution
                $numZones = (int)($data['num_zones'] ?? 0);
                $columns = $data['columns'] ?? [];
                $umbrellasPerRow = $data['umbrellas_per_row'] ?? [];
            
                for ($i = 1; $i <= $numZones; $i++) {
                    $umbrellaCount = $this->calculateManualUmbrellas($columns[$i] ?? 0, $umbrellasPerRow[$i] ?? 0);
            
                    // Create manual beach (zone) for the manual zone distribution
                    $manualBeach = new Zone();
                    $manualBeach->beach_id = $beach->id;
                    $manualBeach->name = "Manual Zone " . $i; // Name for manual zone
                    $manualBeach->column_count = $columns[$i] ?? 0;
                    $manualBeach->row_count = $umbrellasPerRow[$i] ?? 0;
                    $manualBeach->save();
                    Log::info("Created Manual Zone {$manualBeach->name}");
            
                    // Save umbrellas for this manual zone
                    for ($row = 1; $row <= $umbrellasPerRow[$i]; $row++) { // Loop through rows
                        for ($column = 1; $column <= $columns[$i]; $column++) { // Loop through columns
                            Umbrella::create([
                                'beach_id' => $beach->id,
                                'zone_id' => $manualBeach->id, // Use the correct zone_id (manual zone)
                                'unique_number' => $this->generateUniqueNumber($beach->id),
                                'price' => $data['umbrella_price'] ?? 0,
                                'row' => $row, // Save the current row
                                'column' => $column, // Save the current column
                                'status' => UmbrellaStatus::AVAILABLE,
                            ]);
                        }
                    }
                }
            }
            
    
            // Clear session data
            foreach ($steps as $step) {
                session()->forget('form_step' . $step);
            }
    
            // Return the ID of the newly created beach
            return $beach->id;
    
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Error saving beach data: ' . $e->getMessage(), [
                'stack' => $e->getTraceAsString(),
                'data' => $data,
            ]);
            throw $e; // Optionally rethrow the error if you want it to propagate
        }
    }
     
    
    private function calculateUmbrellaDistribution($template, $totalUmbrellas)
    {
        $distribution = [];
        $templateStructure = $template->template_structure;
    
        // Check if $templateStructure is a string and decode it if needed
        if (is_string($templateStructure)) {
            $structure = json_decode($templateStructure, true);
        } else {
            $structure = $templateStructure; // Assume it's already an array
        }
    
        if (!$structure) {
            // Handle invalid template structure or default case
            $distribution['default'] = $totalUmbrellas;
            return $distribution;
        }
    
        // Calculate the total number of zones
        $totalZones = count($structure);
    
        // Calculate umbrella distribution per zone
        foreach ($structure as $zoneData) {
            $zone = $zoneData['zone'];
            
            // Example logic: distribute evenly across zones
            $umbrellasPerZone = intdiv($totalUmbrellas, $totalZones);
    
            // Handle remaining umbrellas if total is not perfectly divisible
            if ($zone <= ($totalUmbrellas % $totalZones)) {
                $umbrellasPerZone++;
            }
    
            $distribution["zone$zone"] = $umbrellasPerZone;
        }
    
        return $distribution;
    }
    
    private function calculateManualUmbrellas($rows, $columns)
    {
        // Example logic to calculate total umbrellas based on rows and columns
        return $rows * $columns;
    }
    

    public function showBeach($beachId)
    {
        $beach = Beach::findOrFail($beachId);
        $distribution = BeachDistributionZone::where('beach_id', $beachId)->get();
    
        // Access the distributed_umbrellas field
        foreach ($distribution as $zone) {
            $distributedUmbrellas = $zone->distributed_umbrellas; // This is an array
            // Process the distribution data
        }
    
        return view('beach.view', [
            'beach' => $beach,
            'distribution' => $distribution,
        ]);
    }

    // public function edit($id)
    // {
    //     $types = BeachType::options();
    //     $imageMap = BeachType::imageMap();
    //     $umbrellaTypes = UmbrellaType::all();
    //     $templates = BeachTemplate::all();
    //     $user = Sentinel::getUser();
    //     $business = Business::where('user_id', $user->id)->first();
    
    //     $beach = null;
    //     $beachImages = collect();
    //     $selectedServiceIds = collect();
    //     $distributionZones = collect();
    //     $manualBeaches = collect();
    //     $isGridLayout = false;
    
    //     if ($business) {
    //         $beach = Beach::where('business_id', $business->id)
    //                       ->with(['services', 'zones', 'manualBeaches'])
    //                       ->first();
    
    //         if ($beach) {
    //             $distributionZones = BeachDistributionZone::where('beach_id', $beach->id)->get();
    //             $manualBeaches = ManualBeach::where('beach_id', $beach->id)->get()->keyBy('id');
    //             $beachImages = BeachImage::where('beach_id', $beach->id)->get();
    //             $selectedServiceIds = $beach->services()->pluck('service_id');
                
    //             // Check if any zone has a beach_template_id of 3
    //             $isGridLayout = $distributionZones->contains(function ($zone) {
    //                 return $zone->beach_template_id === 3;
    //             });
    //         }
    //     }
    
    //     $selectedModel = UmbrellaType::find($beach->umbrella_type_id ?? null);
    //     $services = Service::all();
    
    //     return view('business.beaches.editGrid', compact(
    //         'types', 'selectedModel', 'imageMap', 'umbrellaTypes', 
    //         'distributionZones', 'manualBeaches', 'templates', 'user', 
    //         'services', 'business', 'beach', 'beachImages', 
    //         'selectedServiceIds', 'isGridLayout'
    //     ));
    // }
    
    public function edit($id)
    {
        // Retrieve the relevant models
        $types = BeachType::options();
        $imageMap = BeachType::imageMap();
        $umbrellaTypes = UmbrellaType::all();
        $templates = BeachTemplate::all();
        $user = Sentinel::getUser();
        $business = Business::where('user_id', $user->id)->first();

        // Initialize variables
        $beach = null;
        $beachImages = collect();
        $selectedServiceIds = collect();
        $zones = collect();
        $umbrellas = collect();

        if ($business) {
            $beach = Beach::where('business_id', $business->id)->find($id); // Find beach by ID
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
                $umbrellaCount = $beach->umbrellas()->count();
                $umbrellaData = $this->getReservedUmbrellasCount($beach->id);
                // dd($umbrellaData);
              
            }
        }

        // Get services and other models for the view
        $services = Service::all();
        $selectedModel = UmbrellaType::find($beach->umbrella_type_id ?? null);
        // Return the view with required data
        return view('business.beaches.editGrid', compact(
            'types', 'imageMap', 'umbrellaTypes', 'zones', 'umbrellas', 
            'beach', 'beachImages', 'selectedServiceIds', 'services','selectedModel', 'umbrellaCount', 'umbrellaData'
        ));
    }

    
    public function update(Request $request)
    {
        Log::info($request);
        $request->validate([
            'umbrellaType' => 'required|integer',
            'zones' => 'required|array',
            'zones.*.columns' => 'required|integer',
            'zones.*.rows' => 'required|integer',
        ]);
    
        $beachId = $request->beachId;
        $beachType = $request->beachType;
        $umbrellaType = $request->umbrellaType;
        $zones = $request->zones;
    
        // Save umbrella type (example)
        $beach = Beach::find($beachId); // Assuming you have beachId
        Log::info($beach);
        $beach->type = $beachType;
        $beach->umbrella_type_id = $umbrellaType;
        $beach->save();
        foreach ($zones as $zoneId => $zoneData) {
            $zone = Zone::findOrFail($zoneId);
            $zone->column_count = $zoneData['columns'];
            $zone->row_count = $zoneData['rows'];
            $zone->save();

            Umbrella::where('zone_id', $zone->id)->delete();
            for ($row = 1; $row <= $zoneData['rows']; $row++) {
                for ($column = 1; $column <= $zoneData['columns']; $column++) {
                    Umbrella::create([
                        'beach_id' => $beach->id,
                        'zone_id' => $zone->id,
                        'unique_number' => $this->generateUniqueNumber($beach->id),
                        'price' => $beach->umbrella_price ?? 0,
                        'row' => $row,
                        'column' => $column,
                        'status' => UmbrellaStatus::AVAILABLE,
                    ]);
                }
            }
        }
    
        return response()->json(['success' => true]);
    }    

    public function generateUniqueNumber($beach_id)
    {
        $lastEntry = Umbrella::where('beach_id', $beach_id)->orderBy('unique_number', 'desc')->first();
    
        $newNumber = $lastEntry ? $lastEntry->unique_number + 1 : 1;
    
        return str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    public function editDetails($id){

        $beach = Beach::find($id);
        $servicesGroups = ServiceGroup::with(['services' => function ($query) {
            $query->where('status', Service::ACTIVE);
        }])->status(ServiceGroup::ACTIVE)->get();
        $umbrellaTypes = UmbrellaType::all();
        $selectedServices = $beach->services()->pluck('service_id')->toArray();
        // dd($beach);
        return view('business.beaches.edit_details', compact('beach', 'servicesGroups', 'umbrellaTypes', 'selectedServices'));
    }

    public function updateDetails($id, Request $request)
    {
        Log::info($request);
        $beach = Beach::find($id);
        $beach->name = $request->name;
        $beach->location = $request->location;
        $beach->address = $request->address;
        $beach->description = $request->description;
        $beach->latitude = $request->latitude;
        $beach->longitude = $request->longitude;
        $beach->map_link = $request->map_link;
        $beach->umbrella_number = $request->umbrella_number;
        $beach->umbrella_price = $request->umbrella_price;
    
        // Define folder for uploads
        $folder = 'beaches/images';
        
        // Get the uploaded files
        $uploadedData = $this->handleFileUploads($request, $folder);
    
        // Check if a new cover image is uploaded and update if necessary
        if (isset($uploadedData['image'])) {
            $beach->cover_image = $uploadedData['image'];  // Update the cover image
        }
    
        // If files are uploaded (e.g., images for carousel), save them
        if (isset($uploadedData['files'])) {
            foreach ($uploadedData['files'] as $filePath) {
                BeachImage::updateOrCreate([
                    'beach_id' => $beach->id,
                    'image' => $filePath,
                ]);
            }
        }
    
        // Save the updated beach details
        $beach->save();
        if (!empty($request->services)) {
            $beach->services()->sync($request->services);
        }
        return redirect()->route('business.beaches.edit', $beach->id)
                         ->withNotify(MessageHelper::notify('success', 'Beach Details have been updated successfully'));
    }
    
    protected function handleFileUploads(Request $request, $folder)
    {
        $data = [];
        
        // Define the storage disk and URL prefix based on the environment
        if (App::environment('local')) {
            $disk = 'public'; // Local environment
            $urlPrefix = '/storage'; // Local storage public URL prefix
        } else {
            $disk = 'do'; // DigitalOcean Spaces
            $urlPrefix = Storage::disk($disk)->url(env('DO_URL')); // Generate full URL
        }
    
        // Handle single image upload (Cover Image)
        if ($request->hasFile('image')) {
            Log::info('ka imazh');
            $image = $request->file('image');
            $fileName = (string) Str::uuid() . '.' . $image->getClientOriginalExtension(); // Preserve the original extension
    
            // Store the image with correct headers
            Storage::disk($disk)->put(
                "{$folder}/{$fileName}",
                file_get_contents($image->getRealPath()), // Ensure correct file path
                [
                    'visibility' => 'public',
                    'ContentType' => $image->getMimeType(), // Explicitly set MIME type
                ]
            );
    
            $data['image'] = "{$fileName}";
        }
    
        // Handle multiple file uploads (e.g., carousel images)
        if ($request->hasFile('files')) {
            $filePaths = [];
            foreach ($request->file('files') as $file) {
                $fileName = (string) Str::uuid() . '.' . $file->getClientOriginalExtension(); // Preserve the original extension
    
                // Store the file with correct headers
                Storage::disk($disk)->put(
                    "{$folder}/{$fileName}",
                    file_get_contents($file->getRealPath()),
                    [
                        'visibility' => 'public',
                        'ContentType' => $file->getMimeType(), // Explicitly set MIME type
                    ]
                );
    
                $filePaths[] = "{$fileName}";
            }
            $data['files'] = $filePaths;
        }
    
        return $data; // Return the uploaded data
    }

    public function getReservedUmbrellasCount($beachId)
    {
        // Get today's date
        $today = Carbon::today(); 
        
        // Step 1: Count reserved umbrellas for a specific beach where the start date is today
        $reservedCountToday = ReservationUmbrella::whereHas('umbrella', function ($query) use ($beachId) {
            $query->where('beach_id', $beachId);
        })
        ->whereDate('created_at', '=', $today) // Only reservations where start_date is today
        ->count();
    
        // Step 2: Retrieve all umbrellas for the given beach
        $umbrellas = Umbrella::where('beach_id', $beachId)->get();

        // Step 3: Calculate total, reserved, and available counts
        return [
            'total_umbrellas' => $umbrellas->count(),
            'reserved_count' => $reservedCountToday,
            'available_count' => $umbrellas->count() - $reservedCountToday,
        ];
    }

    public function deleteImage($beachId, $imageId)
    {
        $disk = App::environment('local') ? 'public' : 'do';
        $folder = 'beaches/images'; 
    
        $beach = Beach::findOrFail($beachId);
        $image = $beach->beachImages()->where('id', $imageId)->first();
    
        if ($image) {
       
            $image->delete();
    
            $imagePath = $folder . '/' . $image->image; 
            if (Storage::disk($disk)->exists($imagePath)) {
                Storage::disk($disk)->delete($imagePath); 
            }
    
        
        }
    
        return redirect()->back()->with('success', 'Image deleted successfully');
    }    
    
    

}
