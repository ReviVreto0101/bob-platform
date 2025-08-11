<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use App\Http\Requests\Auth\LoginRequest;
use Cartalyst\Sentinel\Laravel\Facades\Activation;
use App\Helpers\MessageHelper;


class LoginController extends Controller
{
    /**
     * Show the login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {

        return view('auth.login');
    }

    /**
     * Handle a login request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(LoginRequest $request)
    {
        $credentials = [
            'email'    => $request->input('email'),
            'password' => $request->input('password'),
        ];

        try {

            $user = Sentinel::findByCredentials($credentials);

            if ($user) {
                $activation = Activation::completed($user);
                if (!$activation) {
                    return redirect()->back()->withNotify(MessageHelper::notify('error', 'Your account has not been activated yet. Please check your email for activation instructions'));
                }
            }

            if (Sentinel::authenticate($credentials) && Sentinel::check()) {
                return $this->redirect();

                session()->regenerate();
                return $this->redirect();
            } else {
                return redirect()->back()->withNotify(MessageHelper::notify('error', 'Invalid credentials provided.'));
            }
        } catch (\Exception $e) {

            return redirect()->back()->withNotify(MessageHelper::notify('error'));
        }
    }

    /**
     * Handle a logout request for the application.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout()
    {
        // Log the user out of Sentinel
        Sentinel::logout();

        // Regenerate the session ID to prevent session fixation
        session()->invalidate();
        session()->regenerateToken();

        // Redirect to the login page
        return redirect()->route('auth.login');
    }



    static  function redirect()
    {

        if (session()->has('url.intended')) {
            $intendedUrl = session()->get('url.intended');

            if (strpos($intendedUrl, '/cart') !== false) {
                return redirect()->route('cart');
            }
            return redirect()->to($intendedUrl);
        }
    
        // If no intended URL, redirect based on the user's role
        $user = Sentinel::getUser();


            if ($user->inRole('admin')) {
                return redirect()->route('admin.dashboard.home');
            } elseif ($user->inRole('business')) {
                return redirect()->route('business.home');
            } elseif ($user->inRole('user')) {
                return redirect()->route('user.profile');
        }
    

        return redirect('/');
    }
}
