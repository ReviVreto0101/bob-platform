<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;

class RestrictEntry
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next,$role): Response
    {

        
        if (!Sentinel::check()) {
            return redirect()->route('auth.login');
        }

        $user = Sentinel::getUser();
        if ($user->inRole($role)) {
          return $next($request);
            
        }

        return redirect()->back();
    }
}
