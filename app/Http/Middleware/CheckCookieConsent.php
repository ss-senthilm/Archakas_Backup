<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckCookieConsent
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if the 'cookies_accepted' cookie exists
        if (!$request->cookie('cookies_accepted')) {
            // Redirect to a specific route or add logic if cookies are not accepted
            return redirect()->route('cookie-consent'); // Example route for cookie consent page
        }

        return $next($request);
    }
}
