<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\PasswordChangeRequest;
use App\Http\Requests\Auth\PasswordResetRequest;
use App\Http\Requests\Auth\VerifyResetCodeRequest;
use Cartalyst\Sentinel\Laravel\Facades\Reminder;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    /**
     * Show the form to request a password reset code.
     *
     * @return \Illuminate\View\View
     */
    public function showCodeRequestForm()
    {
        return view('auth.passwords.forgot');
    }

    /**
     * Handle a password reset code request.
     *
     * @param  \App\Http\Requests\PasswordResetRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendResetCode(PasswordResetRequest $request)
    {


        $user = Sentinel::findByCredentials(['email' => $request->email]);

        if ($user) {

            $reminder = Reminder::create($user);
            $code = verificationCode(6);
            $reminder->code = $code;
            $reminder->save();

            notify($user, 'Reset_Password_Notification_' . app()->getLocale(), [
                'code' =>  $code,
                "name" => $user->full_name
            ], ['email']);


            session()->put('pass_res_mail', $user->email);


            return redirect()->route('auth.password.code.form');
        }

        $notify[] = ['error', 'Email could not be found.'];

        return back()->withNotify($notify);
    }

    /**
     * Show the form to enter the reset code.
     *
     * @return \Illuminate\View\View
     */
    public function showCodeForm()
    {
        $email = session('pass_res_mail');

        return view('auth.passwords.code', compact('email'));
    }

    /**
     * Verify the reset code and show the password reset form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function verifyResetCode(VerifyResetCodeRequest $request)
    {



        $user = Sentinel::findByCredentials(['email' => $request->email]);
        if ($user) {
            $reminder = Reminder::where('user_id', $user->id)
                ->where('code', $request->code)
                ->orderBy('created_at', 'desc')->first();
            if ($reminder) {

                session()->put('code', $request->code);
                return redirect()->route('auth.password.reset.form');
            } else {

                $notify[] = ['error', 'Invalid or expired reset code.'];

                return back()->withNotify($notify);
            }
        }
        $notify[] = ['error', 'Something went wrong, please try again.'];
        return back()->withNotify($notify);
    }

    /**
     * Show the password reset form.
     *
     * @param  string  $email
     * @param  string  $code
     * @return \Illuminate\View\View
     */
    public function showResetForm(Request $request)
    {

        $email = session('pass_res_mail');
        $code = session('code');
        return view('auth.passwords.reset', compact('email', 'code'));
    }

    /**
     * Handle a password reset.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reset(PasswordChangeRequest $request)
    {

        $user = Sentinel::findByCredentials(['email' => $request->email]);
        if ($user) {
            $reminder = Reminder::exists($user, $request->code);
            if ($reminder) {

                Reminder::complete($user, $request->code, $request->password);

                session()->forget('pass_res_mail');
                session()->forget('code');

                notify($user, 'Password_Reset_Successfully_' . app()->getLocale(), [
                    'name' =>  $user->full_name,
                ], ['email']);

                $notify[] = ['success', 'Password has been reset!'];

                return redirect()->route('auth.password.changed');
            } else {

                $notify[] = ['error', 'Invalid or expired reset code.'];

                return back()->withNotify($notify);
            }
        }

        $notify[] = ['error', 'Email could not be found.'];

        return back()->withNotify($notify);
    }


    public function passwordChanged()
    {

        return view('auth.password.changed');
    }

    public function resetTemporaryPassword(Request $request, $id)
    {

        $user = Sentinel::findByCredentials(['email' => $request->email]);
        if ($user) {
            $reminderCreate = Reminder::create($user);
            $reminder = Reminder::exists($user, $request->code);
            if ($reminder) {

                Reminder::complete($user, $reminderCreate->code, $request->password);

                $user->temporary_password = 0;
                $user->save();

                notify($user, 'Password_Reset_Successfully_' . app()->getLocale(), [
                    'name' =>  $user->full_name,
                ], ['email']);

                Sentinel::logout();
                $notify[] = ['success', 'Password has been reset!'];

                return redirect()->route('auth.password.changed');
            } else {

                $notify[] = ['error', 'Invalid or expired reset code.'];

                return back()->withNotify($notify);
            }
        }


        $notify[] = ['error', 'Email could not be found.'];

        return back()->withNotify($notify);
    }
}
