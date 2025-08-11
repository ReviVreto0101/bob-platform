<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Models\Beach;
use App\Models\Favorite;
use App\Models\Faq;
use App\Models\Location;
use App\Models\Reservation;
use App\Models\ReservationUmbrella;
use Illuminate\Support\Facades\App;

class UserController extends Controller
{

    public function index()
    {
        if (Sentinel::check()) {
            $user = Sentinel::getUser();

            // Check the user's role
            if ($user->inRole('admin')) {
                // Admin specific logic
                $adminData = $this->getAdminData($user);
                return view('user.profile', compact('user', 'adminData'));
            } elseif ($user->inRole('business')) {
                // Manager specific logic
                return view('business.account.profile', compact('user'));
            } else {
                // Default user or other roles
                $userData = $this->getUserData($user);
                return view('user.profile', compact('user', 'userData'));
            }
        } else {
            return redirect()->route('auth.login');
        }
    }

    // Example methods to fetch role-specific data
    protected function getAdminData($user)
    {
        // Fetch admin-specific data
    }

    protected function getManagerData($user)
    {
        // Fetch manager-specific data
    }

    protected function getUserData($user)
    {
        // Fetch user-specific data
    }

    public function update(Request $request)
    {
        try {
            $disk = App::environment('local') ? 'local' : 'do';
            // Get the currently authenticated user
            $user = Sentinel::getUser();

            // Update user details if provided
            if ($request->has('full_name')) {
                $user->full_name = $request->input('full_name');
            }

            if ($request->has('email')) {
                $user->email = $request->input('email');
            }

            if ($request->has('phone')) {
                $user->phone = $request->input('phone');
            }

            if ($request->has('address')) {
                $user->address = $request->input('address');
            }

            if ($request->hasFile('id_card')) {

                if ($user->id_card_path) {
                    Storage::disk($disk)->delete($user->id_card_path);
                }

                $file = $request->file('id_card');
                $fileName = $file->getClientOriginalName();

                // Store the file on the appropriate disk
                $filePath = $file->storeAs('user/id_cards', $fileName, $disk);

                // Save the file path to the user model
                $user->id_card_path = $filePath;
            }
            // Save the updated user details
            if ($user->save()) {
                return response()->json(['success' => true]);
            } else {
                // Return a 500 error if save fails
                return response()->json(['success' => false, 'message' => 'Failed to save user.'], 500);
            }
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

    public function favorites()
    {
        $user = userData();
        $favorites = Favorite::with('beach')->where('user_id', $user->id)->get();
        

        return view('user.favorites', compact('favorites'));
    }

    public function favoritesData()
    {
        return view('user.favorites-data');
    }
    public function faq()

    {
        $faqs = Faq::all();
        return view('user.faqs', compact('faqs'));
    }
    public function myreservation()
    {
        $reservations = Reservation::where('user_id', userData()->id)->get();
        return view('user.myreservation', compact('reservations'));
    }
    public function myevaluation()
    {
        return view('user.myevaluation');
    }
}
