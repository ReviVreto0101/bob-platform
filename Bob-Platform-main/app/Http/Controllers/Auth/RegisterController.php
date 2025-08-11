<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\Request;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Validator;
use App\Services\UserRegisterService;
use Cartalyst\Sentinel\Laravel\Facades\Activation;

class RegisterController extends Controller
{

    protected $registrationService;

    public function __construct(UserRegisterService $registrationService)
    {
        $this->registrationService = $registrationService;
    }
    /**
     * Show the registration form.
     *
     * @return \Illuminate\View\View
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle a registration request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(RegisterRequest $request)
    {
        try {

            $user = $this->registrationService->registerUser($request);

            $activation = Activation::create($user);
            $token = $activation->code;

            $url =  url('/auth/verify-email/' . $token);

            notify($user, 'Verify_Email_Notification_' . app()->getLocale(), [
                'token' => $url,
                'name' => $user->full_name
            ], ['email']);

            $notify[] = ['success', 'Account created successfully.'];

            return redirect()->back()->withNotify($notify);
        } catch (\Exception $e) {
            $notify[] = ['error', 'Email could not be found.'];
            return redirect()->back()->withNotify($notify);
        }
    }

    public function verifyEmail($token)
    {


        $activation = Activation::where('code', $token)->first();

        if (!$activation) {

            $status = 'Invalid';
            return view('auth.verify_email', compact('status'));
        }
        $user = Sentinel::findById($activation->user_id);

        if (Activation::complete($user, $token)) {


            notify($user, 'New_Member_Notification_' . app()->getLocale(), [
                'name' => $user->full_name,
                'url' => url('/auth/login')
            ], ['email']);
            $status = 'Success';
            return view('auth.verify_email', compact('status'));
        } else {
            $status = 'Used';
            return view('auth.verify_email', compact('status'));
        }
    }
}
