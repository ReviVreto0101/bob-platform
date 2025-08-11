<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MessageHelper;
use App\Http\Controllers\Controller;
use App\Models\Beach;
use App\Models\Business;
use App\Models\BusinessApplication;
use App\Models\User;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {

        $totalActiveUsers = User::count();
        $totalBusinessAplication = BusinessApplication::count();
        $totalBusiness = Business::count();
        $totalBeaches = Beach::count();
        return view('admin.dashboard', compact('totalActiveUsers', 'totalBusinessAplication', 'totalBusiness', 'totalBeaches'));
    }


    public function profile()
    {

        $user = userData();

        return view('admin.profile.index', compact('user'));
    }

    public function updateProfile(Request $request, $id)
    {
        try {
            $user = User::find($id);

            $user->full_name = $request->full_name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->address = $request->address;
            $user->save();

            return redirect()->back()->withNotify(MessageHelper::notify('success', 'Profile updated successfully'));
        } catch (Exception $e) {
            return redirect()->back()->withNotify(MessageHelper::notify('error'));
        }
    }



    public function changePassword(Request $request)
    {

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = userData();


        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withNotify(MessageHelper::notify('error', 'Current password is incorrect'));
        }

        $user->password = Hash::make($request->password);
        $user->save();

        Sentinel::logout();


        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('auth.login')->withNotify(MessageHelper::notify('success', 'Password changed successfully'));
    }
}
