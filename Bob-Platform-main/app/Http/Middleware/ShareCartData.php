<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\View;
use App\Models\Beach;

class ShareCartData
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Get the cart from the session
        $cart = session()->get('reservations', []);
        
        // Calculate total price
        $totalPrice = 0;
        foreach ($cart as &$reservation) {
            $beach = Beach::find($reservation['beach_id']);
            $reservation['beach_name'] = $beach ? $beach->name : '';
            $totalPrice += (float) $reservation['price']; // Accumulate total price
        }
        
        // Share cart and total price with all views
        View::share('cart', $cart);
        View::share('totalPrice', $totalPrice);

        return $next($request);
    }
}