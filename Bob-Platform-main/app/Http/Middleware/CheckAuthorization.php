<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;

class CheckAuthorization
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (!Sentinel::check()) {
            return redirect()->route('auth.login');
        }

        $user = Sentinel::getUser();
        if ($user->temporary_password) {
            return redirect()->route('auth.authorization');
        }

        return $next($request);
    }
}
