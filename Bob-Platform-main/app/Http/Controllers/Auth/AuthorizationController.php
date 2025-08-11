<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\MessageHelper;
use App\Http\Controllers\Controller;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Http\Request;

class AuthorizationController extends Controller
{

    public function authorizeForm()
    {
        $user = Sentinel::getUser();

        if (!$user->status) {

            return redirect()->back()->withNotify(MessageHelper::notify('error', 'Your account is currently disabled'));
        } elseif ($user->temporary_password) {

            return view('auth.passwords.temporary_password', compact('user'));
        }
    }
}
