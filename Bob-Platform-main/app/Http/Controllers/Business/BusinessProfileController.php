<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\Beach;
use App\Models\BeachImage;
use App\Models\Business;
use App\Models\Service;
use Illuminate\Http\Request;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Log;

class BusinessProfileController extends Controller
{
    
    public function beachBar()
    {
        $user = Sentinel::getUser();
        $business = Business::where('user_id', $user->id)->first();
        
    // dd($user);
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
    
        $services = Service::all();
    
        return view('business.account.beachBar', compact('user', 'services', 'business', 'beach', 'beachImages','selectedServiceIds'));
    }
    

    public function saveBeachBar(Request $request)
    {
        
        $beach = Beach::where('business_id', $request->input('business_id'))->first();
    
        if ($beach) {
            // Update existing Beach
            $beach->update([
                'location' => $request->input('businessLocation'),
                'description' => $request->input('description'),
                'name' => $request->input('businessName'),
                'umbrella_price' => $request->input('pricePerUmbrella'),
            ]);
        } else {
            // Create a new Beach
            $beach = Beach::create([
                'business_id' => $request->input('business_id'),
                'location' => $request->input('businessLocation'),
                'description' => $request->input('description'),
                'name' => $request->input('businessName'),
                'umbrella_price' => $request->input('pricePerUmbrella'),
            ]);
        }
    
        $uploadedFileUrls = [];
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $photo) {
                $path = $photo->store('uploads/beaches/images', 'public');
                BeachImage::create([
                    'beach_id' => $beach->id,
                    'image' => $path
                ]);
                $uploadedFileUrls[] = $path;
            }
        }
    
        $beach->services()->sync($request->input('services', []));
    
        return back()
            ->with('success', 'Te dhenat u ruajten me sukses.')
            ->with('uploadedFileUrls', $uploadedFileUrls);
    }


}
