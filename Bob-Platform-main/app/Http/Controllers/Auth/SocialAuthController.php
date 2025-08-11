<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Services\UserRegisterService;

class SocialAuthController extends Controller
{
    protected $registrationService;

    public function __construct(UserRegisterService $registrationService)
    {
        $this->registrationService = $registrationService;
    }
    /**
     * Redirect the user to the OAuth Provider.
     *
     * @return \Illuminate\Http\Response
     */
    public function redirectToProvider($provider)
    {

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Obtain the user information from the provider.
     *
     * @return \Illuminate\Http\Response
     */
    public function handleProviderCallback($provider)
    {
        try {
            $user = Socialite::driver($provider)->stateless()->user();

            $finduser  = User::where('email', $user->email)->first();

            if (!$finduser) {
                $user = $this->registrationService->registerUser($user, $provider);
            } else {
                $user = $finduser;
            }

            Sentinel::login($user);

            return redirect()->intended('/');
        } catch (\Exception $e) {
            return redirect()->route('auth.login.form');
        }
    }
}
