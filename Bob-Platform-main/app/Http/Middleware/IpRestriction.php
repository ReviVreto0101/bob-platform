<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class IpRestriction
{
    /**
     * List of allowed IP addresses.
     */

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(env('APP_ENV') == 'production'){
            if (!$this->isAllowedIp($request)) {
                abort(403, 'Unauthorized.');
            }
        }
       

        return $next($request);
    }

    /**
     * Get the client's IP address.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    private function getClientIp(Request $request): string
    {
        // Use forwarded headers for IP if available, fallback to REMOTE_ADDR
        $forwardedFor = $request->header('X-Forwarded-For');
        
        if ($forwardedFor) {
            // Take the first IP in the list if there are multiple IPs
            $clientIp = explode(',', $forwardedFor)[0];
        } else {
            $clientIp = $request->header('X-Real-IP')
                ?? $request->server('REMOTE_ADDR')
                ?? $request->ip();
        }

        return trim($clientIp);
    }
    
    /**
     * Check if the detected client IP is allowed.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    private function isAllowedIp(Request $request): bool
    {
        $clientIp = $this->getClientIp($request);

        // Retrieve the allowed IPs from the config
        $allowedIps = config('app.allowed_ips');

        // Return true if the IP is in the allowed list, false otherwise
        return in_array($clientIp, $allowedIps);
    }
}
