<?php

namespace App\Http\Controllers\Business;

use App\Helpers\MessageHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Business\Profile\UpdatePasswordRequest;
use App\Http\Requests\Business\Profile\UpdateProfileRequest;
use App\Models\User;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{

    public function index()
    {

        $user = userData();

        return view('business.profile.index', compact('user'));
    }

    public function update(UpdateProfileRequest $request, $id)
    {
        try {
            $user = User::find($id);

            $user->full_name = $request->full_name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->address = $request->address;

            $user->save();

            return redirect()->back()->withNotify(MessageHelper::notify('success', 'Your profile has been updated successfully'));
        } catch (Exception $e) {
            return back()->withNotify(MessageHelper::notify('error'));
        }
    }

    public function password()
    {


        return view('business.profile.password');
    }


    public function updatePassword(UpdatePasswordRequest $request)
    {

        $user = userData();

        $user->password = Hash::make($request->password);
        $user->save();

        notify($user, 'Password_Reset_Successfully_' . app()->getLocale(), [
            'name' =>  $user->full_name,
        ], ['email']);

        Sentinel::logout();


        session()->invalidate();
        session()->regenerateToken();


        return redirect()->route('auth.login');
    }
}
